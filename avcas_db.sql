-- --------------------------------------------------------
-- Host:                         
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.5.0.6677
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table avcas.appointments
DROP TABLE IF EXISTS `appointments`;
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Dumping data for table avcas.appointments: ~3 rows (approximately)
DELETE FROM `appointments`;
INSERT INTO `appointments` (`id`, `name`, `code`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Director General', 'DG', 1, '1', '2024-09-25 11:00:02', 1, '2025-04-07 00:26:18', 1421),
	(2, 'Assistant Director General', 'ADG', 2, '1', '2024-11-11 12:01:42', 1, '2025-04-07 00:26:39', 1421),
	(3, 'Deputy Director General', 'DDG', 3, '1', '2025-04-07 00:26:54', 1421, '2025-04-07 00:26:54', 1421);

-- Dumping structure for table avcas.attendance
DROP TABLE IF EXISTS `attendance`;
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_id` int NOT NULL,
  `attendance_date` date NOT NULL,
  `in_time` time DEFAULT NULL,
  `out_time` time DEFAULT NULL,
  `status` enum('present','absent','leave') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'present',
  `remarks` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `FK_attendance_members` (`member_id`) USING BTREE,
  CONSTRAINT `FK_attendance_members` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table avcas.attendance: ~0 rows (approximately)
DELETE FROM `attendance`;

-- Dumping structure for table avcas.attendance_types
DROP TABLE IF EXISTS `attendance_types`;
CREATE TABLE IF NOT EXISTS `attendance_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `info` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.attendance_types: ~2 rows (approximately)
DELETE FROM `attendance_types`;
INSERT INTO `attendance_types` (`id`, `name`, `info`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Daily', 'Daily attendence', 1, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:00:50', 1),
	(2, 'Weakly', 'Weakly attendence', 2, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:01:04', 1),
	(3, 'Monthly', 'Monthly attendance', 3, '1', '2025-06-02 11:46:13', 1, '2025-06-02 11:46:14', 1);

-- Dumping structure for table avcas.browsing_history
DROP TABLE IF EXISTS `browsing_history`;
CREATE TABLE IF NOT EXISTS `browsing_history` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `login_at` datetime NOT NULL,
  `login_ip` varchar(50) CHARACTER SET utf32 COLLATE utf32_general_ci NOT NULL,
  `logout_at` datetime DEFAULT NULL,
  `duration` varchar(50) CHARACTER SET utf32 COLLATE utf32_general_ci DEFAULT NULL,
  `pages` longtext CHARACTER SET utf32 COLLATE utf32_general_ci,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `user_id` (`user_id`) USING BTREE,
  CONSTRAINT `FK_browsing_history_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;

-- Dumping data for table avcas.browsing_history: ~17 rows (approximately)
DELETE FROM `browsing_history`;
INSERT INTO `browsing_history` (`id`, `user_id`, `login_at`, `login_ip`, `logout_at`, `duration`, `pages`) VALUES
	(1, 1424, '2025-05-28 12:03:04', '::1', NULL, NULL, NULL),
	(2, 1424, '2025-05-28 16:24:48', '::1', NULL, NULL, NULL),
	(3, 1424, '2025-05-29 14:30:34', '::1', NULL, NULL, NULL),
	(4, 1424, '2025-05-29 17:51:25', '::1', NULL, NULL, NULL),
	(5, 1424, '2025-06-01 12:39:11', '192.168.68.116', NULL, NULL, NULL),
	(6, 1424, '2025-06-01 16:14:06', '192.168.68.116', NULL, NULL, NULL),
	(7, 1424, '2025-06-01 16:23:49', '192.168.68.116', NULL, NULL, NULL),
	(8, 1424, '2025-06-02 10:05:06', '192.168.68.116', NULL, NULL, NULL),
	(9, 1424, '2025-06-02 12:21:36', '192.168.68.116', NULL, NULL, NULL),
	(10, 1424, '2025-06-03 09:21:47', '192.168.68.116', NULL, NULL, NULL),
	(11, 1424, '2025-06-03 14:09:04', '192.168.68.116', NULL, NULL, NULL),
	(12, 1424, '2025-06-03 14:14:44', '192.168.68.116', NULL, NULL, NULL),
	(13, 1424, '2025-06-03 14:29:50', '192.168.68.116', NULL, NULL, NULL),
	(14, 1424, '2025-06-04 10:04:32', '192.168.68.116', NULL, NULL, NULL),
	(15, 1424, '2025-06-04 10:06:18', '192.168.68.113', NULL, NULL, NULL),
	(16, 1424, '2025-06-04 10:30:31', '192.168.68.116', NULL, NULL, NULL),
	(17, 1424, '2025-06-04 10:32:05', '192.168.68.116', NULL, NULL, NULL),
	(18, 1424, '2025-06-04 11:07:38', '192.168.68.113', NULL, NULL, NULL),
	(19, 1424, '2025-06-04 18:33:47', '192.168.68.116', NULL, NULL, NULL),
	(20, 1424, '2025-06-15 09:27:03', '192.168.68.116', NULL, NULL, NULL),
	(21, 1424, '2025-06-15 15:08:14', '192.168.68.116', NULL, NULL, NULL),
	(22, 2, '2025-06-17 09:33:10', '192.168.68.102', NULL, NULL, NULL),
	(23, 1424, '2025-06-17 12:28:01', '192.168.68.102', NULL, NULL, '{"pages":{"1":"Dashboard Index","2":"PageWiseTrafficReport Index","3":"OtpLimit Index","4":"ImportantLinks Index","5":"ContactInfo Index","6":"WelcomeInfo Index","7":"Slider Index","8":"ScrollMessage Index","9":"Menu Index","10":"Users Userselfprofile","11":" \\\\illuminate\\\\routing\\\\viewcontroller","12":"Users Index","13":"Users Edit","14":"Users Create","15":"UserPermission Index"}}'),
	(24, 2, '2025-06-22 09:17:59', '192.168.68.113', NULL, NULL, '{"pages":{"1":"Dashboard Index","2":"Project Index","3":"Member Index","4":"Member Create","5":"Users Userselfprofile"}}');

-- Dumping structure for table avcas.contact_info
DROP TABLE IF EXISTS `contact_info`;
CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `website` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `phone` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `hotline` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `address` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `photo` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `google_emed` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `status_id` tinyint NOT NULL COMMENT '1 = Active, 0 = Inactive',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.contact_info: ~0 rows (approximately)
DELETE FROM `contact_info`;
INSERT INTO `contact_info` (`id`, `email`, `website`, `phone`, `hotline`, `address`, `photo`, `google_emed`, `order`, `created_by`, `updated_by`, `created_at`, `updated_at`, `status_id`) VALUES
	(1, 'info@ansarvdp.gov.bd', 'https://ansarvdp.gov.bd', '01552400012', '02-7214931', 'বাংলাদেশ আনসার ও গ্রাম প্রতিরক্ষা বাহিনী, সদর দপ্তর, খিলগাঁও,ঢাকা-১২১৯', NULL, 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1535.4414359714247!2d90.41761487468005!3d23.750383216304037!3m2!1i1024!2i768!4f13.1!3m3!1m2!\r\n1s0x3755b864d4ec0215%3A0xa8e56d7dc5eaaf7a!2sAnsar%20%26%20VDP%20Head%20Quarter%2C%20Dhaka!5e0!3m2!1sen!2sbd!4v1742796164712!5m2!1sen!2sbd" \r\nwidth="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade', NULL, 1, 2, '2021-06-12 14:01:28', '2025-04-29 17:24:20', 1);

-- Dumping structure for table avcas.content_category
DROP TABLE IF EXISTS `content_category`;
CREATE TABLE IF NOT EXISTS `content_category` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `order` tinyint NOT NULL DEFAULT '0',
  `status` tinyint NOT NULL DEFAULT '0',
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_by` int NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.content_category: ~0 rows (approximately)
DELETE FROM `content_category`;
INSERT INTO `content_category` (`id`, `title`, `description`, `order`, `status`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
	(1, 'About', NULL, 1, 1, 1, '2024-09-25 05:18:03', 1, '2024-09-25 05:18:03');

-- Dumping structure for table avcas.designations
DROP TABLE IF EXISTS `designations`;
CREATE TABLE IF NOT EXISTS `designations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `training_designation` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=General,2=Training Designation',
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT '1=Inactive,2=Active',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `code` (`code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.designations: ~6 rows (approximately)
DELETE FROM `designations`;
INSERT INTO `designations` (`id`, `name`, `code`, `training_designation`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Assistant Director', 'AD', '1', 3, '1', '2024-12-05 10:22:26', 1, '2025-03-18 12:44:03', 1),
	(2, 'Deputy Deirector', 'DD', '1', 2, '1', '2024-12-05 10:23:25', 1, '2024-12-05 10:24:07', 1),
	(3, 'Director General', 'DG', '1', 1, '1', '2024-12-05 10:23:37', 1, '2024-12-05 10:23:44', 1),
	(4, 'Ansar', 'ANSAR', '2', 4, '1', '2025-01-20 07:44:44', 1, '2025-01-20 07:44:44', 1),
	(5, 'Assistant  Platoon Commander', 'APC', '2', 5, '1', '2025-01-20 07:45:08', 1, '2025-01-20 07:45:08', 1),
	(6, 'Platoon Commander', 'PC', '2', 6, '1', '2025-01-20 07:45:27', 1, '2025-03-18 12:53:53', 1);

-- Dumping structure for table avcas.directorates
DROP TABLE IF EXISTS `directorates`;
CREATE TABLE IF NOT EXISTS `directorates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT '1=Inactive,2=Active',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.directorates: ~4 rows (approximately)
DELETE FROM `directorates`;
INSERT INTO `directorates` (`id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Director of Admin', 1, '1', '2024-12-05 10:25:44', 1, '2024-12-05 10:26:43', 1),
	(2, 'Director of Defence', 2, '1', '2024-12-05 10:25:55', 1, '2024-12-05 10:25:55', 1),
	(3, 'Director of Health', 3, '1', '2024-12-05 10:26:14', 1, '2024-12-05 10:26:14', 1),
	(4, 'Director of Finance', 4, '1', '2024-12-05 10:26:37', 1, '2024-12-05 10:26:37', 1);

-- Dumping structure for table avcas.failed_jobs
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table avcas.failed_jobs: ~0 rows (approximately)
DELETE FROM `failed_jobs`;

-- Dumping structure for table avcas.grades
DROP TABLE IF EXISTS `grades`;
CREATE TABLE IF NOT EXISTS `grades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `code` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `code` (`code`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;

-- Dumping data for table avcas.grades: ~1 rows (approximately)
DELETE FROM `grades`;
INSERT INTO `grades` (`id`, `name`, `code`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Grade-1', 'g-1', 1, '1', '2025-05-04 11:17:07', 1, '2025-05-04 11:17:09', 1),
	(2, 'Grade-2', 'g-2', 2, '1', '2025-05-04 11:17:07', 1, '2025-05-04 11:17:09', 1);

-- Dumping structure for table avcas.history_logging
DROP TABLE IF EXISTS `history_logging`;
CREATE TABLE IF NOT EXISTS `history_logging` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type_id` int NOT NULL COMMENT '''1''=''login/logout'', ''2''=''user mgt'', ''3''=''Member''',
  `user_id` int NOT NULL,
  `login_date` date NOT NULL,
  `login_info` longtext CHARACTER SET utf32 COLLATE utf32_general_ci NOT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  KEY `FK_history_logging_users` (`user_id`),
  KEY `type_id` (`type_id`),
  CONSTRAINT `FK_history_logging_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=latin1;

-- Dumping data for table avcas.history_logging: ~12 rows (approximately)
DELETE FROM `history_logging`;
INSERT INTO `history_logging` (`id`, `type_id`, `user_id`, `login_date`, `login_info`) VALUES
	(1, 3, 1424, '2025-05-25', '{"6832ef07e131c":{"user_id":9,"date_time":"2025-05-25 16:20:55","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"6832f3438d2c8":{"user_id":10,"date_time":"2025-05-25 16:38:59","action":"Create Member","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"6832f3bd107b4":{"user_id":10,"date_time":"2025-05-25 16:41:01","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"::1"}}'),
	(2, 1, 1424, '2025-05-28', '{"6836a718193e5":{"operating_system":"Windows","browser":"Edge","browser_ip":"::1","login_datetime":"2025-05-28 12:03:04","logout_datetime":""},"6836e470bb684":{"operating_system":"Windows","browser":"Edge","browser_ip":"::1","login_datetime":"2025-05-28 16:24:48","logout_datetime":""}}'),
	(3, 3, 1424, '2025-05-28', '{"6836e4f358e9a":{"user_id":9,"date_time":"2025-05-28 16:26:59","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"6836e6c537d7a":{"user_id":10,"date_time":"2025-05-28 16:34:45","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"6836e6d4ecf9c":{"user_id":10,"date_time":"2025-05-28 16:35:00","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"6836e71f2915d":{"user_id":10,"date_time":"2025-05-28 16:36:15","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"::1"}}'),
	(4, 1, 1424, '2025-05-29', '{"68381b2a1d32e":{"operating_system":"Windows","browser":"Edge","browser_ip":"::1","login_datetime":"2025-05-29 14:30:34","logout_datetime":""},"68384a3d6d702":{"operating_system":"Windows","browser":"Edge","browser_ip":"::1","login_datetime":"2025-05-29 17:51:25","logout_datetime":""}}'),
	(5, 2, 1424, '2025-05-29', '{"68381f4a082c0":{"user_id":"1","date_time":"2025-05-29 14:48:10","action":"Role Permission Updated","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"68381f4a13e92":{"user_id":"1421","date_time":"2025-05-29 14:48:10","action":"Role Permission Updated","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"68381f4a20364":{"user_id":"1423","date_time":"2025-05-29 14:48:10","action":"Role Permission Updated","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"68381f4a2c6cf":{"user_id":"1422","date_time":"2025-05-29 14:48:10","action":"Role Permission Updated","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"68381f4a387f8":{"user_id":"2","date_time":"2025-05-29 14:48:10","action":"Role Permission Updated","operating_system":"Windows","browser":"Edge","ip_address":"::1"},"68381f5102a72":{"user_id":"1424","date_time":"2025-05-29 14:48:17","action":"Role Permission Updated","operating_system":"Windows","browser":"Edge","ip_address":"::1"}}'),
	(6, 1, 1424, '2025-06-01', '{"683bf58de8a1f":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-01 12:39:09","logout_datetime":""},"683c27edbe1b8":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-01 16:14:05","logout_datetime":"2025-06-01 16:17:14"},"683c2a3530cac":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-01 16:23:49","logout_datetime":""}}'),
	(7, 3, 1424, '2025-06-01', '{"683bf65b66457":{"user_id":2,"date_time":"2025-06-01 12:42:35","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"}}'),
	(8, 1, 1424, '2025-06-02', '{"683d22f208834":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-02 10:05:06","logout_datetime":""},"683d42f04a24b":{"operating_system":"Windows","browser":"Chrome","browser_ip":"192.168.68.116","login_datetime":"2025-06-02 12:21:36","logout_datetime":""}}'),
	(9, 3, 1424, '2025-06-02', '{"683d4798ce182":{"user_id":11,"date_time":"2025-06-02 12:41:28","action":"Create Member","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d484801655":{"user_id":11,"date_time":"2025-06-02 12:44:24","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d4910e2405":{"user_id":11,"date_time":"2025-06-02 12:47:44","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d492896c58":{"user_id":11,"date_time":"2025-06-02 12:48:08","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d493274991":{"user_id":11,"date_time":"2025-06-02 12:48:18","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d495a5c12f":{"user_id":11,"date_time":"2025-06-02 12:48:58","action":"Delete","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d498fb6ebb":{"user_id":1,"date_time":"2025-06-02 12:49:51","action":"Create Member","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d4ada4624f":{"user_id":1,"date_time":"2025-06-02 12:55:22","action":"Changed Status","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d4ae0ec6be":{"user_id":1,"date_time":"2025-06-02 12:55:28","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d4cef55fbe":{"user_id":1,"date_time":"2025-06-02 13:04:15","action":"Changed Status","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d56a8a2eff":{"user_id":1,"date_time":"2025-06-02 13:45:44","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d571fd8239":{"user_id":1,"date_time":"2025-06-02 13:47:43","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d572bbcb1f":{"user_id":1,"date_time":"2025-06-02 13:47:55","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d573129bcc":{"user_id":1,"date_time":"2025-06-02 13:48:01","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"683d5b688f50d":{"user_id":1,"date_time":"2025-06-02 14:06:00","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"}}'),
	(10, 1, 1424, '2025-06-03', '{"683e6a4b46e0e":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-03 09:21:47","logout_datetime":"2025-06-03 14:08:01"},"683eada00476c":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-03 14:09:04","logout_datetime":""},"683eaef477149":{"operating_system":"Windows","browser":"Chrome","browser_ip":"192.168.68.116","login_datetime":"2025-06-03 14:14:44","logout_datetime":""},"683eb27e9b439":{"operating_system":"Windows","browser":"Chrome","browser_ip":"192.168.68.116","login_datetime":"2025-06-03 14:29:50","logout_datetime":""}}'),
	(11, 3, 1424, '2025-06-03', '{"683e6b98dd0f1":{"user_id":1,"date_time":"2025-06-03 09:27:20","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"}}'),
	(12, 1, 1424, '2025-06-04', '{"683fc5d03f80c":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-04 10:04:32","logout_datetime":"2025-06-04 10:30:12"},"683fc63ac9d2f":{"operating_system":"Windows","browser":"Chrome","browser_ip":"192.168.68.113","login_datetime":"2025-06-04 10:06:18","logout_datetime":""},"683fcbe7b4269":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-04 10:30:31","logout_datetime":""},"683fcc4508593":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-04 10:32:05","logout_datetime":""},"683fd499d121f":{"operating_system":"Windows","browser":"Chrome","browser_ip":"192.168.68.113","login_datetime":"2025-06-04 11:07:37","logout_datetime":""},"68403d2bda16c":{"operating_system":"Windows","browser":"Chrome","browser_ip":"192.168.68.116","login_datetime":"2025-06-04 18:33:47","logout_datetime":""}}'),
	(13, 1, 1424, '2025-06-15', '{"684e3d86ce644":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-15 09:27:02","logout_datetime":""},"684e8d7dccdee":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.116","login_datetime":"2025-06-15 15:08:13","logout_datetime":""}}'),
	(14, 3, 1424, '2025-06-15', '{"684ea69204a28":{"user_id":1,"date_time":"2025-06-15 16:55:14","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"684eae03eb796":{"user_id":1,"date_time":"2025-06-15 17:26:59","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"684eae3f50ba6":{"user_id":1,"date_time":"2025-06-15 17:27:59","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"},"684eaf9b56972":{"user_id":1,"date_time":"2025-06-15 17:33:47","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.116"}}'),
	(15, 1, 2, '2025-06-17', '{"6850e1f697a8a":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.102","login_datetime":"2025-06-17 09:33:10","logout_datetime":""}}'),
	(16, 3, 2, '2025-06-17', '{"6850e213c5a71":{"user_id":1,"date_time":"2025-06-17 09:33:39","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.102"},"6850e2856b3c0":{"user_id":1,"date_time":"2025-06-17 09:35:33","action":"Edit","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.102"},"6850ecfac9aed":{"user_id":2,"date_time":"2025-06-17 10:20:10","action":"Create Member","operating_system":"Windows","browser":"Edge","ip_address":"192.168.68.102"}}'),
	(17, 1, 1424, '2025-06-17', '{"68510af1bf9de":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.102","login_datetime":"2025-06-17 12:28:01","logout_datetime":""}}'),
	(18, 1, 2, '2025-06-22', '{"685775e7b4d4c":{"operating_system":"Windows","browser":"Edge","browser_ip":"192.168.68.113","login_datetime":"2025-06-22 09:17:59","logout_datetime":""}}');

-- Dumping structure for table avcas.important_links
DROP TABLE IF EXISTS `important_links`;
CREATE TABLE IF NOT EXISTS `important_links` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `url` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT '''1'' =''active'', ''2''=''inactive''',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.important_links: ~0 rows (approximately)
DELETE FROM `important_links`;
INSERT INTO `important_links` (`id`, `title`, `url`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'বাংলাদেশ আনসার ও ভিডিপি', 'https://ansarvdp.gov.bd/', 1, '1', '2025-04-13 17:06:21', 1, '2025-04-13 17:06:23', 1);

-- Dumping structure for table avcas.jobs
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL DEFAULT '1',
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`),
  KEY `jobs_available_at_index` (`available_at`),
  KEY `jobs_reserved_at_index` (`reserved_at`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table avcas.jobs: ~2 rows (approximately)
DELETE FROM `jobs`;
INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
	(4, 'update_quota_setup', '{"uuid":"58380952-f837-4bbd-af4c-5ccde88a1d0a","displayName":"App\\\\Jobs\\\\UpdateQuotaSetupJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":0,"maxExceptions":null,"failOnTimeout":false,"backoff":"30","timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\UpdateQuotaSetupJob","command":"O:28:\\"App\\\\Jobs\\\\UpdateQuotaSetupJob\\":1:{s:5:\\"queue\\";s:18:\\"update_quota_setup\\";}"}}', 0, NULL, 1745735018, 1745735018),
	(5, 'update_quota_setup', '{"uuid":"a8827042-74cd-401f-aac7-b492fcc4c749","displayName":"App\\\\Jobs\\\\UpdateQuotaSetupJob","job":"Illuminate\\\\Queue\\\\CallQueuedHandler@call","maxTries":0,"maxExceptions":null,"failOnTimeout":false,"backoff":"30","timeout":null,"retryUntil":null,"data":{"commandName":"App\\\\Jobs\\\\UpdateQuotaSetupJob","command":"O:28:\\"App\\\\Jobs\\\\UpdateQuotaSetupJob\\":1:{s:5:\\"queue\\";s:18:\\"update_quota_setup\\";}"}}', 0, NULL, 1745747812, 1745747812);

-- Dumping structure for table avcas.ks_content
DROP TABLE IF EXISTS `ks_content`;
CREATE TABLE IF NOT EXISTS `ks_content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `content_cat_id` int NOT NULL DEFAULT '0',
  `embed_type` tinyint NOT NULL DEFAULT '0' COMMENT '1 = Embed , 0 = Not Embed',
  `short_info` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `upload_file` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `upload_original` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `featured_image` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `description` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `status_id` tinyint NOT NULL COMMENT '1 = Active, 0 = Inactive',
  `order` int NOT NULL,
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_ks_content_content_category` (`content_cat_id`),
  CONSTRAINT `FK_ks_content_content_category` FOREIGN KEY (`content_cat_id`) REFERENCES `content_category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;

-- Dumping data for table avcas.ks_content: ~0 rows (approximately)
DELETE FROM `ks_content`;
INSERT INTO `ks_content` (`id`, `title`, `content_cat_id`, `embed_type`, `short_info`, `upload_file`, `upload_original`, `featured_image`, `description`, `status_id`, `order`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
	(1, 'আনসার ও ভিডিপির ইতিহাস', 1, 0, '', NULL, NULL, NULL, '&lt;b&gt;বাংলাদেশ আনসার ও ব্যাটালিয়ন আনসার একটি সু-শৃঙ্খল বাহিনী, আর ভিলেজ ডিফেন্স পার্টি (ভিডিপি) হলো একটি স্বেচ্ছাসেবী বাহিনী, যার গ্রাম পর্যায়ে প্রায় ৫৮ লক্ষ সদস্য রয়েছে। ‘আনসার বাহিনী’ মূলত ‘সাধারণ আনসার’ এবং ‘অঙ্গীভূত আনসার’ নিয়ে গঠিত, যা সম্পূর্ণরূপে একটি বেসামরিক বাহিনী। অন্যদিকে, ব্যাটালিয়ন আনসার হলো একটি আধা-সামরিক বাহিনী। উভয় বাহিনীই আইন প্রয়োগকারী সংস্থা হিসেবে স্বরাষ্ট্র মন্ত্রণালয়ের জননিরাপত্তা বিভাগের অধীনে জননিরাপত্তার দায়িত্ব পালন করে। ব্যাটালিয়ন আনসার সরকারের একটি নিয়মিত বাহিনী।\r\nআনসার বাহিনীর নামকরণের প্রথম সংস্করণ ছিল ‘হোমগার্ড’, যা ১৯৪৬ সালে ব্রিটিশ সরকার ভারত ও তৎকালীন পূর্ববঙ্গে গঠন করেছিল। ব্রিটিশ শাসনের পতনের প্রেক্ষাপটে পাকিস্তান সরকার ১৯৪৮ সালের ১২ ফেব্রুয়ারি নতুন আইনের মাধ্যমে ‘হোমগার্ড’-এর পরিবর্তে ‘আনসার বাহিনী’ প্রতিষ্ঠা করে। পরবর্তীতে, ১৯৯৫ সালে এই বাহিনীকে নতুনভাবে গঠন করা হয়। বাংলাদেশে আনসার বাহিনীর প্রতিষ্ঠা দিবস হিসেবে ১২ ফেব্রুয়ারি ‘আনসার দিবস’ পালন করা হয়।\r\n&lt;/b&gt;', 1, 1, 1, 1424, '2024-09-25 05:18:39', '2025-05-25 10:14:53');

-- Dumping structure for table avcas.ks_menu
DROP TABLE IF EXISTS `ks_menu`;
CREATE TABLE IF NOT EXISTS `ks_menu` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) CHARACTER SET utf32 COLLATE utf32_general_ci NOT NULL,
  `icon` varchar(150) CHARACTER SET utf32 COLLATE utf32_general_ci DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `type_id` int NOT NULL,
  `url` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `content_id` int DEFAULT NULL,
  `top_bar` enum('0','1') CHARACTER SET utf32 COLLATE utf32_unicode_ci DEFAULT '0',
  `menu_bar` enum('0','1') CHARACTER SET utf32 COLLATE utf32_unicode_ci DEFAULT '0',
  `center_menu` enum('0','1') CHARACTER SET utf32 COLLATE utf32_general_ci DEFAULT '0',
  `icon_image` varchar(255) CHARACTER SET utf32 COLLATE utf32_general_ci DEFAULT NULL,
  `order` tinyint DEFAULT NULL,
  `login_status` tinyint NOT NULL DEFAULT '0' COMMENT '1=For logedIn user , 0 = For all users',
  `status_id` tinyint NOT NULL,
  `open_new_tab` tinyint NOT NULL COMMENT '1 = yes, 0 = no',
  `content_cat_id` int DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_ks_menu_ks_menu_type` (`type_id`),
  KEY `FK_ks_menu_ks_content` (`content_id`),
  KEY `FK_ks_menu_ks_menu` (`parent_id`),
  KEY `FK_ks_menu_content_category` (`content_cat_id`),
  CONSTRAINT `FK_ks_menu_content_category` FOREIGN KEY (`content_cat_id`) REFERENCES `content_category` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_ks_menu_ks_content` FOREIGN KEY (`content_id`) REFERENCES `ks_content` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_ks_menu_ks_menu` FOREIGN KEY (`parent_id`) REFERENCES `ks_menu` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_ks_menu_ks_menu_type` FOREIGN KEY (`type_id`) REFERENCES `ks_menu_type` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=latin1;

-- Dumping data for table avcas.ks_menu: ~8 rows (approximately)
DELETE FROM `ks_menu`;
INSERT INTO `ks_menu` (`id`, `title`, `icon`, `parent_id`, `type_id`, `url`, `content_id`, `top_bar`, `menu_bar`, `center_menu`, `icon_image`, `order`, `login_status`, `status_id`, `open_new_tab`, `content_cat_id`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
	(1, 'হোম', NULL, NULL, 1, NULL, NULL, NULL, '1', NULL, '67750300d5b6a_1.png', 1, 0, 1, 0, NULL, '2024-09-25 05:16:46', '2025-01-01 08:55:28', 1, 1),
	(2, 'আমাদের সম্পর্কিত', NULL, NULL, 2, '#', NULL, NULL, '1', NULL, '6775032341b94_1.png', 2, 0, 1, 0, NULL, '2024-09-25 05:17:33', '2025-01-01 08:56:03', 1, 1),
	(3, 'আনসার ও ভিডিপি\'র ইতিহাস', NULL, 2, 5, NULL, 1, NULL, '1', NULL, '67767bae0068e_1.png', 7, 0, 1, 0, 1, '2024-09-25 05:23:51', '2025-01-02 11:42:38', 1, 1),
	(16, 'মিডিয়া', NULL, NULL, 2, '#', NULL, NULL, '1', NULL, NULL, 3, 0, 2, 0, NULL, '2024-09-25 05:31:01', '2024-11-10 04:36:18', 1, 1),
	(17, 'সর্বশেষ সংবাদ ও ঘটনাবলী', NULL, 16, 13, NULL, NULL, NULL, '1', NULL, '66fd0f1b5050a_170.png', 8, 0, 2, 0, NULL, '2024-09-25 05:34:22', '2025-04-29 12:38:34', 1, 2),
	(23, 'যোগাযোগ', NULL, NULL, 11, NULL, NULL, NULL, '1', NULL, '6775035637d7a_1.png', 6, 0, 1, 0, NULL, '2024-09-25 05:36:10', '2025-01-01 08:56:54', 1, 1),
	(41, 'আবেদন করুন', NULL, NULL, 41, NULL, NULL, NULL, '1', NULL, '6775033dad941_1.png', 4, 0, 2, 0, NULL, '2024-11-27 05:30:29', '2025-01-01 08:56:29', 1, 1),
	(42, 'সাইন ইন', NULL, NULL, 42, NULL, NULL, NULL, '1', NULL, '67750349c6f41_1.png', 5, 0, 1, 0, NULL, '2024-12-24 06:25:09', '2025-01-01 08:56:41', 1, 1);

-- Dumping structure for table avcas.ks_menu_type
DROP TABLE IF EXISTS `ks_menu_type`;
CREATE TABLE IF NOT EXISTS `ks_menu_type` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `route` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=latin1;

-- Dumping data for table avcas.ks_menu_type: ~8 rows (approximately)
DELETE FROM `ks_menu_type`;
INSERT INTO `ks_menu_type` (`id`, `name`, `route`) VALUES
	(1, 'Home', ' '),
	(2, 'Custom Link', ' '),
	(5, 'Content', 'content-details'),
	(11, 'Contact Us', 'contact-us'),
	(12, 'Help', 'help'),
	(13, 'News And Events', 'news-and-events'),
	(41, 'Apply', 'apply'),
	(42, 'Sign In', 'sign-in');

-- Dumping structure for table avcas.ks_slider
DROP TABLE IF EXISTS `ks_slider`;
CREATE TABLE IF NOT EXISTS `ks_slider` (
  `id` int NOT NULL AUTO_INCREMENT,
  `caption` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `link` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `img_d_x` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT 'Image for desktop 1x  (588x260)',
  `order` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `status_id` tinyint NOT NULL COMMENT '1 = Active, 0 = Inactive',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Dumping data for table avcas.ks_slider: ~0 rows (approximately)
DELETE FROM `ks_slider`;
INSERT INTO `ks_slider` (`id`, `caption`, `link`, `img_d_x`, `order`, `created_by`, `updated_by`, `created_at`, `updated_at`, `status_id`) VALUES
	(1, NULL, NULL, 'slider_image67a1aa6e88486.jpg', 1, 1, 1424, '2024-12-05 10:56:30', '2025-04-30 17:52:24', 1);

-- Dumping structure for table avcas.members
DROP TABLE IF EXISTS `members`;
CREATE TABLE IF NOT EXISTS `members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `member_group_id` int NOT NULL,
  `member_type_id` int NOT NULL,
  `available_for_attendance` enum('1','2') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=yes,2=no',
  `attendance_type_id` int DEFAULT NULL,
  `status_column` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_value` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone_no` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_mobile_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `username` (`username`),
  KEY `FK_members_member_groups` (`member_group_id`),
  KEY `FK_members_member_types` (`member_type_id`),
  KEY `FK_members_attendance_types` (`attendance_type_id`),
  CONSTRAINT `FK_members_attendance_types` FOREIGN KEY (`attendance_type_id`) REFERENCES `attendance_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_members_member_groups` FOREIGN KEY (`member_group_id`) REFERENCES `member_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_members_member_types` FOREIGN KEY (`member_type_id`) REFERENCES `member_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table avcas.members: ~1 rows (approximately)
DELETE FROM `members`;
INSERT INTO `members` (`id`, `username`, `password`, `name`, `member_group_id`, `member_type_id`, `available_for_attendance`, `attendance_type_id`, `status_column`, `status_value`, `device_id`, `phone_no`, `otp_mobile_number`, `photo`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'admin', '$2y$10$4.sCDMoQ5cCQLvMVMVH8tOZWHXHE0rLbnxMtTYFd9pqDmGCXnrs8O', 'Tawhidur Rahman', 1, 2, '1', 1, NULL, NULL, NULL, NULL, '01777313363', NULL, '1', '2025-06-02 12:49:51', 1424, '2025-06-02 14:06:00', 1424),
	(2, 'shakil', '$2y$10$oqCL5IH1nbxn6O/adMGylOfrp9wIxNGwLhOyjgMdBo/4yOaSH/Djm', 'Shakil Hossen', 1, 2, '1', NULL, NULL, NULL, NULL, NULL, '01777313363', NULL, '1', '2025-06-17 10:20:10', 2, '2025-06-17 10:20:53', 2);

-- Dumping structure for table avcas.member_groups
DROP TABLE IF EXISTS `member_groups`;
CREATE TABLE IF NOT EXISTS `member_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `info` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.member_groups: ~3 rows (approximately)
DELETE FROM `member_groups`;
INSERT INTO `member_groups` (`id`, `name`, `info`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'AV HQ', 'AV HQ', 1, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:00:50', 1),
	(2, 'Unit', 'Unit', 2, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:01:04', 1);

-- Dumping structure for table avcas.member_otp_mobile_no_setup_logs
DROP TABLE IF EXISTS `member_otp_mobile_no_setup_logs`;
CREATE TABLE IF NOT EXISTS `member_otp_mobile_no_setup_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `user_id` int NOT NULL,
  `mobile_no` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `update_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_member_otp_mobile_no_setup_logs_users` (`admin_id`),
  KEY `FK_member_otp_mobile_no_setup_logs_members` (`user_id`),
  CONSTRAINT `FK_member_otp_mobile_no_setup_logs_members` FOREIGN KEY (`user_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_member_otp_mobile_no_setup_logs_users` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.member_otp_mobile_no_setup_logs: ~2 rows (approximately)
DELETE FROM `member_otp_mobile_no_setup_logs`;
INSERT INTO `member_otp_mobile_no_setup_logs` (`id`, `admin_id`, `user_id`, `mobile_no`, `update_time`) VALUES
	(5, 1424, 1, '01777313363', '2025-06-02 12:53:15'),
	(6, 2, 2, '01777313363', '2025-06-17 10:20:53');

-- Dumping structure for table avcas.member_to_projects
DROP TABLE IF EXISTS `member_to_projects`;
CREATE TABLE IF NOT EXISTS `member_to_projects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_id` int NOT NULL,
  `project_id` int NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_member_to_projects_projects` (`project_id`),
  KEY `FK_member_to_projects_members` (`member_id`),
  CONSTRAINT `FK_member_to_projects_members` FOREIGN KEY (`member_id`) REFERENCES `members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_member_to_projects_projects` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.member_to_projects: ~5 rows (approximately)
DELETE FROM `member_to_projects`;
INSERT INTO `member_to_projects` (`id`, `member_id`, `project_id`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 2, '2025-06-17 09:35:33', 2, '2025-06-17 09:35:33', 2),
	(2, 1, 13, '2025-06-17 09:35:33', 2, '2025-06-17 09:35:33', 2),
	(3, 1, 1, '2025-06-17 09:35:33', 2, '2025-06-17 09:35:33', 2),
	(5, 2, 24, '2025-06-17 10:20:10', 2, '2025-06-17 10:20:10', 2),
	(6, 2, 1, '2025-06-17 10:20:10', 2, '2025-06-17 10:20:10', 2);

-- Dumping structure for table avcas.member_types
DROP TABLE IF EXISTS `member_types`;
CREATE TABLE IF NOT EXISTS `member_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `info` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.member_types: ~2 rows (approximately)
DELETE FROM `member_types`;
INSERT INTO `member_types` (`id`, `name`, `info`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Public User (Attendance)', 'Public User for just attendence or get information', 1, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:00:50', 1),
	(2, 'Authenticated User (SSO)', 'Authenticated User for Login in their assigned projects', 2, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:01:04', 1);

-- Dumping structure for table avcas.message
DROP TABLE IF EXISTS `message`;
CREATE TABLE IF NOT EXISTS `message` (
  `id` int NOT NULL AUTO_INCREMENT,
  `message` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `status` tinyint DEFAULT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int NOT NULL,
  `updated_at` datetime NOT NULL,
  `updated_by` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Dumping data for table avcas.message: ~0 rows (approximately)
DELETE FROM `message`;
INSERT INTO `message` (`id`, `message`, `status`, `from_date`, `to_date`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'বাংলাদেশ আনসার ও ভিডিপি সি এ  সিস্টেমে স্বাগতম', 1, '2024-09-20', '2027-06-23', '2024-09-25 05:36:55', 170, '2025-06-03 14:03:30', 1424);

-- Dumping structure for table avcas.migrations
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table avcas.migrations: ~0 rows (approximately)
DELETE FROM `migrations`;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2025_06_04_095822_create_sessions_table', 1);

-- Dumping structure for table avcas.otp_limits
DROP TABLE IF EXISTS `otp_limits`;
CREATE TABLE IF NOT EXISTS `otp_limits` (
  `id` int NOT NULL AUTO_INCREMENT,
  `otp_limit` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `time_limit` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;

-- Dumping data for table avcas.otp_limits: ~0 rows (approximately)
DELETE FROM `otp_limits`;
INSERT INTO `otp_limits` (`id`, `otp_limit`, `time_limit`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, '30', '60', '2025-03-10 05:00:22', 1, '2025-06-02 04:09:30', 1424);

-- Dumping structure for table avcas.otp_mobile_no_setup_logs
DROP TABLE IF EXISTS `otp_mobile_no_setup_logs`;
CREATE TABLE IF NOT EXISTS `otp_mobile_no_setup_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,
  `user_id` int NOT NULL,
  `mobile_no` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `update_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_otp_mobile_no_setup_logs_users` (`admin_id`),
  KEY `FK_otp_mobile_no_setup_logs_users_2` (`user_id`),
  CONSTRAINT `FK_otp_mobile_no_setup_logs_users` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_otp_mobile_no_setup_logs_users_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1425 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.otp_mobile_no_setup_logs: ~1,424 rows (approximately)
DELETE FROM `otp_mobile_no_setup_logs`;
INSERT INTO `otp_mobile_no_setup_logs` (`id`, `admin_id`, `user_id`, `mobile_no`, `update_time`) VALUES
	(1, 1, 1, '01756167187', '2025-03-13 14:50:48'),
	(2, 1, 2, '01756167187', '2025-03-13 14:50:48'),
	(1421, 1, 1424, '01777313363', '2025-04-07 00:16:14'),
	(1422, 1, 1421, '01713145073', '2025-04-07 00:21:44'),
	(1423, 1, 1422, '01730038004', '2025-04-07 00:22:22'),
	(1424, 1, 1423, '01730038032', '2025-04-07 00:23:06');

-- Dumping structure for table avcas.otp_send_logs
DROP TABLE IF EXISTS `otp_send_logs`;
CREATE TABLE IF NOT EXISTS `otp_send_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ip` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `mobile_no` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `attempt` int DEFAULT NULL,
  `category` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT '''1'' = ''Send'', ''2'' = ''Resend''',
  `send_time` datetime NOT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.otp_send_logs: ~6 rows (approximately)
DELETE FROM `otp_send_logs`;
INSERT INTO `otp_send_logs` (`id`, `ip`, `mobile_no`, `email`, `attempt`, `category`, `send_time`) VALUES
	(1, '::1', '01777313363', NULL, 1, '1', '2025-06-17 09:07:27'),
	(2, '192.168.68.116', '01777313363', NULL, 2, '1', '2025-06-19 12:40:58'),
	(3, '192.168.68.116', '01777313363', NULL, 1, '2', '2025-06-02 10:10:20'),
	(4, '192.168.68.102', '01777313363', NULL, 5, '1', '2025-06-17 12:27:56'),
	(5, '192.168.68.126', '01777313363', NULL, 1, '1', '2025-06-03 14:02:00'),
	(6, '192.168.68.121', '01777313363', NULL, 2, '1', '2025-06-04 12:09:22'),
	(7, '192.168.68.113', '01777313363', NULL, 1, '1', '2025-06-19 15:57:35'),
	(8, '192.168.68.102', '01756167187', NULL, 1, '1', '2025-06-17 09:33:00'),
	(9, '192.168.68.110', '01777313363', NULL, 2, '1', '2025-06-19 12:49:49'),
	(10, '192.168.68.113', '01756167187', NULL, 1, '1', '2025-06-22 09:17:51');

-- Dumping structure for table avcas.personal_access_tokens
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table avcas.personal_access_tokens: ~7 rows (approximately)
DELETE FROM `personal_access_tokens`;
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
	(1, 'App\\Models\\Member', 298, 'member_token', '058b67447d464b5fa5630f574fcdf2afaca2185945fe20a58291f8768bebcdd1', '["*"]', '2025-04-29 05:43:17', NULL, '2025-04-29 05:42:07', '2025-04-29 05:43:17'),
	(2, 'App\\Models\\Member', 298, 'member_token', 'ee541d60373cf256c7f7892696e996fb918b86cab83be0839f3bddb50227910f', '["*"]', '2025-04-29 07:44:08', NULL, '2025-04-29 06:14:02', '2025-04-29 07:44:08'),
	(3, 'App\\Models\\Member', 298, 'member_token', 'd312111f65dd526f14204d7e0d8b8a536121d5bb39866dd9eecca3a4489f82c7', '["*"]', '2025-04-29 11:25:27', NULL, '2025-04-29 06:14:59', '2025-04-29 11:25:27'),
	(4, 'App\\Models\\Member', 298, 'member_token', 'ad09eeba6585a88b753948bd88368080629cade18076814703ade6bddc2ef871', '["*"]', '2025-04-29 10:06:24', NULL, '2025-04-29 06:57:38', '2025-04-29 10:06:24'),
	(5, 'App\\Models\\Member', 298, 'member_token', '2bd7083a0127b4aaf79d5f04dba2b52c175d9892d6b9c4ba7705504af25d138b', '["*"]', '2025-04-29 11:06:19', NULL, '2025-04-29 10:42:59', '2025-04-29 11:06:19'),
	(8, 'App\\Models\\Member', 298, 'member_token', '77a68be20d7661d0d2e8754848be0536bc987c372e60d4275c747f0686b83b54', '["*"]', NULL, NULL, '2025-05-04 03:54:12', '2025-05-04 03:54:12'),
	(9, 'App\\Models\\Member', 298, 'member_token', '21fec43a1fd5bd941e28a4c1bee529462de3c22ad094e8e5e97e36d6cedb1c1d', '["*"]', '2025-05-04 03:54:48', NULL, '2025-05-04 03:54:36', '2025-05-04 03:54:48');

-- Dumping structure for table avcas.projects
DROP TABLE IF EXISTS `projects`;
CREATE TABLE IF NOT EXISTS `projects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `project_url` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_url` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `login_guard` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'web',
  `success_redirect_url` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `table_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `username_column` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status_column` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_value` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT '0=Inactive,1=Active',
  `order` int NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- Dumping data for table avcas.projects: ~5 rows (approximately)
DELETE FROM `projects`;
INSERT INTO `projects` (`id`, `title`, `slug`, `photo`, `project_url`, `login_url`, `login_guard`, `success_redirect_url`, `table_name`, `username_column`, `status_column`, `status_value`, `status`, `order`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'AVMIS-ADMIN', 'avmis-admin', 'public/uploads/project/683ea3cec548a_AVMIS-ADMIN.png', 'http://192.168.68.128/avmis', 'http://192.168.68.128/avmis/sso-login', 'web', 'http://192.168.68.128/avmis/ctrlpanel-dashboard', 'users', 'username', NULL, NULL, '1', 4, '2025-05-04 12:43:32', 1, '2025-06-04 18:34:18', 1424),
	(2, 'APMIS-CIVIL', 'apmis-civil', 'public/uploads/project/683ea39740cc0_APMIS-CIVIL.png', 'http://192.168.68.128/apmis/civil', 'http://192.168.68.128/apmis/civil/sso-login', 'web', 'http://192.168.68.128/apmis/civil/admin/dashboard', 'users', 'email', NULL, NULL, '1', 1, '2025-05-04 12:15:44', 1, '2025-06-04 10:51:54', 1424),
	(13, 'APMIS-BATTALION', 'apmis-battalion', 'public/uploads/project/683ea3a4656b2_APMIS-BATTALION.png', 'http://192.168.68.128/apmis/battalion', 'http://192.168.68.128/apmis/battalion/sso-login', 'web', 'http://192.168.68.128/apmis/battalion/admin/dashboard', 'users', 'email', NULL, NULL, '1', 2, '2025-05-04 12:15:44', 1, '2025-06-04 10:51:48', 1424),
	(20, 'AVMIS-USER', 'avmis-user', 'public/uploads/project/683ea3d76abcd_AVMIS-USER.png', 'http://192.168.68.116/avmis', 'http://192.168.68.116/avmis/sso-login', 'members', 'http://192.168.68.116/avmis/members-dashboard', 'members', 'mobile_no', NULL, NULL, '0', 5, '2025-06-02 13:06:47', 1, '2025-06-03 14:24:07', 1424),
	(21, 'ANSAR ERP', 'ansar-erp', 'public/uploads/project/683ea3c0483fd_ANSAR ERP.png', 'http://192.168.68.118/ansarerp', 'http://192.168.68.118/ansarerp/sso-login', 'web', 'http://192.168.68.118/ansarerp', 'tbl_user', 'user_name', NULL, NULL, '0', 6, '2025-06-02 13:06:48', 1, '2025-06-03 14:24:12', 1424),
	(24, 'AVMIS-LIVE', 'avmis-live', 'public/uploads/project/683ea3b4a68c7_AVMIS-LIVE.png', 'https://avmis.ansarvdp.gov.bd/avmis', 'https://avmis.ansarvdp.gov.bd/avmis/sso-login', 'web', 'https://avmis.ansarvdp.gov.bd/avmis/ctrlpanel-dashboard', 'users', 'username', NULL, NULL, '1', 3, '2025-06-03 09:25:24', 1424, '2025-06-17 09:34:03', 2);

-- Dumping structure for table avcas.ranks
DROP TABLE IF EXISTS `ranks`;
CREATE TABLE IF NOT EXISTS `ranks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT '1=Inactive,2=Active',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Dumping data for table avcas.ranks: ~3 rows (approximately)
DELETE FROM `ranks`;
INSERT INTO `ranks` (`id`, `name`, `code`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Major General', 'Maj Gen', 1, '1', '2024-09-25 04:59:01', 1, '2025-04-07 00:24:51', 1421),
	(2, 'Brigadier General', 'Brig Gen', 2, '1', '2024-11-11 12:01:31', 1, '2025-04-07 00:25:31', 1421),
	(3, 'Colonel', 'Col', 3, '1', '2025-04-07 00:25:59', 1421, '2025-04-07 00:25:59', 1421);

-- Dumping structure for table avcas.saved_otps
DROP TABLE IF EXISTS `saved_otps`;
CREATE TABLE IF NOT EXISTS `saved_otps` (
  `id` int NOT NULL AUTO_INCREMENT,
  `device_id` varchar(50) CHARACTER SET armscii8 COLLATE armscii8_bin DEFAULT NULL,
  `mobile` varchar(50) CHARACTER SET armscii8 COLLATE armscii8_bin NOT NULL,
  `otp` varchar(10) CHARACTER SET armscii8 COLLATE armscii8_bin NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nid_mobile` (`device_id`,`mobile`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=armscii8 COLLATE=armscii8_bin;

-- Dumping data for table avcas.saved_otps: ~9 rows (approximately)
DELETE FROM `saved_otps`;
INSERT INTO `saved_otps` (`id`, `device_id`, `mobile`, `otp`, `created_at`) VALUES
	(4, '1508487533', '01876756959', '912753', '2025-04-30 15:49:52'),
	(5, '8253102274', '01623623038', '289322', '2025-04-30 15:54:47'),
	(7, NULL, '01777313361', '525775', '2025-04-30 15:56:43'),
	(8, NULL, '01777313361', '640887', '2025-04-30 15:56:59'),
	(9, '1508487533', '01876756958', '352919', '2025-04-30 16:03:56'),
	(11, '1508487533', '01856512585', '674968', '2025-04-30 16:06:13'),
	(13, '6908638452', '01777313363', '854965', '2025-04-30 16:25:50'),
	(17, '1508487533', '01874741436', '998530', '2025-04-30 17:17:21'),
	(19, '1508487533', '01845256959', '493075', '2025-04-30 16:43:36');

-- Dumping structure for table avcas.sessions
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_token` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table avcas.sessions: ~8 rows (approximately)
DELETE FROM `sessions`;
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `device_token`, `user_agent`, `payload`, `last_activity`) VALUES
	('1G2SCNYkFfIW8h2dftl5JeoOrHP6ww74GYeXneTG', NULL, '::1', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM2MxNm5vVFJtWVRKRllEVWtaQllqYW9kbFhmY0hIQXNab0tyUTZvcCI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0MjoiaHR0cDovL2xvY2FsaG9zdC9hdm1pcy9jdHJscGFuZWwtZGFzaGJvYXJkIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3QvYXZtaXMvY3RybHBhbmVsIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1750327045),
	('2FG5JZbxftxBbPIVsn6T8FjEBwHPOG93OUNfi8xc', NULL, '192.168.68.113', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN09rYlpHZm5IeDlWSVJrbzZpWWpFVFhiOFFFZEdOa2dLalc2SFJUOCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xOTIuMTY4LjY4LjExMy9hdmNhcy9zaWduLWluIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1750333463),
	('3h1Rfggx3WrnORREZeqyd8c8xAdan8k8ZEnW04Jp', 2, '192.168.68.113', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36 Edg/137.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiWlNuM3pRYTFzUkVqcEFZN2lHaHZPdG93OHdlT0dGajYyMTdSY2Q5UCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDE6Imh0dHA6Ly8xOTIuMTY4LjY4LjExMy9hdmNhcy9tZW1iZXIvY3JlYXRlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjtzOjg6ImxvZ2luX2lkIjtzOjEzOiI2ODU3NzVlN2I0ZDRjIjtzOjE0OiJwYWdpbmF0b3JDb3VudCI7czoyOiIxMCI7fQ==', 1750563318),
	('47bQGTq02dITEyPBlo43y8l5ZJk5q6FLtkxXLiOG', NULL, '192.168.68.113', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSGFMVWJaVEhYejJEN2tWS1lBUnpNSzRZelF5ZGpybnVVV2hPQVFieSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xOTIuMTY4LjY4LjExMy9hdmNhcy9zaWduLWluIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1750561607),
	('9MKjDdj28hEODsVQNwvdyTtTAherDwMVrbR2UFxB', NULL, '192.168.68.116', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQnBqMVhQOTRuRVRFanVPcG9BTFd6ZlJMQnNsSm9xYmVMNmFCQ2tNQyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NToiaHR0cDovLzE5Mi4xNjguNjguMTEzL2F2Y2FzL21lbWJlcnMtZGFzaGJvYXJkIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xOTIuMTY4LjY4LjExMy9hdmNhcy9zaWduLWluIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1750315427),
	('bAMjgfPX6b1Pyx2aLonXRc5o7lMejr0rgNMeyyWi', NULL, '192.168.68.113', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiajFVdTlSdjdIYTJFaHZreUIzS2RCZFppc1pDV2dWcjBvbEFrcFRITyI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czo0NToiaHR0cDovLzE5Mi4xNjguNjguMTEzL2F2Y2FzL21lbWJlcnMtZGFzaGJvYXJkIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xOTIuMTY4LjY4LjExMy9hdmNhcy9zaWduLWluIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1750318531),
	('bJN9oBEn8UufTOs4NKVnU0oaAL3pRmEyGNXvbbAQ', NULL, '192.168.68.132', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoiU0Znb2xtV0hkR0Y0VlVYeTdxakJMTG81SmFGblpLQU5NTHZmRzhvbyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1750316419),
	('qERS3pvpb2akg10D7UG2x8Gr2qaGAECLZxTzqOsj', 1, '192.168.68.110', 'dtf5d5d1708ca42e50286049807315d31a', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoicEgyWjFQVkpZMXdLYno3ZlVENkU0elVRRnh5R0owdVpOQXk3Y2VLeiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDU6Imh0dHA6Ly8xOTIuMTY4LjY4LjExMy9hdmNhcy9tZW1iZXJzLWRhc2hib2FyZCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTQ6ImxvZ2luX21lbWJlcnNfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTY6ImRldmljZV90b2tlbl90bXAiO3M6MToiMSI7fQ==', 1750315799);

-- Dumping structure for table avcas.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `user_group_type_id` int DEFAULT NULL,
  `user_group_id` int DEFAULT NULL,
  `rank_id` int DEFAULT NULL,
  `appointment_id` int DEFAULT NULL,
  `designation_id` int DEFAULT NULL,
  `grade_id` int DEFAULT NULL,
  `directorate_id` int DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `phone_no` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `otp_mobile_number` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `password_changed` tinyint DEFAULT NULL,
  `photo` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `signature` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `detail_address` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `recovery_attempt` datetime DEFAULT NULL,
  `recovery_link` varchar(1000) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `remember_token` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `user_group_id` (`user_group_id`),
  KEY `appointment_id` (`appointment_id`),
  KEY `rank_id` (`rank_id`),
  KEY `grade_id` (`grade_id`),
  KEY `full_name` (`full_name`),
  KEY `FK_users_user_group_types` (`user_group_type_id`),
  KEY `FK_users_designations` (`designation_id`),
  KEY `FK_users_directorates` (`directorate_id`),
  KEY `phone_no` (`phone_no`),
  CONSTRAINT `FK_users_appointments` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_users_designations` FOREIGN KEY (`designation_id`) REFERENCES `designations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_users_directorates` FOREIGN KEY (`directorate_id`) REFERENCES `directorates` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_users_grades` FOREIGN KEY (`grade_id`) REFERENCES `grades` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_users_ranks` FOREIGN KEY (`rank_id`) REFERENCES `ranks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_users_user_group_types` FOREIGN KEY (`user_group_type_id`) REFERENCES `user_group_types` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `FK_users_user_groups` FOREIGN KEY (`user_group_id`) REFERENCES `user_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1425 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Dumping data for table avcas.users: ~6 rows (approximately)
DELETE FROM `users`;
INSERT INTO `users` (`id`, `full_name`, `user_group_type_id`, `user_group_id`, `rank_id`, `appointment_id`, `designation_id`, `grade_id`, `directorate_id`, `email`, `phone_no`, `otp_mobile_number`, `username`, `password`, `password_changed`, `photo`, `signature`, `detail_address`, `status`, `recovery_attempt`, `recovery_link`, `remember_token`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`) VALUES
	(1, 'Tawhidur Rahman', 1, 1, 1, 1, 3, 1, 1, 'tawhidur.rahman@swapnoloke.com', '01756167187', '01756167187', 'superadmin', '$2y$10$K6iiIbChSfOeVNRrZuXc9u6DqZElPDqP5HpfJroANNybs0YBasJfK', 1, NULL, NULL, NULL, '1', NULL, NULL, 'iRJqb9MUHEEVYGkZuUGzn0muV2kSgFs3ka9s6TeSqPZUFFpxud48YrUYpb5t', '2017-09-09 20:36:22', 1, '2025-04-23 06:12:07', 1424, NULL),
	(2, 'Tawhidur Rahman', 1, 10, 1, 1, 3, 1, 1, 'admin@example.com', '01756167187', '01756167187', 'admin', '$2y$10$K6iiIbChSfOeVNRrZuXc9u6DqZElPDqP5HpfJroANNybs0YBasJfK', 1, NULL, NULL, NULL, '1', NULL, NULL, 'hojuB0gmev8NZF7ocs8qBiiyMTaYLoSWS08ELuyQ94m7OJgMGMDU637OuXEW', '2017-09-09 20:36:22', 1, '2025-04-06 10:36:03', 2, NULL),
	(1421, 'Abdul Motaleb Sazzad Mahmud, SGP, BAM, ndu, afwc, psc', 1, 10, 1, 1, NULL, NULL, 1, 'dgansar@ansarvdp.gov.bd', '+৮৮০২৪৭২১৪৪২২', '01713145073', 'dgansar', '$2y$10$nocv5n5Dot.7t4IUypfH..JQ7Tmb9ghRoRM0ILUHZmda94DQbp71y', 1, NULL, NULL, NULL, '1', NULL, NULL, NULL, '2025-04-06 17:29:53', 1, '2025-04-06 18:29:42', 1421, NULL),
	(1422, 'Md. Rafiqul Islam, BVM, PVMS, BVMS', 1, 10, NULL, NULL, NULL, NULL, 1, 'ddgtrg@ansarvdp.gov.bd', '+880247214958', '01730038004', 'ddgtrg', '$2y$10$GV8PBiZhd1VIQR4bPqdIdeh.er084bGvQRz27EsLOQwecnL.Ylqoi', 1, NULL, NULL, NULL, '1', NULL, NULL, NULL, '2025-04-06 17:31:35', 1, '2025-04-06 18:22:22', 1, NULL),
	(1423, 'Fatema-Tuz-Johara, BVMS', 1, 10, NULL, NULL, NULL, NULL, 1, 'dir_vdptrg@ansarvdp.gov.bd', '+৮৮০১৭৩০০৩৮০৩২', '01730038032', 'dirvdptrg', '$2y$10$7fFnv02Nx805m0nvQm1Jle7nrJocwDyswe/jV1bwoK3vJdnsz35kO', 1, NULL, NULL, NULL, '1', NULL, NULL, NULL, '2025-04-06 17:34:26', 1, '2025-04-06 18:23:06', 1, NULL),
	(1424, 'Md Shakil Hossen', 1, 1, NULL, NULL, NULL, NULL, 1, 'shakil.hossen@swapnoloke.live', '01777313363', '01777313363', 'shakil', '$2y$10$rlDqldC6Y9HbJUdt8L.hGeUjtVvmaBnrqQDfG5nAdB1fz5KOsFIqS', 1, NULL, NULL, NULL, '1', NULL, NULL, NULL, '2025-04-06 18:13:28', 1, '2025-04-06 18:16:14', 1, NULL);

-- Dumping structure for table avcas.user_groups
DROP TABLE IF EXISTS `user_groups`;
CREATE TABLE IF NOT EXISTS `user_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `info` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Dumping data for table avcas.user_groups: ~14 rows (approximately)
DELETE FROM `user_groups`;
INSERT INTO `user_groups` (`id`, `name`, `info`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Super Admin', 'Super Admin', 1, '1', '2024-11-10 13:59:52', 1, '2024-11-10 13:59:52', 1),
	(2, 'Observer', 'Observer', 12, '1', '2024-11-10 13:59:52', 1, '2024-12-04 10:03:09', 1),
	(3, 'RC', 'Range Commander', 3, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:00:50', 1),
	(4, 'DCA', 'District Commanding Authority', 4, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:01:04', 1),
	(5, 'UAVDO/TAVDO', 'Upazilla/Thana Ansar VDP Deployed Officer', 5, '1', '2024-11-10 13:59:52', 1, '2025-03-19 09:36:06', 1),
	(6, 'Trainee/Volunteer', 'Trainee/Volunteer', 14, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:01:58', 1),
	(7, 'Comdt', 'Commandant', 6, '1', '2024-11-10 13:59:52', 1, '2024-11-10 14:02:17', 1),
	(8, 'CI', 'Chief Instructor', 7, '1', '2024-11-10 13:59:52', 1, '2024-11-11 03:42:21', 1),
	(9, 'Instructor', 'Instructor', 13, '1', '2024-11-10 13:59:52', 1, '2024-11-11 03:39:47', 1),
	(10, 'Admin', 'Admin', 2, '1', '2025-03-20 11:44:48', 1, '2025-03-20 11:44:50', 1),
	(11, 'HQ Operator', 'HQ Operator', 8, '1', '2025-03-20 11:45:07', 1, '2025-03-20 11:45:08', 1),
	(12, 'DCA Operator', 'DCA Operator', 10, '1', '2025-03-20 11:45:07', 1, '2025-03-20 11:45:08', 1),
	(13, 'RC Operator', 'RC Operator', 9, '1', '2025-03-20 11:45:07', 1, '2025-03-20 11:45:08', 1),
	(14, 'UAVDO/TAVDO Operator', 'UAVDO/TAVDO Operator', 11, '1', '2025-03-20 11:45:07', 1, '2025-03-20 11:45:08', 1);

-- Dumping structure for table avcas.user_group_types
DROP TABLE IF EXISTS `user_group_types`;
CREATE TABLE IF NOT EXISTS `user_group_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `order` int NOT NULL,
  `status` enum('1','2') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '1' COMMENT '1=active,2=inactive',
  `created_at` datetime DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;

-- Dumping data for table avcas.user_group_types: ~3 rows (approximately)
DELETE FROM `user_group_types`;
INSERT INTO `user_group_types` (`id`, `name`, `order`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'AV HQ', 1, '1', '2024-10-22 04:33:19', 1, '2024-11-11 03:22:24', 1),
	(2, 'Unit', 2, '1', '2024-10-22 04:33:26', 1, '2024-11-11 03:22:24', 1),
	(3, 'Center', 3, '1', '2024-12-04 15:54:53', 1, '2024-12-04 15:54:56', 1);

-- Dumping structure for table avcas.user_permissions
DROP TABLE IF EXISTS `user_permissions`;
CREATE TABLE IF NOT EXISTS `user_permissions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `permission_list` longtext CHARACTER SET utf32 COLLATE utf32_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `FK_user_permissions_users` (`user_id`),
  CONSTRAINT `FK_user_permissions_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1425 DEFAULT CHARSET=utf8mb3;

-- Dumping data for table avcas.user_permissions: ~6 rows (approximately)
DELETE FROM `user_permissions`;
INSERT INTO `user_permissions` (`id`, `user_id`, `permission_list`, `created_at`, `updated_at`, `created_by`, `updated_by`) VALUES
	(1, 1, '["dashboard","dashboard.member-counting.card","dashboard.graph","dashboard.chart","dashboard.card","change_password_self.view,change_password_self.update","user_self_profile.view","user_self_profile.edit,user_self_profile.update","userGroupType.index","userGroupType.create,userGroupType.createModal,userGroupType.store","userGroupType.edit,userGroupType.update","userGroupType.destroy","userGroup.index","userGroup.create,userGroup.store","userGroup.edit,userGroup.update","userGroup.destroy","rank.index","rank.create,rank.store","rank.edit,rank.update","rank.destroy","designation.index","designation.create,designation.store","designation.edit,designation.update","designation.destroy","appointment.index","appointment.create,appointment.store","appointment.edit,appointment.update","appointment.destroy","branch.index","branch.create,branch.store","branch.edit,branch.update","branch.destroy","directorate.index","directorate.create,directorate.store","directorate.edit,directorate.update","directorate.destroy","grade.index","grade.create,grade.store","grade.edit,grade.update","grade.destroy","users.index,users.getUserGroupDependentData,users.getRange,users.getDistrict,users.getCityCorporation,users.getUpazila,users.getThana,users.getPourashava","users.create,users.store","users.edit,users.updateUser,users.update","users.destroy","users.statusChange","users.change_pass,users.passwordUpdate","users.getUserInfo","users.otpMobileNumberSetup,users.otpSend,users.otpReSend,users.otpVerifyAndSetupMobile","user-permission.index","user-permission.index","user-permission.show","user-permission.show","user-permission.save","user-permission.save","project.index","project.getProjectInfo","project.create,project.createModal,project.store","project.edit,project.update","project.destroy","member.index","member.create,member.store","member.edit,member.updateMember,member.update","member.destroy","member.statusChange","member.change_pass,member.passwordUpdate","member.getUserInfo","member.otpMobileNumberSetup,member.otpSend,member.otpReSend,member.otpVerifyAndSetupMobile","mass-upload-member.index,mass-upload-member.importAllMembers,mass-upload-member.show-imported-member,mass-upload-member.save-imported-member,mass-upload-member.show-error-member","menu.index,menu.filter,menu.getContentName,menu.getContentNameEdit,menu.getTypeWiseField,menu.getParentWiseOrder","menu.create,menu.createModal,menu.store","menu.edit,menu.update","menu.destroy","contentCategory.index,contentCategory.filter","contentCategory.create,contentCategory.createModal,contentCategory.store","contentCategory.edit,contentCategory.update","contentCategory.destroy","content.index,content.filter","content.create,content.createModal,content.store","content.edit,content.update","content.destroy","scrollmessage.index,scrollmessage.filter","scrollmessage.create,scrollmessage.createModal,scrollmessage.store","scrollmessage.edit,scrollmessage.update","scrollmessage.destroy","slider.index,slider.filter","slider.create,slider.createModal,slider.store","slider.edit,slider.update","slider.destroy","welcomeInfo.index","welcomeInfo.update","contact-info.index","contact-info.edit,contact-info.update","important-links.index,important-links.filter","important-links.create,important-links.createModal,important-links.store","important-links.edit,important-links.update","important-links.destroy","otpLimit.index","otpLimit.update","login-logout-report.index,login-logout-report.generate","log-report.index,log-report.generate","sms-log-report.index,sms-log-report.generate","nid-verify-log-report.index,nid-verify-log-report.generate","traffic-dashboard.index","page-wise-traffic-report.index,page-wise-traffic-report.filter","date-wise-traffic-report.index,date-wise-traffic-report.filter,date-wise-traffic-report.getUniqueVisitDetails,date-wise-traffic-report.getMorePage"]', '2019-11-17 03:42:44', '2025-05-29 08:48:09', 1424, 1424),
	(2, 2, '["dashboard","dashboard.member-counting.card","dashboard.graph","dashboard.chart","dashboard.card","change_password_self.view,change_password_self.update","user_self_profile.view","user_self_profile.edit,user_self_profile.update","userGroupType.index","userGroupType.create,userGroupType.createModal,userGroupType.store","userGroupType.edit,userGroupType.update","userGroupType.destroy","userGroup.index","userGroup.create,userGroup.store","userGroup.edit,userGroup.update","userGroup.destroy","rank.index","rank.create,rank.store","rank.edit,rank.update","rank.destroy","designation.index","designation.create,designation.store","designation.edit,designation.update","designation.destroy","appointment.index","appointment.create,appointment.store","appointment.edit,appointment.update","appointment.destroy","branch.index","branch.create,branch.store","branch.edit,branch.update","branch.destroy","directorate.index","directorate.create,directorate.store","directorate.edit,directorate.update","directorate.destroy","grade.index","grade.create,grade.store","grade.edit,grade.update","grade.destroy","users.index,users.getUserGroupDependentData,users.getRange,users.getDistrict,users.getCityCorporation,users.getUpazila,users.getThana,users.getPourashava","users.create,users.store","users.edit,users.updateUser,users.update","users.destroy","users.statusChange","users.change_pass,users.passwordUpdate","users.getUserInfo","users.otpMobileNumberSetup,users.otpSend,users.otpReSend,users.otpVerifyAndSetupMobile","user-permission.index","user-permission.index","user-permission.show","user-permission.show","user-permission.save","user-permission.save","project.index","project.getProjectInfo","project.create,project.createModal,project.store","project.edit,project.update","project.destroy","member.index","member.create,member.store","member.edit,member.updateMember,member.update","member.destroy","member.statusChange","member.change_pass,member.passwordUpdate","member.getUserInfo","member.otpMobileNumberSetup,member.otpSend,member.otpReSend,member.otpVerifyAndSetupMobile","mass-upload-member.index,mass-upload-member.importAllMembers,mass-upload-member.show-imported-member,mass-upload-member.save-imported-member,mass-upload-member.show-error-member","menu.index,menu.filter,menu.getContentName,menu.getContentNameEdit,menu.getTypeWiseField,menu.getParentWiseOrder","menu.create,menu.createModal,menu.store","menu.edit,menu.update","menu.destroy","contentCategory.index,contentCategory.filter","contentCategory.create,contentCategory.createModal,contentCategory.store","contentCategory.edit,contentCategory.update","contentCategory.destroy","content.index,content.filter","content.create,content.createModal,content.store","content.edit,content.update","content.destroy","scrollmessage.index,scrollmessage.filter","scrollmessage.create,scrollmessage.createModal,scrollmessage.store","scrollmessage.edit,scrollmessage.update","scrollmessage.destroy","slider.index,slider.filter","slider.create,slider.createModal,slider.store","slider.edit,slider.update","slider.destroy","welcomeInfo.index","welcomeInfo.update","contact-info.index","contact-info.edit,contact-info.update","important-links.index,important-links.filter","important-links.create,important-links.createModal,important-links.store","important-links.edit,important-links.update","important-links.destroy","otpLimit.index","otpLimit.update","login-logout-report.index,login-logout-report.generate","log-report.index,log-report.generate","sms-log-report.index,sms-log-report.generate","nid-verify-log-report.index,nid-verify-log-report.generate","traffic-dashboard.index","page-wise-traffic-report.index,page-wise-traffic-report.filter","date-wise-traffic-report.index,date-wise-traffic-report.filter,date-wise-traffic-report.getUniqueVisitDetails,date-wise-traffic-report.getMorePage"]', '2019-11-17 03:42:44', '2025-05-29 08:48:10', 1424, 1424),
	(1421, 1421, '["dashboard","dashboard.member-counting.card","dashboard.graph","dashboard.chart","dashboard.card","change_password_self.view,change_password_self.update","user_self_profile.view","user_self_profile.edit,user_self_profile.update","userGroupType.index","userGroupType.create,userGroupType.createModal,userGroupType.store","userGroupType.edit,userGroupType.update","userGroupType.destroy","userGroup.index","userGroup.create,userGroup.store","userGroup.edit,userGroup.update","userGroup.destroy","rank.index","rank.create,rank.store","rank.edit,rank.update","rank.destroy","designation.index","designation.create,designation.store","designation.edit,designation.update","designation.destroy","appointment.index","appointment.create,appointment.store","appointment.edit,appointment.update","appointment.destroy","branch.index","branch.create,branch.store","branch.edit,branch.update","branch.destroy","directorate.index","directorate.create,directorate.store","directorate.edit,directorate.update","directorate.destroy","grade.index","grade.create,grade.store","grade.edit,grade.update","grade.destroy","users.index,users.getUserGroupDependentData,users.getRange,users.getDistrict,users.getCityCorporation,users.getUpazila,users.getThana,users.getPourashava","users.create,users.store","users.edit,users.updateUser,users.update","users.destroy","users.statusChange","users.change_pass,users.passwordUpdate","users.getUserInfo","users.otpMobileNumberSetup,users.otpSend,users.otpReSend,users.otpVerifyAndSetupMobile","user-permission.index","user-permission.index","user-permission.show","user-permission.show","user-permission.save","user-permission.save","project.index","project.getProjectInfo","project.create,project.createModal,project.store","project.edit,project.update","project.destroy","member.index","member.create,member.store","member.edit,member.updateMember,member.update","member.destroy","member.statusChange","member.change_pass,member.passwordUpdate","member.getUserInfo","member.otpMobileNumberSetup,member.otpSend,member.otpReSend,member.otpVerifyAndSetupMobile","mass-upload-member.index,mass-upload-member.importAllMembers,mass-upload-member.show-imported-member,mass-upload-member.save-imported-member,mass-upload-member.show-error-member","menu.index,menu.filter,menu.getContentName,menu.getContentNameEdit,menu.getTypeWiseField,menu.getParentWiseOrder","menu.create,menu.createModal,menu.store","menu.edit,menu.update","menu.destroy","contentCategory.index,contentCategory.filter","contentCategory.create,contentCategory.createModal,contentCategory.store","contentCategory.edit,contentCategory.update","contentCategory.destroy","content.index,content.filter","content.create,content.createModal,content.store","content.edit,content.update","content.destroy","scrollmessage.index,scrollmessage.filter","scrollmessage.create,scrollmessage.createModal,scrollmessage.store","scrollmessage.edit,scrollmessage.update","scrollmessage.destroy","slider.index,slider.filter","slider.create,slider.createModal,slider.store","slider.edit,slider.update","slider.destroy","welcomeInfo.index","welcomeInfo.update","contact-info.index","contact-info.edit,contact-info.update","important-links.index,important-links.filter","important-links.create,important-links.createModal,important-links.store","important-links.edit,important-links.update","important-links.destroy","otpLimit.index","otpLimit.update","login-logout-report.index,login-logout-report.generate","log-report.index,log-report.generate","sms-log-report.index,sms-log-report.generate","nid-verify-log-report.index,nid-verify-log-report.generate","traffic-dashboard.index","page-wise-traffic-report.index,page-wise-traffic-report.filter","date-wise-traffic-report.index,date-wise-traffic-report.filter,date-wise-traffic-report.getUniqueVisitDetails,date-wise-traffic-report.getMorePage"]', '2025-04-06 17:29:53', '2025-05-29 08:48:10', 1424, 1424),
	(1422, 1422, '["dashboard","dashboard.member-counting.card","dashboard.graph","dashboard.chart","dashboard.card","change_password_self.view,change_password_self.update","user_self_profile.view","user_self_profile.edit,user_self_profile.update","userGroupType.index","userGroupType.create,userGroupType.createModal,userGroupType.store","userGroupType.edit,userGroupType.update","userGroupType.destroy","userGroup.index","userGroup.create,userGroup.store","userGroup.edit,userGroup.update","userGroup.destroy","rank.index","rank.create,rank.store","rank.edit,rank.update","rank.destroy","designation.index","designation.create,designation.store","designation.edit,designation.update","designation.destroy","appointment.index","appointment.create,appointment.store","appointment.edit,appointment.update","appointment.destroy","branch.index","branch.create,branch.store","branch.edit,branch.update","branch.destroy","directorate.index","directorate.create,directorate.store","directorate.edit,directorate.update","directorate.destroy","grade.index","grade.create,grade.store","grade.edit,grade.update","grade.destroy","users.index,users.getUserGroupDependentData,users.getRange,users.getDistrict,users.getCityCorporation,users.getUpazila,users.getThana,users.getPourashava","users.create,users.store","users.edit,users.updateUser,users.update","users.destroy","users.statusChange","users.change_pass,users.passwordUpdate","users.getUserInfo","users.otpMobileNumberSetup,users.otpSend,users.otpReSend,users.otpVerifyAndSetupMobile","user-permission.index","user-permission.index","user-permission.show","user-permission.show","user-permission.save","user-permission.save","project.index","project.getProjectInfo","project.create,project.createModal,project.store","project.edit,project.update","project.destroy","member.index","member.create,member.store","member.edit,member.updateMember,member.update","member.destroy","member.statusChange","member.change_pass,member.passwordUpdate","member.getUserInfo","member.otpMobileNumberSetup,member.otpSend,member.otpReSend,member.otpVerifyAndSetupMobile","mass-upload-member.index,mass-upload-member.importAllMembers,mass-upload-member.show-imported-member,mass-upload-member.save-imported-member,mass-upload-member.show-error-member","menu.index,menu.filter,menu.getContentName,menu.getContentNameEdit,menu.getTypeWiseField,menu.getParentWiseOrder","menu.create,menu.createModal,menu.store","menu.edit,menu.update","menu.destroy","contentCategory.index,contentCategory.filter","contentCategory.create,contentCategory.createModal,contentCategory.store","contentCategory.edit,contentCategory.update","contentCategory.destroy","content.index,content.filter","content.create,content.createModal,content.store","content.edit,content.update","content.destroy","scrollmessage.index,scrollmessage.filter","scrollmessage.create,scrollmessage.createModal,scrollmessage.store","scrollmessage.edit,scrollmessage.update","scrollmessage.destroy","slider.index,slider.filter","slider.create,slider.createModal,slider.store","slider.edit,slider.update","slider.destroy","welcomeInfo.index","welcomeInfo.update","contact-info.index","contact-info.edit,contact-info.update","important-links.index,important-links.filter","important-links.create,important-links.createModal,important-links.store","important-links.edit,important-links.update","important-links.destroy","otpLimit.index","otpLimit.update","login-logout-report.index,login-logout-report.generate","log-report.index,log-report.generate","sms-log-report.index,sms-log-report.generate","nid-verify-log-report.index,nid-verify-log-report.generate","traffic-dashboard.index","page-wise-traffic-report.index,page-wise-traffic-report.filter","date-wise-traffic-report.index,date-wise-traffic-report.filter,date-wise-traffic-report.getUniqueVisitDetails,date-wise-traffic-report.getMorePage"]', '2025-04-06 17:31:35', '2025-05-29 08:48:10', 1424, 1424),
	(1423, 1423, '["dashboard","dashboard.member-counting.card","dashboard.graph","dashboard.chart","dashboard.card","change_password_self.view,change_password_self.update","user_self_profile.view","user_self_profile.edit,user_self_profile.update","userGroupType.index","userGroupType.create,userGroupType.createModal,userGroupType.store","userGroupType.edit,userGroupType.update","userGroupType.destroy","userGroup.index","userGroup.create,userGroup.store","userGroup.edit,userGroup.update","userGroup.destroy","rank.index","rank.create,rank.store","rank.edit,rank.update","rank.destroy","designation.index","designation.create,designation.store","designation.edit,designation.update","designation.destroy","appointment.index","appointment.create,appointment.store","appointment.edit,appointment.update","appointment.destroy","branch.index","branch.create,branch.store","branch.edit,branch.update","branch.destroy","directorate.index","directorate.create,directorate.store","directorate.edit,directorate.update","directorate.destroy","grade.index","grade.create,grade.store","grade.edit,grade.update","grade.destroy","users.index,users.getUserGroupDependentData,users.getRange,users.getDistrict,users.getCityCorporation,users.getUpazila,users.getThana,users.getPourashava","users.create,users.store","users.edit,users.updateUser,users.update","users.destroy","users.statusChange","users.change_pass,users.passwordUpdate","users.getUserInfo","users.otpMobileNumberSetup,users.otpSend,users.otpReSend,users.otpVerifyAndSetupMobile","user-permission.index","user-permission.index","user-permission.show","user-permission.show","user-permission.save","user-permission.save","project.index","project.getProjectInfo","project.create,project.createModal,project.store","project.edit,project.update","project.destroy","member.index","member.create,member.store","member.edit,member.updateMember,member.update","member.destroy","member.statusChange","member.change_pass,member.passwordUpdate","member.getUserInfo","member.otpMobileNumberSetup,member.otpSend,member.otpReSend,member.otpVerifyAndSetupMobile","mass-upload-member.index,mass-upload-member.importAllMembers,mass-upload-member.show-imported-member,mass-upload-member.save-imported-member,mass-upload-member.show-error-member","menu.index,menu.filter,menu.getContentName,menu.getContentNameEdit,menu.getTypeWiseField,menu.getParentWiseOrder","menu.create,menu.createModal,menu.store","menu.edit,menu.update","menu.destroy","contentCategory.index,contentCategory.filter","contentCategory.create,contentCategory.createModal,contentCategory.store","contentCategory.edit,contentCategory.update","contentCategory.destroy","content.index,content.filter","content.create,content.createModal,content.store","content.edit,content.update","content.destroy","scrollmessage.index,scrollmessage.filter","scrollmessage.create,scrollmessage.createModal,scrollmessage.store","scrollmessage.edit,scrollmessage.update","scrollmessage.destroy","slider.index,slider.filter","slider.create,slider.createModal,slider.store","slider.edit,slider.update","slider.destroy","welcomeInfo.index","welcomeInfo.update","contact-info.index","contact-info.edit,contact-info.update","important-links.index,important-links.filter","important-links.create,important-links.createModal,important-links.store","important-links.edit,important-links.update","important-links.destroy","otpLimit.index","otpLimit.update","login-logout-report.index,login-logout-report.generate","log-report.index,log-report.generate","sms-log-report.index,sms-log-report.generate","nid-verify-log-report.index,nid-verify-log-report.generate","traffic-dashboard.index","page-wise-traffic-report.index,page-wise-traffic-report.filter","date-wise-traffic-report.index,date-wise-traffic-report.filter,date-wise-traffic-report.getUniqueVisitDetails,date-wise-traffic-report.getMorePage"]', '2025-04-06 17:34:26', '2025-05-29 08:48:10', 1424, 1424),
	(1424, 1424, '["dashboard","dashboard.member-counting.card","dashboard.graph","dashboard.chart","dashboard.card","change_password_self.view,change_password_self.update","user_self_profile.view","user_self_profile.edit,user_self_profile.update","userGroupType.index","userGroupType.create,userGroupType.createModal,userGroupType.store","userGroupType.edit,userGroupType.update","userGroupType.destroy","userGroup.index","userGroup.create,userGroup.store","userGroup.edit,userGroup.update","userGroup.destroy","rank.index","rank.create,rank.store","rank.edit,rank.update","rank.destroy","designation.index","designation.create,designation.store","designation.edit,designation.update","designation.destroy","appointment.index","appointment.create,appointment.store","appointment.edit,appointment.update","appointment.destroy","branch.index","branch.create,branch.store","branch.edit,branch.update","branch.destroy","directorate.index","directorate.create,directorate.store","directorate.edit,directorate.update","directorate.destroy","grade.index","grade.create,grade.store","grade.edit,grade.update","grade.destroy","users.index,users.getUserGroupDependentData,users.getRange,users.getDistrict,users.getCityCorporation,users.getUpazila,users.getThana,users.getPourashava","users.create,users.store","users.edit,users.updateUser,users.update","users.destroy","users.statusChange","users.change_pass,users.passwordUpdate","users.getUserInfo","users.otpMobileNumberSetup,users.otpSend,users.otpReSend,users.otpVerifyAndSetupMobile","user-permission.index","user-permission.show","user-permission.save","project.index","project.getProjectInfo","project.create,project.createModal,project.store","project.edit,project.update","project.destroy","member.index","member.create,member.store","member.edit,member.updateMember,member.update","member.destroy","member.statusChange","member.change_pass,member.passwordUpdate","member.getUserInfo","member.otpMobileNumberSetup,member.otpSend,member.otpReSend,member.otpVerifyAndSetupMobile","mass-upload-member.index,mass-upload-member.importAllMembers,mass-upload-member.show-imported-member,mass-upload-member.save-imported-member,mass-upload-member.show-error-member","menu.index,menu.filter,menu.getContentName,menu.getContentNameEdit,menu.getTypeWiseField,menu.getParentWiseOrder","menu.create,menu.createModal,menu.store","menu.edit,menu.update","menu.destroy","contentCategory.index,contentCategory.filter","contentCategory.create,contentCategory.createModal,contentCategory.store","contentCategory.edit,contentCategory.update","contentCategory.destroy","content.index,content.filter","content.create,content.createModal,content.store","content.edit,content.update","content.destroy","scrollmessage.index,scrollmessage.filter","scrollmessage.create,scrollmessage.createModal,scrollmessage.store","scrollmessage.edit,scrollmessage.update","scrollmessage.destroy","slider.index,slider.filter","slider.create,slider.createModal,slider.store","slider.edit,slider.update","slider.destroy","welcomeInfo.index","welcomeInfo.update","contact-info.index","contact-info.edit,contact-info.update","important-links.index,important-links.filter","important-links.create,important-links.createModal,important-links.store","important-links.edit,important-links.update","important-links.destroy","otpLimit.index","otpLimit.update","login-logout-report.index,login-logout-report.generate","log-report.index,log-report.generate","sms-log-report.index,sms-log-report.generate","nid-verify-log-report.index,nid-verify-log-report.generate","traffic-dashboard.index","page-wise-traffic-report.index,page-wise-traffic-report.filter","date-wise-traffic-report.index,date-wise-traffic-report.filter,date-wise-traffic-report.getUniqueVisitDetails,date-wise-traffic-report.getMorePage"]', '2025-04-06 18:13:28', '2025-05-29 08:48:17', 1424, 1424);

-- Dumping structure for table avcas.welcome_info
DROP TABLE IF EXISTS `welcome_info`;
CREATE TABLE IF NOT EXISTS `welcome_info` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` mediumtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci ROW_FORMAT=COMPACT;

-- Dumping data for table avcas.welcome_info: ~0 rows (approximately)
DELETE FROM `welcome_info`;
INSERT INTO `welcome_info` (`id`, `title`, `content`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'বাংলাদেশ আনসার ও ভিডিপি সি এ সিস্টেমে স্বাগতম', 'বাংলাদেশ আনসার ও ব্যাটালিয়ন আনসার একটি সু-শৃঙ্খল বাহিনী, আর ভিলেজ ডিফেন্স পার্টি (ভিডিপি) হলো একটি স্বেচ্ছাসেবী বাহিনী, যার গ্রাম পর্যায়ে প্রায় ৫৮ লক্ষ সদস্য রয়েছে। ‘আনসার বাহিনী’ মূলত ‘সাধারণ আনসার’ এবং ‘অঙ্গীভূত আনসার’ নিয়ে গঠিত, যা সম্পূর্ণরূপে একটি বেসামরিক বাহিনী। অন্যদিকে, ব্যাটালিয়ন আনসার হলো একটি আধা-সামরিক বাহিনী। উভয় বাহিনীই আইন প্রয়োগকারী সংস্থা হিসেবে স্বরাষ্ট্র মন্ত্রণালয়ের জননিরাপত্তা বিভাগের অধীনে জননিরাপত্তার দায়িত্ব পালন করে। ব্যাটালিয়ন আনসার সরকারের একটি নিয়মিত বাহিনী।', '2024-09-24 17:40:13', 1, '2025-06-03 08:04:07', 1424);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
