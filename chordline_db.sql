-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2026 at 09:58 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `chordline_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `username`, `email`, `password`, `status`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'ChordLine Admin', 'admin', 'chordline.kolkata@gmail.com', '$2y$10$AY1AkJpFej.Rf8AQVTq8V.0BSsAqgy2.r6jC0CPLvESjy53PSu9Ra', 1, '2026-12-07 14:05:05', '2026-12-04 07:13:15', '2026-12-07 08:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `admin_login_attempts`
--

CREATE TABLE `admin_login_attempts` (
  `attempt_key` char(64) NOT NULL,
  `attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `last_attempt` datetime NOT NULL,
  `locked_until` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_login_attempts`
--

INSERT INTO `admin_login_attempts` (`attempt_key`, `attempts`, `last_attempt`, `locked_until`) VALUES
('1595737119b186c23c1920b9e32559fee74a6a60717be39b2426ab8f236bd42a', 1, '2026-12-05 12:54:15', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `audio_tracks`
--

CREATE TABLE `audio_tracks` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `artist` varchar(150) NOT NULL DEFAULT 'ChordLine',
  `album` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `audio_file` varchar(255) NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `duration` int(10) UNSIGNED DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audio_tracks`
--

INSERT INTO `audio_tracks` (`id`, `title`, `artist`, `album`, `description`, `audio_file`, `cover_image`, `duration`, `release_date`, `is_featured`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Test Song', 'ChordLine', 'Demo Recording', 'Temporary track for homepage testing.', 'audio/test-song.mp3', 'covers/test-cover.jpg', NULL, '2026-12-04', 1, 1, 0, '2026-12-04 09:26:03', '2026-12-05 10:17:39');

-- --------------------------------------------------------

--
-- Table structure for table `band_members`
--

CREATE TABLE `band_members` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `designation` varchar(150) NOT NULL,
  `biography` text DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(500) DEFAULT NULL,
  `instagram_url` varchar(500) DEFAULT NULL,
  `youtube_url` varchar(500) DEFAULT NULL,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `concerts`
--

CREATE TABLE `concerts` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `venue` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `entry_type` enum('free','paid','invite') NOT NULL DEFAULT 'free',
  `ticket_price` decimal(10,2) DEFAULT NULL,
  `booking_url` varchar(500) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_status` enum('scheduled','postponed','cancelled','completed') NOT NULL DEFAULT 'scheduled',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `concerts`
--

INSERT INTO `concerts` (`id`, `event_name`, `venue`, `address`, `city`, `event_date`, `event_time`, `entry_type`, `ticket_price`, `booking_url`, `poster`, `description`, `event_status`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Saptami Unplugged', 'Feniciia, The Luxe Lounge', 'Feniciia, Saltlake Sec- v\r\nKolkata- 700015', 'Kolkata', '2026-12-07', '20:00:00', 'invite', NULL, NULL, 'concerts/concert_0db8c1ed45f4ec066fc60ce8af4ea97c.jpg', NULL, 'scheduled', 1, 1, '2026-12-07 07:59:24', '2026-12-07 08:38:45');

-- --------------------------------------------------------

--
-- Table structure for table `enquiries`
--

CREATE TABLE `enquiries` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `enquiry_type` enum('general','booking','collaboration','other') NOT NULL DEFAULT 'general',
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `image_file` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT 'General',
  `description` text DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `title`, `image_file`, `category`, `description`, `is_featured`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Goutam', 'gallery/gallery_20261207_120124_b76e989c72e5fe27b62a96532a27155a.png', 'Band Photos', 'Bass baba Goutam!!', 1, 1, 0, '2026-12-07 06:31:24', '2026-12-07 06:31:24'),
(2, 'gfh', 'gallery/gallery_20261207_122851_bf5058e0355961bd6440a9836963da22.jpg', 'Rehearsals', 'hfhf', 1, 1, 0, '2026-12-07 06:58:51', '2026-12-07 06:58:51');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `video_type` enum('upload','youtube') NOT NULL DEFAULT 'upload',
  `video_file` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(500) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `release_date` date DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`id`, `title`, `description`, `video_type`, `video_file`, `youtube_url`, `thumbnail`, `release_date`, `is_featured`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'sdf', 'khgdkfghkdjfhgkdguh', 'upload', 'video/video_1665d3897bc82ce9074d4e606b18a1b6.mp4', NULL, 'thumbnails/thumbnail_5db49b3e0900ac3e937526f29be581c9.jpg', '2026-12-07', 1, 1, 0, '2026-12-07 05:27:42', '2026-12-07 05:30:36'),
(2, 'Jago Uma', 'Jago Uma', 'youtube', NULL, 'https://www.youtube.com/watch?v=0NHWjiBYXMY', NULL, '2026-12-01', 1, 1, 0, '2026-12-07 05:37:39', '2026-12-07 05:41:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_login_attempts`
--
ALTER TABLE `admin_login_attempts`
  ADD PRIMARY KEY (`attempt_key`),
  ADD KEY `idx_locked_until` (`locked_until`),
  ADD KEY `idx_last_attempt` (`last_attempt`);

--
-- Indexes for table `audio_tracks`
--
ALTER TABLE `audio_tracks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audio_status` (`status`),
  ADD KEY `idx_audio_featured` (`is_featured`),
  ADD KEY `idx_audio_order` (`sort_order`);

--
-- Indexes for table `band_members`
--
ALTER TABLE `band_members`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_member_status` (`status`),
  ADD KEY `idx_member_order` (`sort_order`);

--
-- Indexes for table `concerts`
--
ALTER TABLE `concerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_concert_date` (`event_date`),
  ADD KEY `idx_concert_status` (`status`,`event_status`);

--
-- Indexes for table `enquiries`
--
ALTER TABLE `enquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_enquiry_read` (`is_read`),
  ADD KEY `idx_enquiry_date` (`created_at`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_gallery_category` (`category`),
  ADD KEY `idx_gallery_status` (`status`),
  ADD KEY `idx_gallery_order` (`sort_order`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_video_status` (`status`),
  ADD KEY `idx_video_featured` (`is_featured`),
  ADD KEY `idx_video_order` (`sort_order`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audio_tracks`
--
ALTER TABLE `audio_tracks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `band_members`
--
ALTER TABLE `band_members`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `concerts`
--
ALTER TABLE `concerts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `enquiries`
--
ALTER TABLE `enquiries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
