<?php

require_once __DIR__ . '/../../includes/functions.php';
require_once __DIR__ . '/../../includes/db-functions.php';


// ========================================
// VALIDATE YOUTUBE URL
// ========================================

function video_youtube_id($url)
{
    $parts = parse_url(trim($url));

    if (!$parts) {
        return null;
    }

    $scheme = strtolower($parts['scheme'] ?? '');
    $host = strtolower($parts['host'] ?? '');
    $path = trim($parts['path'] ?? '', '/');

    if (!in_array($scheme, ['http', 'https'], true)) {
        return null;
    }

    $id = null;

    if ($host === 'youtu.be') {

        $id = explode('/', $path)[0];

    } elseif (in_array($host, [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com'
    ], true)) {

        parse_str($parts['query'] ?? '', $query);

        if ($path === 'watch') {

            $id = $query['v'] ?? null;

        } elseif (preg_match(
            '~^(embed|shorts|live)/([^/]+)~',
            $path,
            $matches
        )) {

            $id = $matches[2];
        }
    }

    return is_string($id) &&
        preg_match('/^[a-zA-Z0-9_-]{11}$/', $id)
        ? $id
        : null;
}


// ========================================
// CHECK UPLOADED FILE
// ========================================

function video_has_upload($field)
{
    return isset($_FILES[$field]) &&
        $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE;
}


// ========================================
// SECURE FILE UPLOAD
// ========================================

function video_upload_file($field, $type)
{
    $file = $_FILES[$field] ?? null;

    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {

        throw new RuntimeException(
            'File upload failed. Check the PHP upload limit.'
        );
    }

    if (!is_uploaded_file($file['tmp_name'])) {

        throw new RuntimeException('Invalid uploaded file.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($file['tmp_name']);

    if ($type === 'video') {

        $allowed = [
            'video/mp4' => 'mp4'
        ];

        $max_size = 200 * 1024 * 1024;

        $folder = 'video';

    } else {

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp'
        ];

        $max_size = 5 * 1024 * 1024;

        $folder = 'thumbnails';
    }

    if ($file['size'] <= 0 || $file['size'] > $max_size) {

        throw new RuntimeException(
            'The selected file exceeds the allowed size or is empty.'
        );
    }

    if (!isset($allowed[$mime])) {

        throw new RuntimeException(
            'Invalid file format. Detected type: ' . $mime
        );
    }

    if ($type === 'thumbnail') {

        $image_info = @getimagesize($file['tmp_name']);

        if (!$image_info) {
            throw new RuntimeException('Invalid thumbnail image.');
        }

        if ($image_info[0] > 6000 || $image_info[1] > 6000) {
            throw new RuntimeException('Thumbnail dimensions are too large.');
        }
    }

    $directory = UPLOAD_PATH . $folder . DIRECTORY_SEPARATOR;

    if (!is_dir($directory)) {

        if (!mkdir($directory, 0755, true) && !is_dir($directory)) {

            throw new RuntimeException(
                'Unable to create upload directory.'
            );
        }
    }

    $filename = $type . '_' .
        bin2hex(random_bytes(16)) .
        '.' . $allowed[$mime];

    $destination = $directory . $filename;

    if (!move_uploaded_file(
        $file['tmp_name'],
        $destination
    )) {

        throw new RuntimeException(
            'Unable to save uploaded file.'
        );
    }

    return $folder . '/' . $filename;
}


// ========================================
// DELETE MANAGED VIDEO FILE
// ========================================

function video_delete_file($path)
{
    if (empty($path)) {
        return;
    }

    $path = str_replace('\\', '/', $path);

    // Only allow files inside managed video folders.

    if (!preg_match(
        '~^(video|thumbnails)/[a-zA-Z0-9_.-]+$~',
        $path
    )) {
        return;
    }

    $base = realpath(UPLOAD_PATH);
    $file = realpath(UPLOAD_PATH . $path);

    if ($base === false || $file === false) {
        return;
    }

    if (
        strpos($file, $base . DIRECTORY_SEPARATOR) === 0
        && is_file($file)
    ) {

        if (!@unlink($file)) {
            error_log('Unable to delete video file: ' . $path);
        }
    }
}


// ========================================
// DELETE FILE IF NO VIDEO REFERENCES IT
// ========================================

function video_cleanup_file($path)
{
    if (!$path) {
        return;
    }

    $references = db_value(
        "SELECT COUNT(*) FROM videos
         WHERE video_file = ? OR thumbnail = ?",
        [$path, $path]
    );

    if ((int) $references === 0) {
        video_delete_file($path);
    }
}


// ========================================
// VALIDATE RELEASE DATE
// ========================================

function video_valid_date($date)
{
    if ($date === '') {
        return true;
    }

    $parsed = DateTime::createFromFormat('!Y-m-d', $date);

    return $parsed &&
        $parsed->format('Y-m-d') === $date;
}