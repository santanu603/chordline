<?php

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/db-functions.php';


// ========================================
// GALLERY CONFIGURATION
// ========================================

define('GALLERY_MAX_SIZE', 10 * 1024 * 1024);

define('GALLERY_MAX_FILES', 10);


// ========================================
// GALLERY CATEGORIES
// ========================================

function gallery_categories()
{
    return [
        'Live Concerts',
        'Studio Recording',
        'Rehearsals',
        'Band Photos',
        'Behind the Scenes',
        'General'
    ];
}


// ========================================
// VALIDATE GALLERY DETAILS
// ========================================

function gallery_validate_details($data)
{
    $title = trim($data['title'] ?? '');

    $category = trim($data['category'] ?? 'General');

    $description = trim($data['description'] ?? '');

    $sort_order = filter_var(
        $data['sort_order'] ?? 0,
        FILTER_VALIDATE_INT,
        [
            'options' => [
                'min_range' => 0,
                'max_range' => 999999
            ]
        ]
    );

    if (mb_strlen($title) > 200) {
        throw new RuntimeException(
            'Photo title cannot exceed 200 characters.'
        );
    }

    if (!in_array($category, gallery_categories(), true)) {
        throw new RuntimeException('Invalid photo category.');
    }

    if (mb_strlen($description) > 5000) {
        throw new RuntimeException(
            'Description cannot exceed 5000 characters.'
        );
    }

    if ($sort_order === false) {
        throw new RuntimeException('Invalid display order.');
    }

    return [
        'title' => $title,
        'category' => $category,
        'description' => $description,
        'sort_order' => $sort_order,
        'is_featured' => isset($data['is_featured']) ? 1 : 0,
        'status' => ($data['status'] ?? '1') === '1' ? 1 : 0
    ];
}


// ========================================
// NORMALIZE MULTIPLE FILES
// ========================================

function gallery_normalize_files($files)
{
    $result = [];

    if (
        empty($files) ||
        !isset($files['name']) ||
        !is_array($files['name'])
    ) {
        return $result;
    }

    foreach ($files['name'] as $index => $name) {

        if ($files['error'][$index] === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $result[] = [
            'name' => $name,
            'type' => $files['type'][$index],
            'tmp_name' => $files['tmp_name'][$index],
            'error' => $files['error'][$index],
            'size' => $files['size'][$index]
        ];
    }

    return $result;
}


// ========================================
// SECURE IMAGE UPLOAD
// ========================================

function gallery_upload_image($file)
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException(
            'Image upload failed. Check the PHP upload limits.'
        );
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Invalid uploaded file.');
    }

    if (
        $file['size'] <= 0 ||
        $file['size'] > GALLERY_MAX_SIZE
    ) {
        throw new RuntimeException(
            'Each image must be smaller than or equal to 10 MB.'
        );
    }

    // CHECK ACTUAL MIME TYPE

    $allowed_types = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed_types[$mime])) {
        throw new RuntimeException(
            'Only JPG, PNG and WEBP images are allowed.'
        );
    }

    // VERIFY IMAGE STRUCTURE

    $image_info = @getimagesize($file['tmp_name']);

    if (
        $image_info === false ||
        ($image_info['mime'] ?? '') !== $mime
    ) {
        throw new RuntimeException('Invalid image file.');
    }

    $width = (int) $image_info[0];

    $height = (int) $image_info[1];

    if (
        $width < 1 ||
        $height < 1 ||
        $width > 12000 ||
        $height > 12000 ||
        ($width * $height) > 40000000
    ) {
        throw new RuntimeException(
            'Image dimensions are too large.'
        );
    }

    // CREATE UPLOAD DIRECTORY

    $directory = UPLOAD_PATH . 'gallery/';

    if (
        !is_dir($directory) &&
        !mkdir($directory, 0755, true) &&
        !is_dir($directory)
    ) {
        throw new RuntimeException(
            'Unable to create gallery upload directory.'
        );
    }

    // GENERATE UNIQUE FILE NAME

    $extension = $allowed_types[$mime];

    $filename =
        'gallery_' .
        date('Ymd_His') .
        '_' .
        bin2hex(random_bytes(16)) .
        '.' .
        $extension;

    $destination = $directory . $filename;

    if (!move_uploaded_file(
        $file['tmp_name'],
        $destination
    )) {
        throw new RuntimeException(
            'Unable to save uploaded image.'
        );
    }

    return 'gallery/' . $filename;
}


// ========================================
// SECURE IMAGE DELETION
// ========================================

function gallery_delete_image($relative_path)
{
    if (empty($relative_path)) {
        return true;
    }

    $relative_path = str_replace(
        '\\',
        '/',
        $relative_path
    );

    if (!preg_match(
        '~^gallery/[a-zA-Z0-9_.-]+\.(jpg|jpeg|png|webp)$~i',
        $relative_path
    )) {
        return false;
    }

    $base = realpath(UPLOAD_PATH . 'gallery/');

    if ($base === false) {
        return false;
    }

    $file = realpath(UPLOAD_PATH . $relative_path);

    if ($file === false) {
        return !file_exists(
            UPLOAD_PATH . $relative_path
        );
    }

    if (
        strpos(
            $file,
            $base . DIRECTORY_SEPARATOR
        ) !== 0 ||
        !is_file($file)
    ) {
        return false;
    }

    return unlink($file);
}


// ========================================
// GALLERY STATISTICS
// ========================================

function gallery_statistics()
{
    return db_fetch_one(

        "SELECT
            COUNT(*) AS total,
            COALESCE(SUM(status = 1), 0) AS published,
            COALESCE(SUM(status = 0), 0) AS drafts,
            COALESCE(
                SUM(is_featured = 1 AND status = 1),
                0
            ) AS featured
         FROM gallery"

    );
}