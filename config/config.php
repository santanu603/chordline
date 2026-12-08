<?php

// ========================================
// ChordLine Website Configuration
// ========================================

// Website Information

define('SITE_NAME', 'ChordLine');

define('SITE_TAGLINE', 'Official Band Website');

define(
    'SITE_DESCRIPTION',
    'Welcome to the official website of ChordLine. Explore our music, videos, photographs and upcoming concerts.'
);

// Website Base URL

define('BASE_URL', 'http://localhost/chordline/');

// Project Root Directory

define(
    'ROOT_PATH',
    dirname(__DIR__) . DIRECTORY_SEPARATOR
);

// Upload Configuration

define(
    'UPLOAD_PATH',
    ROOT_PATH . 'uploads' . DIRECTORY_SEPARATOR
);

define('UPLOAD_URL', BASE_URL . 'uploads/');

// ========================================
// Band Contact Information
// ========================================

define('BAND_LOCATION', 'Kolkata, West Bengal, India');

define('BAND_EMAIL', 'chordline.kolkata@gmail.com');

define('BAND_PHONE', '9903115478');

define('BAND_WHATSAPP', '9903115478');

// ========================================
// Social Media Links
// ========================================

define('FACEBOOK_URL', 'https://www.facebook.com/profile.php?id=61557065083614');

define('INSTAGRAM_URL', 'https://www.instagram.com/chordline.kolkata/');

define('YOUTUBE_URL', 'https://www.youtube.com/@ChordLine-KolkataMusicBand');

define('SPOTIFY_URL', '');

// ========================================
// Website Timezone
// ========================================

date_default_timezone_set('Asia/Kolkata');

// ========================================
// Development Environment
// ========================================

define('APP_ENV', 'development');

if (APP_ENV === 'development') {

    error_reporting(E_ALL);

    ini_set('display_errors', '1');

} else {

    error_reporting(E_ALL);

    ini_set('display_errors', '0');

    ini_set('log_errors', '1');

}