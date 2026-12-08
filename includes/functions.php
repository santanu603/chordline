<?php

require_once __DIR__ . '/../config/config.php';

// ========================================
// Escape HTML Output
// ========================================

function escape($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// ========================================
// Generate Website URL
// ========================================

function site_url($path = '')
{
    return BASE_URL . ltrim($path, '/');
}

// ========================================
// Generate Asset URL
// ========================================

function asset_url($path = '')
{
    return BASE_URL . 'assets/' . ltrim($path, '/');
}

// ========================================
// Generate Upload URL
// ========================================

function upload_url($path = '')
{
    return UPLOAD_URL . ltrim($path, '/');
}

// ========================================
// Format Date
// ========================================

function format_date($date)
{
    $timestamp = strtotime($date);

    return $timestamp !== false
        ? date('d M Y', $timestamp)
        : '';
}

// ========================================
// Format Time
// ========================================

function format_time($time)
{
    $timestamp = strtotime($time);

    return $timestamp !== false
        ? date('h:i A', $timestamp)
        : '';
}


// ========================================
// Check Whether an Asset Image Exists
// ========================================

function asset_image_exists($filename)
{
    return is_file(
        ROOT_PATH . 'assets/images/' . $filename
    );
}

// ========================================
// Check Whether an Uploaded File Exists
// ========================================

function uploaded_file_exists($path)
{
    if (empty($path)) {
        return false;
    }

    $base = realpath(UPLOAD_PATH);

    $file = realpath(
        UPLOAD_PATH . ltrim($path, '/\\')
    );

    if ($base === false || $file === false) {
        return false;
    }

    return is_file($file)
        && strpos(
            $file,
            $base . DIRECTORY_SEPARATOR
        ) === 0;
}

// ========================================
// Format Audio Duration
// ========================================

function format_duration($seconds)
{
    $seconds = max(0, (int) $seconds);

    $minutes = floor($seconds / 60);

    $remaining = $seconds % 60;

    return sprintf(
        '%02d:%02d',
        $minutes,
        $remaining
    );
}

// ========================================
// Extract YouTube Video ID
// ========================================

function youtube_video_id($url)
{
    if (empty($url)) {
        return null;
    }

    $parts = parse_url($url);

    if ($parts === false) {
        return null;
    }

    $host = strtolower($parts['host'] ?? '');

    $path = trim($parts['path'] ?? '', '/');

    $id = null;

    if ($host === 'youtu.be') {

        $id = explode('/', $path)[0];

    } elseif (in_array($host, [
        'youtube.com',
        'www.youtube.com',
        'm.youtube.com',
        'youtube-nocookie.com',
        'www.youtube-nocookie.com'
    ], true)) {

        parse_str($parts['query'] ?? '', $query);

        if ($path === 'watch') {

            $id = $query['v'] ?? null;

        } elseif (
            preg_match(
                '~^(embed|shorts|live)/([^/]+)~',
                $path,
                $matches
            )
        ) {

            $id = $matches[2];

        }

    }

    if (
        is_string($id) &&
        preg_match('/^[a-zA-Z0-9_-]{11}$/', $id)
    ) {

        return $id;

    }

    return null;
}

// ========================================
// Validate External HTTP/HTTPS URL
// ========================================

function valid_external_url($url)
{
    if (
        empty($url) ||
        !filter_var($url, FILTER_VALIDATE_URL)
    ) {

        return false;

    }

    $scheme = strtolower(
        parse_url($url, PHP_URL_SCHEME) ?? ''
    );

    return in_array(
        $scheme,
        ['http', 'https'],
        true
    );
}