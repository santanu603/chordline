<?php

require_once __DIR__ . '/../../config/config.php';


// ========================================
// CHECK WHETHER A FILE WAS SELECTED
// ========================================

function has_uploaded_file(string $field): bool
{
    return isset($_FILES[$field]) &&
        ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE)
        !== UPLOAD_ERR_NO_FILE;
}


// ========================================
// SECURE FILE UPLOAD
// ========================================

function upload_media(
    string $field,
    string $folder,
    array $allowedTypes,
    int $maxBytes
): string {

    $allowedFolders = [
        'audio',
        'covers',
        'video',
        'thumbnails',
        'gallery',
        'concerts',
        'members'
    ];

    if (!in_array($folder, $allowedFolders, true)) {
        throw new RuntimeException('Invalid upload directory.');
    }

    if (!isset($_FILES[$field])) {
        throw new RuntimeException('Please select a file.');
    }

    $file = $_FILES[$field];

    if (
        !isset(
            $file['error'],
            $file['tmp_name'],
            $file['name'],
            $file['size']
        ) ||
        !is_int($file['error']) ||
        !is_string($file['tmp_name']) ||
        !is_string($file['name'])
    ) {
        throw new RuntimeException('Invalid file upload.');
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {

        $message = match ($file['error']) {

            UPLOAD_ERR_INI_SIZE,
            UPLOAD_ERR_FORM_SIZE =>
                'The selected file exceeds the upload limit.',

            UPLOAD_ERR_PARTIAL =>
                'The file was only partially uploaded.',

            UPLOAD_ERR_NO_FILE =>
                'Please select a file.',

            default =>
                'Unable to upload the selected file.'

        };

        throw new RuntimeException($message);
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Invalid uploaded file.');
    }

    $actualSize = filesize($file['tmp_name']);

    if (
        $actualSize === false ||
        $actualSize <= 0 ||
        $actualSize > $maxBytes
    ) {
        throw new RuntimeException(
            'The selected file has an invalid size.'
        );
    }

    $extension = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!isset($allowedTypes[$extension])) {
        throw new RuntimeException(
            'This file extension is not allowed.'
        );
    }

    // Verify actual MIME type.

    $finfo = new finfo(FILEINFO_MIME_TYPE);

    $mime = $finfo->file($file['tmp_name']);

    if (
        !in_array(
            $mime,
            $allowedTypes[$extension],
            true
        )
    ) {
        throw new RuntimeException(
            'The file content does not match its extension.'
        );
    }

    // Additional image validation.

    if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {

        $imageInfo = @getimagesize($file['tmp_name']);

        if ($imageInfo === false) {
            throw new RuntimeException('Invalid image file.');
        }

        if (
            $imageInfo[0] > 6000 ||
            $imageInfo[1] > 6000
        ) {
            throw new RuntimeException(
                'Image dimensions must not exceed 6000 × 6000 pixels.'
            );
        }
    }

    // Create upload directory if required.

    $directory = UPLOAD_PATH . $folder;

    if (!is_dir($directory)) {

        if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new RuntimeException(
                'Unable to create upload directory.'
            );
        }
    }

    // Generate a secure unique filename.

    $filename = $folder . '_' .
        bin2hex(random_bytes(16)) .
        '.' . $extension;

    $destination = $directory .
        DIRECTORY_SEPARATOR .
        $filename;

    if (
        !move_uploaded_file(
            $file['tmp_name'],
            $destination
        )
    ) {
        throw new RuntimeException(
            'Unable to save the uploaded file.'
        );
    }

    return $folder . '/' . $filename;
}


// ========================================
// UPLOAD MP3 AUDIO
// ========================================

function upload_audio_file(string $field): string
{
    return upload_media(

        $field,

        'audio',

        [
            'mp3' => [
                'audio/mpeg',
                'audio/mp3',
                'audio/x-mpeg'
            ]
        ],

        50 * 1024 * 1024

    );
}


// ========================================
// UPLOAD COVER ARTWORK
// ========================================

function upload_cover_image(string $field): string
{
    return upload_media(

        $field,

        'covers',

        [
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png'  => ['image/png'],
            'webp' => ['image/webp']
        ],

        5 * 1024 * 1024

    );
}


// ========================================
// SAFELY DELETE AN UPLOADED FILE
// ========================================

function delete_media(?string $relativePath): bool
{
    if (empty($relativePath)) {
        return true;
    }

    if (!preg_match(
        '#^(audio|covers|video|thumbnails|gallery|concerts|members)/[a-zA-Z0-9_-]+\.[a-zA-Z0-9]+$#D',
        $relativePath
    )) {
        return false;
    }

    $baseDirectory = realpath(UPLOAD_PATH);

    if ($baseDirectory === false) {
        return false;
    }

    $target = UPLOAD_PATH . $relativePath;

    if (is_link($target)) {
        return false;
    }

    if (!file_exists($target)) {
        return true;
    }

    $realFile = realpath($target);

    if ($realFile === false) {
        return false;
    }

    $prefix = rtrim(
        $baseDirectory,
        DIRECTORY_SEPARATOR
    ) . DIRECTORY_SEPARATOR;

    if (
        !str_starts_with($realFile, $prefix) ||
        !is_file($realFile)
    ) {
        return false;
    }

    if (!@unlink($realFile)) {

        error_log('Unable to delete media: ' . $relativePath);

        return false;
    }

    return true;
}