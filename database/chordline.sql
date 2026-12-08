-- ============================================
-- ChordLine Official Band Website
-- Database Version: 1.0
-- ============================================

CREATE DATABASE IF NOT EXISTS chordline_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE chordline_db;

-- ============================================
-- 1. Admin Users
-- ============================================

CREATE TABLE IF NOT EXISTS admins (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,

    status TINYINT(1) NOT NULL DEFAULT 1,

    last_login DATETIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP

) ENGINE=InnoDB;


-- ============================================
-- 2. Audio Tracks
-- ============================================

CREATE TABLE IF NOT EXISTS audio_tracks (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(200) NOT NULL,

    artist VARCHAR(150) NOT NULL DEFAULT 'ChordLine',

    album VARCHAR(150) DEFAULT NULL,

    description TEXT DEFAULT NULL,

    audio_file VARCHAR(255) NOT NULL,

    cover_image VARCHAR(255) DEFAULT NULL,

    duration INT UNSIGNED DEFAULT NULL,

    release_date DATE DEFAULT NULL,

    is_featured TINYINT(1) NOT NULL DEFAULT 0,

    status TINYINT(1) NOT NULL DEFAULT 1,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_audio_status (status),

    INDEX idx_audio_featured (is_featured),

    INDEX idx_audio_order (sort_order)

) ENGINE=InnoDB;


-- ============================================
-- 3. Videos
-- ============================================

CREATE TABLE IF NOT EXISTS videos (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(200) NOT NULL,

    description TEXT DEFAULT NULL,

    video_type ENUM('upload', 'youtube')
        NOT NULL DEFAULT 'upload',

    video_file VARCHAR(255) DEFAULT NULL,

    youtube_url VARCHAR(500) DEFAULT NULL,

    thumbnail VARCHAR(255) DEFAULT NULL,

    release_date DATE DEFAULT NULL,

    is_featured TINYINT(1) NOT NULL DEFAULT 0,

    status TINYINT(1) NOT NULL DEFAULT 1,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_video_status (status),

    INDEX idx_video_featured (is_featured),

    INDEX idx_video_order (sort_order)

) ENGINE=InnoDB;


-- ============================================
-- 4. Gallery
-- ============================================

CREATE TABLE IF NOT EXISTS gallery (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(200) DEFAULT NULL,

    image_file VARCHAR(255) NOT NULL,

    category VARCHAR(100) DEFAULT 'General',

    description TEXT DEFAULT NULL,

    is_featured TINYINT(1) NOT NULL DEFAULT 0,

    status TINYINT(1) NOT NULL DEFAULT 1,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_gallery_category (category),

    INDEX idx_gallery_status (status),

    INDEX idx_gallery_order (sort_order)

) ENGINE=InnoDB;


-- ============================================
-- 5. Concerts and Events
-- ============================================

CREATE TABLE IF NOT EXISTS concerts (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    event_name VARCHAR(200) NOT NULL,

    venue VARCHAR(255) NOT NULL,

    address TEXT DEFAULT NULL,

    city VARCHAR(100) DEFAULT NULL,

    event_date DATE NOT NULL,

    event_time TIME DEFAULT NULL,

    entry_type ENUM('free', 'paid', 'invite')
        NOT NULL DEFAULT 'free',

    ticket_price DECIMAL(10,2) DEFAULT NULL,

    booking_url VARCHAR(500) DEFAULT NULL,

    poster VARCHAR(255) DEFAULT NULL,

    description TEXT DEFAULT NULL,

    event_status ENUM(
        'scheduled',
        'postponed',
        'cancelled',
        'completed'
    ) NOT NULL DEFAULT 'scheduled',

    is_featured TINYINT(1) NOT NULL DEFAULT 0,

    status TINYINT(1) NOT NULL DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_concert_date (event_date),

    INDEX idx_concert_status (status, event_status)

) ENGINE=InnoDB;


-- ============================================
-- 6. Band Members
-- ============================================

CREATE TABLE IF NOT EXISTS band_members (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL,

    designation VARCHAR(150) NOT NULL,

    biography TEXT DEFAULT NULL,

    photo VARCHAR(255) DEFAULT NULL,

    facebook_url VARCHAR(500) DEFAULT NULL,

    instagram_url VARCHAR(500) DEFAULT NULL,

    youtube_url VARCHAR(500) DEFAULT NULL,

    sort_order INT UNSIGNED NOT NULL DEFAULT 0,

    status TINYINT(1) NOT NULL DEFAULT 1,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_member_status (status),

    INDEX idx_member_order (sort_order)

) ENGINE=InnoDB;


-- ============================================
-- 7. Contact and Booking Enquiries
-- ============================================

CREATE TABLE IF NOT EXISTS enquiries (

    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(150) NOT NULL,

    email VARCHAR(150) NOT NULL,

    phone VARCHAR(30) DEFAULT NULL,

    subject VARCHAR(200) DEFAULT NULL,

    enquiry_type ENUM(
        'general',
        'booking',
        'collaboration',
        'other'
    ) NOT NULL DEFAULT 'general',

    message TEXT NOT NULL,

    is_read TINYINT(1) NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_enquiry_read (is_read),

    INDEX idx_enquiry_date (created_at)

) ENGINE=InnoDB;


-- ============================================
-- Database Creation Completed
-- ============================================