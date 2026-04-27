-- --------------------------------------------------------
-- Host:                         blpjjhf3wl0fjhmjvhnm-mysql.services.clever-cloud.com
-- Server version:               8.0.22-13 - Exherbo
-- Server OS:                    Linux
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for blpjjhf3wl0fjhmjvhnm
CREATE DATABASE IF NOT EXISTS `blpjjhf3wl0fjhmjvhnm` /*!40100 DEFAULT CHARACTER SET utf8 */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `blpjjhf3wl0fjhmjvhnm`;

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.competency_evaluations
CREATE TABLE IF NOT EXISTS `competency_evaluations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `evaluation_month` varchar(7) NOT NULL,
  `frugality` int DEFAULT NULL,
  `productivity` int DEFAULT NULL,
  `creativity` int DEFAULT NULL,
  `responsibility` int DEFAULT NULL,
  `teamwork` int DEFAULT NULL,
  `evaluated_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`evaluation_month`),
  KEY `evaluated_by` (`evaluated_by`),
  CONSTRAINT `competency_evaluations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `competency_evaluations_ibfk_2` FOREIGN KEY (`evaluated_by`) REFERENCES `users` (`id`),
  CONSTRAINT `competency_evaluations_chk_1` CHECK ((`frugality` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_2` CHECK ((`productivity` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_3` CHECK ((`creativity` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_4` CHECK ((`responsibility` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_5` CHECK ((`teamwork` between 1 and 5))
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.competency_evaluations: ~0 rows (approximately)

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.kpi_categories
CREATE TABLE IF NOT EXISTS `kpi_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_key` varchar(50) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_key` (`category_key`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.kpi_categories: ~5 rows (approximately)
INSERT INTO `kpi_categories` (`id`, `category_key`, `category_name`, `description`, `created_at`, `updated_at`) VALUES
	(1, 'A', 'Frugality on resources use', 'Efficient use of resources (17/20)', '2025-12-21 05:05:07', '2025-12-21 05:05:07'),
	(2, 'B', 'Productivity', 'Work output and efficiency (14/20)', '2025-12-21 05:05:07', '2025-12-21 05:05:07'),
	(3, 'C', 'Creativity', 'Innovation and creative solutions (12/20)', '2025-12-21 05:05:07', '2025-12-21 05:05:07'),
	(4, 'D', 'Responsibility', 'Accountability and ownership (14/20)', '2025-12-21 05:05:07', '2025-12-21 05:05:07'),
	(5, 'E', 'Team work', 'Collaboration and teamwork (12/20)', '2025-12-21 05:05:07', '2025-12-21 05:05:07');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.kpi_vise_percentage
CREATE TABLE IF NOT EXISTS `kpi_vise_percentage` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `month_year` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kpi_category_id` int NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_kpi_month` (`user_id`,`kpi_category_id`,`month_year`),
  KEY `user_id` (`user_id`),
  KEY `kpi_category_id` (`kpi_category_id`),
  CONSTRAINT `kpi_vise_percentage_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `kpi_vise_percentage_ibfk_2` FOREIGN KEY (`kpi_category_id`) REFERENCES `kpi_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.kpi_vise_percentage: ~25 rows (approximately)
INSERT INTO `kpi_vise_percentage` (`id`, `user_id`, `month_year`, `kpi_category_id`, `percentage`, `created_at`, `updated_at`, `comment`) VALUES
	(1, 2, '2026-01', 1, 45.00, '2026-01-03 18:22:35', '2026-01-03 18:22:35', 'I\'m Average'),
	(2, 2, '2026-01', 2, 98.00, '2026-01-03 18:22:35', '2026-01-03 18:22:35', 'I\'m Excellent'),
	(3, 2, '2026-01', 3, 83.00, '2026-01-03 18:22:36', '2026-01-03 18:22:36', 'I\'m Excellent'),
	(4, 2, '2026-01', 4, 76.00, '2026-01-03 18:22:36', '2026-01-03 18:22:36', 'I\'m Good'),
	(5, 2, '2026-01', 5, 77.00, '2026-01-03 18:22:37', '2026-01-03 18:22:37', 'I\'m Good'),
	(6, 6, '2026-01', 1, 82.00, '2026-01-03 18:22:38', '2026-01-03 18:22:38', 'I\'m Excellent'),
	(7, 6, '2026-01', 2, 94.00, '2026-01-03 18:22:38', '2026-01-03 18:22:38', 'I\'m Excellent'),
	(8, 6, '2026-01', 3, 73.00, '2026-01-03 18:22:38', '2026-01-03 18:22:38', 'I\'m Good'),
	(9, 6, '2026-01', 4, 93.00, '2026-01-03 18:22:39', '2026-01-03 18:22:39', 'I\'m Excellent'),
	(10, 6, '2026-01', 5, 66.00, '2026-01-03 18:22:39', '2026-01-03 18:22:39', 'I\'m Good'),
	(11, 7, '2026-01', 1, 82.00, '2026-01-03 18:22:40', '2026-01-03 18:22:40', 'I\'m Excellent'),
	(12, 7, '2026-01', 2, 69.00, '2026-01-03 18:22:40', '2026-01-03 18:22:40', 'I\'m Good'),
	(13, 7, '2026-01', 3, 64.00, '2026-01-03 18:22:41', '2026-01-03 18:22:41', 'I\'m Good'),
	(14, 7, '2026-01', 4, 65.00, '2026-01-03 18:22:41', '2026-01-03 18:22:41', 'I\'m Good'),
	(15, 7, '2026-01', 5, 60.00, '2026-01-03 18:22:42', '2026-01-03 18:22:42', 'I\'m Good'),
	(16, 8, '2026-01', 1, 92.00, '2026-01-03 18:22:43', '2026-01-03 18:22:43', 'I\'m Excellent'),
	(17, 8, '2026-01', 2, 63.00, '2026-01-03 18:22:43', '2026-01-03 18:22:43', 'I\'m Good'),
	(18, 8, '2026-01', 3, 81.00, '2026-01-03 18:22:43', '2026-01-03 18:22:43', 'I\'m Excellent'),
	(19, 8, '2026-01', 4, 84.00, '2026-01-03 18:22:44', '2026-01-03 18:22:44', 'I\'m Excellent'),
	(20, 8, '2026-01', 5, 84.00, '2026-01-03 18:22:44', '2026-01-03 18:22:44', 'I\'m Excellent'),
	(21, 9, '2026-01', 1, 70.00, '2026-01-03 18:22:45', '2026-01-03 18:22:45', 'I\'m Good'),
	(22, 9, '2026-01', 2, 74.00, '2026-01-03 18:22:45', '2026-01-03 18:22:45', 'I\'m Good'),
	(23, 9, '2026-01', 3, 41.00, '2026-01-03 18:22:46', '2026-01-03 18:22:46', 'I\'m Average'),
	(24, 9, '2026-01', 4, 46.00, '2026-01-03 18:22:46', '2026-01-03 18:22:46', 'I\'m Average'),
	(25, 9, '2026-01', 5, 48.00, '2026-01-03 18:22:47', '2026-01-03 18:22:47', 'I\'m Average');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.monthly_progress_percentage
CREATE TABLE IF NOT EXISTS `monthly_progress_percentage` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `month_year` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `percentage` decimal(5,2) NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_month` (`user_id`,`month_year`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `monthly_progress_percentage_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.monthly_progress_percentage: ~5 rows (approximately)
INSERT INTO `monthly_progress_percentage` (`id`, `user_id`, `month_year`, `percentage`, `comment`, `created_at`, `updated_at`) VALUES
	(1, 2, '2026-01', 80.00, 'I\'m Excellent', '2026-01-03 18:22:37', '2026-01-03 18:22:37'),
	(2, 6, '2026-01', 81.00, 'I\'m Excellent', '2026-01-03 18:22:39', '2026-01-03 18:22:39'),
	(3, 7, '2026-01', 50.00, 'I\'m Average', '2026-01-03 18:22:42', '2026-01-03 18:22:42'),
	(4, 8, '2026-01', 80.00, 'I\'m Excellent', '2026-01-03 18:22:45', '2026-01-03 18:22:45'),
	(5, 9, '2026-01', 64.00, 'I\'m Good', '2026-01-03 18:22:47', '2026-01-03 18:22:47');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.need_changes
CREATE TABLE IF NOT EXISTS `need_changes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_id` int NOT NULL,
  `user_id` int NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `is_resolved` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `need_changes_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `need_changes_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.need_changes: ~4 rows (approximately)
INSERT INTO `need_changes` (`id`, `task_id`, `user_id`, `message`, `created_at`, `resolved_at`, `is_resolved`) VALUES
	(1, 11, 1, 'Need Changes, fix this', '2026-01-13 14:10:21', NULL, 0),
	(2, 12, 1, 'Need a change for this', '2026-01-14 12:32:54', NULL, 0),
	(3, 12, 1, 'Need new changes', '2026-03-16 07:24:05', NULL, 0),
	(4, 12, 1, '...............................................', '2026-03-16 07:24:10', NULL, 0);

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.overall_monthly_progress
CREATE TABLE IF NOT EXISTS `overall_monthly_progress` (
  `id` int NOT NULL AUTO_INCREMENT,
  `month_year` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `average_percentage` decimal(5,2) NOT NULL,
  `employee_count` int NOT NULL,
  `total_percentage_sum` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_month_year` (`month_year`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.overall_monthly_progress: ~1 rows (approximately)
INSERT INTO `overall_monthly_progress` (`id`, `month_year`, `average_percentage`, `employee_count`, `total_percentage_sum`, `created_at`, `updated_at`) VALUES
	(1, '2026-01', 71.00, 5, 355.00, '2026-01-03 18:22:48', '2026-01-03 18:22:48');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.roles: ~3 rows (approximately)
INSERT INTO `roles` (`id`, `role_name`, `created_at`) VALUES
	(1, 'System Administrator', '2025-12-19 08:08:34'),
	(2, 'Supervisor', '2025-12-19 08:08:34'),
	(3, 'Employee', '2025-12-19 08:08:34');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.support_messages
CREATE TABLE IF NOT EXISTS `support_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_user_id` int NOT NULL,
  `to_user_id` int NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `from_user_id` (`from_user_id`),
  KEY `to_user_id` (`to_user_id`),
  CONSTRAINT `support_messages_ibfk_1` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `support_messages_ibfk_2` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.support_messages: ~8 rows (approximately)
INSERT INTO `support_messages` (`id`, `from_user_id`, `to_user_id`, `message`, `is_read`, `created_at`) VALUES
	(27, 2, 4, 'Hi', 1, '2025-12-24 15:10:17'),
	(28, 2, 4, 'Hi', 1, '2025-12-24 15:10:17'),
	(29, 2, 4, 'Hi', 1, '2025-12-24 15:10:19'),
	(30, 2, 4, 'Hi', 1, '2025-12-24 15:10:19'),
	(31, 1, 4, 'Hi', 1, '2026-01-06 15:33:50'),
	(32, 1, 4, 'Hi', 1, '2026-01-06 15:33:50'),
	(33, 1, 4, 'Good morning', 1, '2026-01-08 18:49:53'),
	(34, 4, 1, 'Yes', 1, '2026-01-08 18:51:30');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.system_settings
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.system_settings: ~13 rows (approximately)
INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
	(1, 'site_name', 'Employee Progress System', '2025-12-18 07:38:21'),
	(2, 'maintenance_mode', '0', '2025-12-22 20:15:06'),
	(3, 'email_notifications', '1', '2025-12-18 07:38:21'),
	(4, 'max_file_size', '10', '2025-12-18 07:38:21'),
	(5, 'session_timeout', '30', '2025-12-18 07:38:21'),
	(6, 'smtp_host', 'smtp.gmail.com', '2025-12-18 08:35:50'),
	(7, 'smtp_port', '587', '2025-12-18 08:35:50'),
	(8, 'smtp_secure', 'tls', '2025-12-18 08:35:50'),
	(9, 'smtp_username', 'dexelsoftwaresolutions@gmail.com', '2025-12-18 08:35:50'),
	(10, 'smtp_password', 'uiyf pobu nogl pgts', '2025-12-18 08:35:50'),
	(11, 'smtp_from_email', 'dexelsoftwaresolutions@gmail.com', '2025-12-18 08:35:50'),
	(12, 'smtp_from_name', 'Employee Progress System', '2025-12-18 08:35:50'),
	(15, 'maintenance_message', 'System is under maintenance. Please try again later.', '2025-12-20 09:36:32');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.tasks
CREATE TABLE IF NOT EXISTS `tasks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text,
  `assigned_to_user_id` int NOT NULL,
  `assigned_by_user_id` int NOT NULL,
  `status` enum('pending','in_progress','completed','pending_approval','approved','rejected','cancelled') DEFAULT 'pending',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `deadline` date DEFAULT NULL,
  `kpi_category_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `location` varchar(100) DEFAULT NULL,
  `venue` varchar(255) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `task_date` date DEFAULT NULL,
  `objectives` text,
  `expected_outcomes` text,
  PRIMARY KEY (`id`),
  KEY `assigned_to_user_id` (`assigned_to_user_id`),
  KEY `assigned_by_user_id` (`assigned_by_user_id`),
  KEY `kpi_category_id` (`kpi_category_id`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_by_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `tasks_ibfk_3` FOREIGN KEY (`kpi_category_id`) REFERENCES `kpi_categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.tasks: ~35 rows (approximately)
INSERT INTO `tasks` (`id`, `title`, `description`, `assigned_to_user_id`, `assigned_by_user_id`, `status`, `priority`, `deadline`, `kpi_category_id`, `created_at`, `updated_at`, `location`, `venue`, `start_time`, `end_time`, `task_date`, `objectives`, `expected_outcomes`) VALUES
	(6, 'Test Task A1', 'Test task description\n\nLocation: Colombo\nVenue: Office\nStart Time: 09:00\nEnd Time: 10:00', 1, 2, 'approved', 'medium', '2025-12-30', 3, '2025-12-22 09:22:53', '2025-12-30 19:51:30', 'Colombo', 'Havelock City', '00:00:00', '01:00:00', '2026-01-01', NULL, NULL),
	(7, 'Frugality Task 1', 'Frugality task description 1\n\nLocation: Colombo\nVenue: Office 1\nStart Time: 09:00\nEnd Time: 10:00', 1, 2, 'approved', 'medium', '2025-12-30', 1, '2025-12-22 09:24:41', '2025-12-22 14:52:48', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(8, 'Frugality Task 2', 'Frugality task description 2\n\nLocation: Colombo\nVenue: Office 2\nStart Time: 09:00\nEnd Time: 10:00', 1, 2, 'approved', 'medium', '2025-12-30', 3, '2025-12-22 09:24:41', '2025-12-31 07:37:02', 'Gampaha', 'School', '00:00:00', '01:00:00', '2026-01-02', NULL, NULL),
	(9, 'Committee Meeting', 'Frugality task description 3\n\nLocation: Colombo\nVenue: Office 3\nStart Time: 09:00\nEnd Time: 10:00', 1, 2, 'approved', 'medium', '2025-12-30', 1, '2025-12-22 09:24:41', '2026-01-10 18:40:55', 'Kilinochchi', 'AG Offfice', '00:00:00', '01:00:00', '2025-12-12', NULL, NULL),
	(10, 'Frugality Task 4', 'Frugality task description 4\n\nLocation: Colombo\nVenue: Office 4\nStart Time: 09:00\nEnd Time: 10:00', 1, 2, 'approved', 'medium', '2025-12-30', 1, '2025-12-22 09:24:42', '2026-01-12 07:15:51', 'Kalutara', 'School', '03:00:00', '02:00:00', '2026-01-03', NULL, NULL),
	(11, 'Frugality Task 5', 'Frugality task description 5\n\nLocation: Colombo\nVenue: Office 5\nStart Time: 09:00\nEnd Time: 10:00', 1, 2, 'approved', 'medium', '2025-12-30', 1, '2025-12-22 09:24:42', '2026-01-14 17:44:01', 'Nuwara Eliya', 'Town', '00:00:00', '01:00:00', '2026-01-16', NULL, NULL),
	(12, 'Productivity Task 1', 'Productivity task description 1\n\nLocation: Gampaha\nVenue: Workplace 1\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:42', '2025-12-22 09:24:42', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(13, 'Productivity Task 2', 'Productivity task description 2\n\nLocation: Gampaha\nVenue: Workplace 2\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:42', '2025-12-22 09:24:42', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(14, 'Productivity Task 3', 'Productivity task description 3\n\nLocation: Gampaha\nVenue: Workplace 3\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:42', '2025-12-22 09:24:42', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(15, 'Productivity Task 4', 'Productivity task description 4\n\nLocation: Gampaha\nVenue: Workplace 4\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:43', '2025-12-22 09:24:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(16, 'Productivity Task 5', 'Productivity task description 5\n\nLocation: Gampaha\nVenue: Workplace 5\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:43', '2025-12-22 09:24:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(17, 'Productivity Task 6', 'Productivity task description 6\n\nLocation: Gampaha\nVenue: Workplace 6\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:43', '2025-12-22 09:24:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(18, 'Productivity Task 7', 'Productivity task description 7\n\nLocation: Gampaha\nVenue: Workplace 7\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:43', '2025-12-22 09:24:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(19, 'Productivity Task 8', 'Productivity task description 8\n\nLocation: Gampaha\nVenue: Workplace 8\nStart Time: 10:00\nEnd Time: 11:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 2, '2025-12-22 09:24:43', '2025-12-22 09:24:43', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(20, 'Creativity Task 1', 'Creativity task description 1\n\nLocation: Kalutara\nVenue: Innovation Lab 1\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:44', '2025-12-22 09:24:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(21, 'Creativity Task 2', 'Creativity task description 2\n\nLocation: Kalutara\nVenue: Innovation Lab 2\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:44', '2025-12-22 09:24:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(22, 'Creativity Task 3', 'Creativity task description 3\n\nLocation: Kalutara\nVenue: Innovation Lab 3\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:44', '2025-12-22 09:24:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(23, 'Creativity Task 4', 'Creativity task description 4\n\nLocation: Kalutara\nVenue: Innovation Lab 4\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:44', '2025-12-22 09:24:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(24, 'Creativity Task 5', 'Creativity task description 5\n\nLocation: Kalutara\nVenue: Innovation Lab 5\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:44', '2025-12-22 09:24:44', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(25, 'Creativity Task 6', 'Creativity task description 6\n\nLocation: Kalutara\nVenue: Innovation Lab 6\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:45', '2025-12-22 09:24:45', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(26, 'Creativity Task 7', 'Creativity task description 7\n\nLocation: Kalutara\nVenue: Innovation Lab 7\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:45', '2025-12-22 09:24:45', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(27, 'Creativity Task 8', 'Creativity task description 8\n\nLocation: Kalutara\nVenue: Innovation Lab 8\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:45', '2025-12-22 09:24:45', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(28, 'Creativity Task 9', 'Creativity task description 9\n\nLocation: Kalutara\nVenue: Innovation Lab 9\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:45', '2025-12-22 09:24:45', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(29, 'Creativity Task 10', 'Creativity task description 10\n\nLocation: Kalutara\nVenue: Innovation Lab 10\nStart Time: 11:00\nEnd Time: 12:00', 1, 2, 'pending_approval', 'high', '2025-12-30', 3, '2025-12-22 09:24:45', '2025-12-22 09:24:45', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(30, 'Responsibility Task', 'Responsibility task description\n\nLocation: Kandy\nVenue: Headquarters\nStart Time: 12:00\nEnd Time: 13:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 4, '2025-12-22 09:24:46', '2025-12-22 09:24:46', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(31, 'Team Work Task 1', 'Team work task description 1\n\nLocation: Matale\nVenue: Team Room 1\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:46', '2025-12-22 09:24:46', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(32, 'Team Work Task 2', 'Team work task description 2\n\nLocation: Matale\nVenue: Team Room 2\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:46', '2025-12-22 09:24:46', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(33, 'Team Work Task 3', 'Team work task description 3\n\nLocation: Matale\nVenue: Team Room 3\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:46', '2025-12-22 09:24:46', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(34, 'Team Work Task 4', 'Team work task description 4\n\nLocation: Matale\nVenue: Team Room 4\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:46', '2025-12-22 09:24:46', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(35, 'Team Work Task 5', 'Team work task description 5\n\nLocation: Matale\nVenue: Team Room 5\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:47', '2025-12-22 09:24:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(36, 'Team Work Task 6', 'Team work task description 6\n\nLocation: Matale\nVenue: Team Room 6\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:47', '2025-12-22 09:24:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(37, 'Team Work Task 7', 'Team work task description 7\n\nLocation: Matale\nVenue: Team Room 7\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:47', '2025-12-22 09:24:47', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(38, 'Team Work Task 8', 'Team work task description 8\n\nLocation: Matale\nVenue: Team Room 8\nStart Time: 13:00\nEnd Time: 14:00', 1, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:48', '2025-12-22 09:24:48', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(39, 'Team Work Task 9', 'Team work task description 9\n\nLocation: Matale\nVenue: Team Room 9\nStart Time: 13:00\nEnd Time: 14:00', 6, 6, 'approved', 'medium', '2025-12-30', 5, '2025-12-22 09:24:48', '2026-01-14 09:00:34', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
	(40, 'Team Work Task 10', 'Team work task description 10\n\nLocation: Matale\nVenue: Team Room 10\nStart Time: 13:00\nEnd Time: 14:00', 9, 2, 'pending_approval', 'medium', '2025-12-30', 5, '2025-12-22 09:24:48', '2025-12-27 13:01:27', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.task_evidence
CREATE TABLE IF NOT EXISTS `task_evidence` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_id` int NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` int NOT NULL,
  `uploaded_by` int NOT NULL,
  `uploaded_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_task_id` (`task_id`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  CONSTRAINT `task_evidence_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_evidence_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.task_evidence: ~7 rows (approximately)
INSERT INTO `task_evidence` (`id`, `task_id`, `file_name`, `file_path`, `file_size`, `uploaded_by`, `uploaded_at`) VALUES
	(5, 7, 'bhdbeqhbdqkbd.PNG', 'storage/evidence/123.jpeg', 225819, 2, '2026-01-13 10:51:38'),
	(6, 6, '8e231e0aa5c7acb23e299ae2f4889fbe.jpg', 'storage/evidence/696653abd604e_6_2.jpg', 48372, 2, '2026-01-13 14:16:13'),
	(8, 8, '3d-gold-number-20-isolated-white-background_776894-96712.jpg', 'storage/evidence/69666f4cd0b75_8_2.jpg', 33922, 2, '2026-01-13 16:14:06'),
	(9, 8, '2017-AL-ET-Past-Paper-Sinhala-Medium.pdf', 'storage/evidence/69666f4cd0eae_8_2.pdf', 1048988, 2, '2026-01-13 16:14:06'),
	(10, 8, '2018 AL Engineering Technology Past Paper - English Medium.pdf', 'storage/evidence/69666f4cd139a_8_2.pdf', 1429996, 2, '2026-01-13 16:14:06'),
	(11, 7, 'test_evidence_1768753806.txt', 'storage/evidence/test_evidence_1768753806.txt', 113, 2, '2026-01-18 16:30:12'),
	(12, 9, 'ChatGPT Image Dec 31, 2025, 11_44_50 PM.png', 'storage/evidence/69b7b1cd4c186_9_2.png', 1262563, 2, '2026-03-16 07:31:27'),
	(13, 10, 'Cable.jpg', 'storage/evidence/69edbc28a5878_10_2.jpg', 56239, 2, '2026-04-22 07:19:38'),
	(14, 10, 'd.png', 'storage/evidence/69edbc28a65e9_10_2.png', 1963696, 2, '2026-04-22 07:19:39'),
	(15, 10, '8e231e0aa5c7acb23e299ae2f4889fbe.jpg', 'storage/evidence/69edbc28a6d30_10_2.jpg', 48372, 2, '2026-04-22 07:19:39');

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.task_reviews
CREATE TABLE IF NOT EXISTS `task_reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `task_id` int NOT NULL,
  `reviewer_user_id` int NOT NULL,
  `rating` int DEFAULT NULL,
  `comments` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `reviewer_user_id` (`reviewer_user_id`),
  CONSTRAINT `task_reviews_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_reviews_ibfk_2` FOREIGN KEY (`reviewer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.task_reviews: ~11 rows (approximately)
INSERT INTO `task_reviews` (`id`, `task_id`, `reviewer_user_id`, `rating`, `comments`, `created_at`, `reviewed_at`) VALUES
	(1, 9, 1, NULL, 'need change', '2025-12-24 18:05:10', NULL),
	(2, 9, 2, NULL, 're do this.', '2025-12-24 18:09:45', NULL),
	(3, 39, 1, NULL, 'Demo need changes', '2025-12-29 19:18:03', NULL),
	(4, 10, 1, 3, 'very goog', '2025-12-29 19:22:49', '2026-04-22 07:31:15'),
	(6, 39, 1, NULL, 'Need change for this', '2025-12-30 18:19:46', NULL),
	(7, 12, 1, NULL, 'Need changes for this', '2025-12-30 18:21:27', NULL),
	(8, 12, 1, NULL, 'Demo change', '2025-12-30 18:27:35', NULL),
	(9, 9, 1, NULL, '56u6ytrytyryjghgfhbg', '2025-12-30 18:44:33', NULL),
	(10, 12, 1, NULL, 'abc', '2025-12-30 18:47:45', NULL),
	(11, 22, 1, NULL, '22 need attention', '2026-01-03 19:24:36', NULL),
	(12, 8, 1, 9, 'Very Good', '2026-01-20 12:52:30', NULL);

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `status_id` int NOT NULL DEFAULT '1',
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `nic` varchar(50) DEFAULT NULL,
  `ministry` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `whatsapp_number` varchar(20) DEFAULT NULL,
  `other_number` varchar(20) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `last_login_time` timestamp NULL DEFAULT NULL,
  `verification_code` varchar(10) DEFAULT NULL,
  `verification_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `profile_photo` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  KEY `status_id` (`status_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `users_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `user_statuses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.users: ~11 rows (approximately)
INSERT INTO `users` (`id`, `role_id`, `status_id`, `username`, `email`, `password_hash`, `first_name`, `last_name`, `nic`, `ministry`, `department`, `whatsapp_number`, `other_number`, `profile_picture`, `last_login_time`, `verification_code`, `verification_expires_at`, `created_at`, `updated_at`, `profile_photo`) VALUES
	(1, 2, 1, 'dem', 'dem@gmail.cm', '$2y$10$fRm2GNvsU7Sj1MA9Pmw8NOFymW9Oup/Lw3H.gCOlH/DIYhjDjX18K', 'Demiyan', 'Dissanayake', '', '', '', '', '', '5d7602059fffd6ff8a7a0ea7794323a51a6bf29d7f898ba07bb382e8f27407c9.enc', '2026-04-22 10:32:16', NULL, NULL, '2025-12-19 05:08:54', '2026-04-22 10:32:16', NULL),
	(2, 3, 1, 'sani', 'san@gmail.com', '$2y$10$5D4fqIXYEUEc2EmF/UiJ7ulcmjBPlQTB3KG3y7cnld/rhnqA8IVQW', 'Sanija', 'Weerasuriya', NULL, NULL, NULL, NULL, NULL, 'storage/profile_photos/2_1766599701.png', '2026-04-22 12:55:50', NULL, NULL, '2025-12-19 05:08:54', '2026-04-22 12:55:50', NULL),
	(4, 1, 1, 'hesh', 'hesh@gmail.com', '$2y$10$EpabYKSa16WeIiBcqK5GzeGnnbsa21sEV4TdU/xiX4Hlxwq/sD9xC', 'Heshani', 'Rashmika', NULL, NULL, NULL, NULL, NULL, NULL, '2026-03-27 11:24:48', NULL, NULL, '2025-12-20 09:21:20', '2026-03-27 11:24:48', NULL),
	(6, 3, 1, 'rox', 'demiyandissanayake@gmail.com', '$2y$10$nHxTOsbU1Pay7UoSvtKdBOUq4CMnQdh46QwT7foIy3/0Cr59WUOsO', 'rocky', 'Dissanayake', '200715703155', 'Null', 'IT', '+94776358760', '+94729504289', NULL, NULL, NULL, NULL, '2025-12-20 12:32:27', '2025-12-24 10:00:08', NULL),
	(7, 3, 1, 'testuser@example.com', 'testuser@example.com', '$2y$10$OqbuXJ6S/QnGYpDqXDrobuFa22LyIJlLHrzJrZyQi.Tt16g2n12B2', 'testuser', 'User', 'AUTO17662354890007', 'Unknown', 'Unknown', '', NULL, NULL, NULL, NULL, NULL, '2025-12-20 12:58:09', '2026-01-03 18:34:50', NULL),
	(8, 3, 3, 'Sanija Weerasuriya', 'Sanija Weerasuriya@autogen.local', '$2y$10$1wVtGoE.jhQJbz1.KVAFnuRsMyTxi3YelFKKwU4lDgn8tLY2gAOuu', 'Sanija Weerasuriya', 'User', 'AUTO17662483909169', 'Unknown', 'Unknown', '', NULL, NULL, NULL, NULL, NULL, '2025-12-20 16:33:11', '2025-12-20 16:33:11', NULL),
	(9, 3, 3, 'Demiyan', 'Demiyan@autogen.local', '$2y$10$4w9/y0fv4/AEcLarW/Y8bOGpoGZSZM2klU59Vgde4iRl2em.59nJm', 'Demiyan', 'User', 'AUTO17662528047112', 'Unknown', 'Unknown', '', NULL, NULL, NULL, NULL, NULL, '2025-12-20 17:46:45', '2025-12-20 17:46:45', NULL),
	(10, 3, 1, 'Michael Supervisor', 'Michael Supervisor@autogen.local', '$2y$10$IOHZmWCR0jI/..C3ZKOxH.wrdooMG6gg8WaaEta/oET2Ppkx0d/Au', 'Michael Supervisor', 'User', 'AUTO17662553276608', 'Unknown', 'Unknown', '', NULL, NULL, NULL, NULL, NULL, '2025-12-20 18:28:49', '2026-01-03 18:35:17', NULL),
	(11, 3, 1, 'tim', 'demo@gmail.com', '$2y$10$3xn0K9nn9usByOZOu.N5t.SuKtT87hqtHWvJxog.P7H7BpU8KWKeG', 'demo', 'd', '2007898989899', 'Health', 'HR', '0776767676', '0223232347', NULL, NULL, NULL, NULL, '2025-12-22 19:12:19', '2025-12-22 19:12:19', NULL),
	(12, 3, 1, 'it', 'it@gmail.com', '$2y$10$aYvUiHnT2K7OiDHxrRY06.6yV.lKD7DnB/TiCZ3tlDDmjdmssTVLa', 'example', 'user one', '200428634598', 'it', 'it', '0772546358', '0724512369', NULL, NULL, NULL, NULL, '2025-12-30 19:00:44', '2025-12-30 19:00:44', NULL),
	(13, 3, 1, 'vidu', 'vidu@gmail.com', '$2y$10$JLbzNy.OkomrGLrea1/Z.u.e3zZjMoOBKUJ6rzSmF97y.YVpFGoqy', 'vidu', 'example', '200428634598', 'it', 'it', '0772546358', '0724512369', NULL, '2025-12-30 20:11:07', NULL, NULL, '2025-12-30 19:03:10', '2025-12-30 20:11:07', NULL);

-- Dumping structure for table blpjjhf3wl0fjhmjvhnm.user_statuses
CREATE TABLE IF NOT EXISTS `user_statuses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `status_name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `status_name` (`status_name`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8;

-- Dumping data for table blpjjhf3wl0fjhmjvhnm.user_statuses: ~3 rows (approximately)
INSERT INTO `user_statuses` (`id`, `status_name`, `created_at`) VALUES
	(1, 'Active', '2025-12-18 07:38:21'),
	(2, 'Inactive', '2025-12-18 07:38:21'),
	(3, 'Pending Approval', '2025-12-18 07:38:21');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
