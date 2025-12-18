-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.43 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.11.0.7065
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for employee_progress_system
CREATE DATABASE IF NOT EXISTS `employee_progress_system` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `employee_progress_system`;

-- Dumping structure for table employee_progress_system.competency_evaluations
CREATE TABLE IF NOT EXISTS `competency_evaluations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `evaluation_month` varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  `frugality` int NOT NULL,
  `productivity` int NOT NULL,
  `creativity` int NOT NULL,
  `responsibility` int NOT NULL,
  `teamwork` int NOT NULL,
  `evaluated_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_month` (`user_id`,`evaluation_month`),
  KEY `evaluated_by` (`evaluated_by`),
  CONSTRAINT `competency_evaluations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `competency_evaluations_ibfk_2` FOREIGN KEY (`evaluated_by`) REFERENCES `users` (`id`),
  CONSTRAINT `competency_evaluations_chk_1` CHECK ((`frugality` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_2` CHECK ((`productivity` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_3` CHECK ((`creativity` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_4` CHECK ((`responsibility` between 1 and 5)),
  CONSTRAINT `competency_evaluations_chk_5` CHECK ((`teamwork` between 1 and 5))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table employee_progress_system.competency_evaluations: ~0 rows (approximately)

-- Dumping structure for table employee_progress_system.kpi_categories
CREATE TABLE IF NOT EXISTS `kpi_categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category_key` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_key` (`category_key`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table employee_progress_system.kpi_categories: ~5 rows (approximately)
INSERT INTO `kpi_categories` (`id`, `category_key`, `category_name`, `description`, `created_at`, `updated_at`) VALUES
	(1, 'productivity', 'Productivity', 'Work efficiency and output quality', '2025-12-18 11:03:45', '2025-12-18 11:03:45'),
	(2, 'attendance', 'Attendance', 'Punctuality and attendance records', '2025-12-18 11:03:45', '2025-12-18 11:03:45'),
	(3, 'teamwork', 'Teamwork', 'Collaboration and team contribution', '2025-12-18 11:03:45', '2025-12-18 11:03:45'),
	(4, 'communication', 'Communication', 'Effective communication skills', '2025-12-18 11:03:45', '2025-12-18 11:03:45'),
	(5, 'problem_solving', 'Problem Solving', 'Ability to solve workplace challenges', '2025-12-18 11:03:45', '2025-12-18 11:03:45');

-- Dumping structure for table employee_progress_system.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_name` (`role_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table employee_progress_system.roles: ~3 rows (approximately)
INSERT INTO `roles` (`id`, `role_name`, `created_at`) VALUES
	(1, 'System Administrator', '2025-12-18 07:38:21'),
	(2, 'Supervisor', '2025-12-18 07:38:21'),
	(3, 'Employee', '2025-12-18 07:38:21');

-- Dumping structure for table employee_progress_system.support_messages
CREATE TABLE IF NOT EXISTS `support_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_user_id` int NOT NULL,
  `to_user_id` int NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `from_user_id` (`from_user_id`),
  KEY `to_user_id` (`to_user_id`),
  CONSTRAINT `fk_support_from` FOREIGN KEY (`from_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_support_to` FOREIGN KEY (`to_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table employee_progress_system.support_messages: ~0 rows (approximately)

-- Dumping structure for table employee_progress_system.system_settings
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table employee_progress_system.system_settings: ~12 rows (approximately)
INSERT INTO `system_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
	(1, 'site_name', 'Employee Progress System', '2025-12-18 07:38:21'),
	(2, 'maintenance_mode', '0', '2025-12-18 07:38:21'),
	(3, 'email_notifications', '1', '2025-12-18 07:38:21'),
	(4, 'max_file_size', '10', '2025-12-18 07:38:21'),
	(5, 'session_timeout', '30', '2025-12-18 07:38:21'),
	(11, 'smtp_host', 'smtp.gmail.com', '2025-12-18 08:35:50'),
	(12, 'smtp_port', '587', '2025-12-18 08:35:50'),
	(13, 'smtp_secure', 'tls', '2025-12-18 08:35:50'),
	(14, 'smtp_username', 'dexelsoftwaresolutions@gmail.com', '2025-12-18 08:35:50'),
	(15, 'smtp_password', 'uiyf pobu nogl pgts', '2025-12-18 08:35:50'),
	(16, 'smtp_from_email', 'dexelsoftwaresolutions@gmail.com', '2025-12-18 08:35:50'),
	(17, 'smtp_from_name', 'Employee Progress System', '2025-12-18 08:35:50');

-- Dumping structure for table employee_progress_system.tasks
CREATE TABLE IF NOT EXISTS `tasks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `assigned_to_user_id` int NOT NULL,
  `assigned_by_user_id` int NOT NULL,
  `status` enum('pending','in_progress','completed','pending_approval') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `priority` enum('low','medium','high') COLLATE utf8mb4_unicode_ci DEFAULT 'medium',
  `deadline` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `kpi_category_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assigned_to_user_id` (`assigned_to_user_id`),
  KEY `assigned_by_user_id` (`assigned_by_user_id`),
  KEY `fk_tasks_kpi_category` (`kpi_category_id`),
  CONSTRAINT `fk_tasks_kpi_category` FOREIGN KEY (`kpi_category_id`) REFERENCES `kpi_categories` (`id`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`assigned_to_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`assigned_by_user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table employee_progress_system.tasks: ~0 rows (approximately)

-- Dumping structure for table employee_progress_system.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `status_id` int NOT NULL DEFAULT '1',
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nic` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ministry` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_time` timestamp NULL DEFAULT NULL,
  `verification_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verification_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`),
  KEY `status_id` (`status_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `users_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `user_statuses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table employee_progress_system.users: ~6 rows (approximately)
INSERT INTO `users` (`id`, `role_id`, `status_id`, `username`, `email`, `password_hash`, `first_name`, `last_name`, `nic`, `ministry`, `department`, `whatsapp_number`, `other_number`, `profile_picture`, `last_login_time`, `verification_code`, `verification_expires_at`, `created_at`, `updated_at`) VALUES
	(1, 1, 1, 'admin', 'admin@example.com', '$2y$10$rE0x8wVJdS9Q6QbPzXv5.eZDfD6R7.8Q9W0X1Y2Z3a4b5c6d7e8f9g0h', 'System', 'Administrator', 'ADMIN001', 'Administration', 'IT Department', NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-18 07:38:21', '2025-12-18 07:38:21'),
	(2, 2, 1, 'supervisor', 'supervisor@example.com', '$2y$10$BfjB5n8Q9W0X1Y2Z3a4b5eNfD6R7.8Q9W0X1Y2Z3a4b5c6d7e8f9g0h', 'John', 'Supervisor', 'SUP001', 'Operations', 'Management', NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-18 07:38:21', '2025-12-18 07:38:21'),
	(3, 3, 1, 'employee', 'employee@example.com', '$2y$10$CfjC5n8Q9W0X1Y2Z3a4b5eNfD6R7.8Q9W0X1Y2Z3a4b5c6d7e8f9g0h', 'Jane', 'Employee', 'EMP001', 'Operations', 'Sales', NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-18 07:38:21', '2025-12-18 07:38:21'),
	(7, 2, 1, 'dem1@gmail.com', 'demiyandissanayake@gmail.com', '$2y$10$yCKQ3MgJsmGm0i9/8EJ/Kegq3g4ClgWe6zjD9DjMZ1V.kwsdp5iyy', 'Dem', 'User', 'DEM001', 'Operations', 'Management', NULL, NULL, NULL, '2025-12-18 10:21:46', NULL, NULL, '2025-12-18 07:45:45', '2025-12-18 10:21:46'),
	(8, 3, 1, 'san@gmail.com', 'san@gmail.com', '$2y$10$DMxIzDLc7Uhoc4lwuwLXWekDmz1Tsj/B2DFq8MvMY/SegphBtXV4q', 'San', 'User', 'SAN001', 'Operations', 'Sales', NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-18 07:45:45', '2025-12-18 07:54:37'),
	(12, 3, 1, 'sani', 'sanija2023@gmail.com', '$2y$10$sSgCQsuvL527Sw6PGZeP.eNtyZK1QpK8nKCUFzi/JSJmtk7GP44Ja', 'Sanija', 'Perera', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-18 11:45:14', '2025-12-18 11:45:14');

-- Dumping structure for table employee_progress_system.user_statuses
CREATE TABLE IF NOT EXISTS `user_statuses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `status_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `status_name` (`status_name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table employee_progress_system.user_statuses: ~3 rows (approximately)
INSERT INTO `user_statuses` (`id`, `status_name`, `created_at`) VALUES
	(1, 'Active', '2025-12-18 07:38:21'),
	(2, 'Inactive', '2025-12-18 07:38:21'),
	(3, 'Pending Approval', '2025-12-18 07:38:21');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
