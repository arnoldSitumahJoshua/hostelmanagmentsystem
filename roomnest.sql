-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 14, 2026 at 06:44 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `roomnest`
--

-- --------------------------------------------------------

--
-- Table structure for table `blocks`
--

DROP TABLE IF EXISTS `blocks`;
CREATE TABLE IF NOT EXISTS `blocks` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `total_floors` int NOT NULL DEFAULT '1',
  `rooms_per_floor` int DEFAULT NULL,
  `status` enum('active','inactive','maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `gender_type` enum('male','female','mixed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mixed',
  `location` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blocks_name_unique` (`name`),
  UNIQUE KEY `blocks_code_unique` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blocks`
--

INSERT INTO `blocks` (`id`, `name`, `code`, `description`, `total_floors`, `rooms_per_floor`, `status`, `gender_type`, `location`, `order`, `created_at`, `updated_at`) VALUES
(4, 'St. Mary', 'B', NULL, 7, 3, 'active', 'female', NULL, 0, '2026-03-14 08:11:40', '2026-03-14 08:12:18'),
(3, 'Moi Forces', 'A', NULL, 5, 3, 'active', 'male', NULL, 0, '2026-03-14 08:11:12', '2026-03-14 08:11:12');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
CREATE TABLE IF NOT EXISTS `bookings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED NOT NULL,
  `check_in_date` date DEFAULT NULL,
  `check_out_date` date DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','completed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'confirmed',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bookings_user_id_index` (`user_id`),
  KEY `bookings_room_id_index` (`room_id`),
  KEY `bookings_status_index` (`status`),
  KEY `bookings_created_at_index` (`created_at`),
  KEY `bookings_user_id_status_index` (`user_id`,`status`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `room_id`, `check_in_date`, `check_out_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(14, 15, 10, '2026-03-15', '2026-04-13', 'pending', NULL, '2026-03-14 08:42:13', '2026-03-14 08:42:13'),
(13, 14, 8, '2026-03-15', '2026-04-13', 'confirmed', NULL, '2026-03-14 08:23:30', '2026-03-14 08:23:48'),
(12, 12, 8, '2026-03-15', '2026-04-13', 'confirmed', NULL, '2026-03-14 08:20:38', '2026-03-14 08:21:47');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_reserved_at_available_at_index` (`queue`,`reserved_at`,`available_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_13_121722_create_rooms_table', 1),
(5, '2026_03_13_121754_create_bookings_table', 1),
(6, '2026_03_13_121822_create_settings_table', 1),
(7, '2026_03_13_130710_create_sessions_table', 2),
(8, '2026_03_13_161253_add_unique_constraint_to_bookings', 3),
(9, '2026_03_14_073714_create_blocks_table', 4),
(10, '2026_03_14_073737_update_rooms_table_with_block_id', 4),
(11, '2026_03_14_081121_add_gender_to_users_table', 5),
(12, '2026_03_14_082531_add_gender_type_to_blocks_table', 5),
(13, '2026_03_14_083913_add_booking_settings_to_settings_table', 5),
(14, '2026_03_14_102729_add_furniture_fields_to_rooms_table', 6),
(15, '2026_03_14_130850_create_notifications_table', 7),
(16, '2026_03_14_151307_add_deleted_at_to_notification_user_table', 8);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('info','success','warning','danger') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `target_audience` enum('all','students','staff','specific') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_created_by_foreign` (`created_by`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_user`
--

DROP TABLE IF EXISTS `notification_user`;
CREATE TABLE IF NOT EXISTS `notification_user` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `notification_id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notification_user_notification_id_user_id_unique` (`notification_id`,`user_id`),
  KEY `notification_user_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_user`
--

INSERT INTO `notification_user` (`id`, `notification_id`, `user_id`, `is_read`, `read_at`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 1, 12, 1, '2026-03-14 10:51:16', NULL, '2026-03-14 10:50:53', '2026-03-14 10:51:16'),
(2, 1, 1, 0, NULL, NULL, '2026-03-14 11:02:11', '2026-03-14 11:02:11'),
(3, 2, 12, 1, '2026-03-14 11:03:58', NULL, '2026-03-14 11:03:30', '2026-03-14 11:03:58'),
(4, 2, 1, 0, NULL, NULL, '2026-03-14 11:05:17', '2026-03-14 11:05:17'),
(5, 3, 12, 1, '2026-03-14 11:16:21', NULL, '2026-03-14 11:16:21', '2026-03-14 11:16:21'),
(6, 6, 1, 0, NULL, NULL, '2026-03-14 11:22:05', '2026-03-14 11:22:05'),
(7, 4, 12, 1, '2026-03-14 11:24:35', NULL, '2026-03-14 11:24:35', '2026-03-14 11:24:35'),
(8, 7, 12, 1, '2026-03-14 11:24:37', NULL, '2026-03-14 11:24:37', '2026-03-14 11:24:37'),
(9, 8, 12, 1, '2026-03-14 11:30:25', NULL, '2026-03-14 11:25:07', '2026-03-14 11:30:25'),
(10, 9, 12, 1, '2026-03-14 11:30:21', NULL, '2026-03-14 11:30:21', '2026-03-14 11:30:21'),
(11, 5, 12, 1, '2026-03-14 11:30:31', NULL, '2026-03-14 11:30:31', '2026-03-14 11:30:31'),
(14, 12, 12, 0, NULL, '2026-03-14 12:16:32', '2026-03-14 12:16:32', '2026-03-14 12:16:32');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `block_id` bigint UNSIGNED DEFAULT NULL,
  `room_number` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` int NOT NULL DEFAULT '4',
  `number_of_chairs` int DEFAULT '0',
  `number_of_desks` int DEFAULT '0',
  `number_of_keys` int DEFAULT '0',
  `track_furniture` tinyint(1) NOT NULL DEFAULT '1',
  `current_occupants` int NOT NULL DEFAULT '0',
  `floor` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `old_building` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `rooms_room_number_unique` (`room_number`),
  KEY `rooms_room_number_index` (`room_number`),
  KEY `rooms_is_active_index` (`is_active`),
  KEY `rooms_block_id_foreign` (`block_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `block_id`, `room_number`, `capacity`, `number_of_chairs`, `number_of_desks`, `number_of_keys`, `track_furniture`, `current_occupants`, `floor`, `old_building`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(10, 4, 'F01', 2, 4, 4, 2, 1, 0, 'Ground Floor', NULL, NULL, 1, '2026-03-14 08:40:31', '2026-03-14 08:40:31'),
(8, 3, 'AF01', 4, 2, 2, 4, 1, 2, 'Ground Floor', NULL, NULL, 1, '2026-03-14 08:13:02', '2026-03-14 08:23:48');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('uQGvdJA86A5sz7LtWlhLSALoRNaDeD9RQvOJC8rw', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiUTdIWTBnNExpTG8zTmNSTWw5R1g1NWlsSG01RExDeGNSMk1laXI5SyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9ub3RpZmljYXRpb25zIjtzOjU6InJvdXRlIjtzOjI1OiJhZG1pbi5ub3RpZmljYXRpb25zLmluZGV4Ijt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1773501440),
('LbSuMv0o8iRcQt3CGvsh3HBeT1E1g8y7cdJwQ129', 12, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36 Edg/146.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiUVZkS3E1ZGt3ejRkN0xEQ0Z1MUNiRkhlU0JuWld4c2pGa1J5a0pyMyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MToiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluL25vdGlmaWNhdGlvbnMiO31zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo0MzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL3N0dWRlbnQvbm90aWZpY2F0aW9ucyI7czo1OiJyb3V0ZSI7czoyNzoic3R1ZGVudC5ub3RpZmljYXRpb25zLmluZGV4Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTI7fQ==', 1773501423),
('rGzvrKFPLgO3h5FB7kupTXYlUn3Pyj0xejDTW2ph', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoibmhJQVRFMW15QTQ3Q3BGR2dWcUhKRndHRm16STU1eDlLRGZRb2hIQiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1773513644);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'string',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_key_unique` (`key`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `description`, `created_at`, `updated_at`) VALUES
(1, 'default_room_capacity', '4', 'integer', 'Default capacity for new rooms', '2026-03-13 10:03:26', '2026-03-13 10:03:26'),
(2, 'max_booking_days', '365', 'integer', 'Maximum days in advance for booking', '2026-03-13 10:03:26', '2026-03-13 10:03:26'),
(3, 'min_booking_days', '30', 'integer', 'Minimum days for booking duration', '2026-03-13 10:03:26', '2026-03-13 10:03:26'),
(4, 'booking_approval_mode', 'approval', 'string', 'Booking approval mode: automatic (instant confirmation) or approval (admin must approve)', '2026-03-14 05:59:21', '2026-03-14 06:30:11'),
(5, 'maintenance_mode', '0', 'boolean', 'Put system in maintenance mode', '2026-03-14 06:30:11', '2026-03-14 06:41:25'),
(6, 'allow_student_registration', '1', 'boolean', 'Allow new student registrations', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(7, 'default_block_id', NULL, 'integer', 'Default block for new rooms', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(8, 'session_timeout', '120', 'integer', 'Session timeout in minutes', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(9, 'max_bookings_per_student', '1', 'integer', 'Maximum active bookings per student', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(10, 'enable_waitlist', '0', 'boolean', 'Enable waitlist for full rooms', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(11, 'auto_cancel_unconfirmed', '48', 'integer', 'Auto-cancel unconfirmed bookings after X hours', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(12, 'enable_email_notifications', '1', 'boolean', 'Send email notifications', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(13, 'enable_sms_notifications', '0', 'boolean', 'Send SMS notifications', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(14, 'system_currency', 'KES', 'string', 'System currency code', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(15, 'date_format', 'd M Y', 'string', 'Date display format', '2026-03-14 06:30:11', '2026-03-14 06:30:11'),
(16, 'time_format', 'h:i A', 'string', 'Time display format', '2026-03-14 06:30:11', '2026-03-14 06:30:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `registration_number` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` enum('male','female','other') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_registration_number_unique` (`registration_number`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `registration_number`, `password`, `is_admin`, `phone`, `address`, `gender`, `avatar`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@hostelms.com', 'ADMIN001', '$2y$12$I9KuRNpvbTtNpglYlMp7ruqptt/MTDGoIa6fIqQ44loryuwZapc8e', 1, '+1234567890', 'Admin Office', NULL, NULL, NULL, 'tDDJydfNwIYHmDmpJuitIt8nIvpxzET2aelND0AE0PcDgN7FELun5bQqtvRp', '2026-03-13 10:03:37', '2026-03-13 10:03:37'),
(14, 'James', 'james@gmail.com', '66', '$2y$12$x3jnZ0kORW0D6DnKxF2yk.Cydv5/IksMILLK0.RwTE7dkiuyc3OAq', 0, NULL, NULL, 'male', NULL, NULL, NULL, '2026-03-14 08:08:19', '2026-03-14 08:25:09'),
(15, 'Jane', 'jane@gmail.com', '12', '$2y$12$5/kMUbpXgf6D4oqG6bHzkOYglsYyhBmVW6yeCDx8f3reNCLE2U6Fu', 0, NULL, NULL, 'female', NULL, NULL, NULL, '2026-03-14 08:09:01', '2026-03-14 08:09:01'),
(13, 'Mike Kamau', 'mike@gmail.com', '22', '$2y$12$VEnX8PSVn/uMUaOJPqFW8uCq.g4zS3ffbDXpHQYQ/teAcLFpw1WfG', 0, NULL, NULL, 'male', NULL, NULL, NULL, '2026-03-14 08:07:19', '2026-03-14 08:07:19'),
(12, 'Arnold Joshua', 'arnoldjoshua78@gmail.com', '12314', '$2y$12$BWEX5BAF/W7.Wo5yhypheu/Gat9PXTjTRwHqzatDvY8oV53JukvAS', 0, '0711578727', 'Nairobi', 'male', NULL, NULL, NULL, '2026-03-14 08:06:50', '2026-03-14 08:06:50');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
