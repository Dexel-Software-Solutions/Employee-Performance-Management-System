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

-- Dumping database structure
CREATE DATABASE IF NOT EXISTS b1ogglynnmjmu67ahln5
  /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */
  /*!80016 DEFAULT ENCRYPTION='N' */;

USE b1ogglynnmjmu67ahln5;

-- --------------------------------------------------------
-- Table: competency_evaluations
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS competency_evaluations (
  id int NOT NULL AUTO_INCREMENT,
  user_id int NOT NULL,
  evaluation_month varchar(7) COLLATE utf8mb4_unicode_ci NOT NULL,
  frugality int NOT NULL,
  productivity int NOT NULL,
  creativity int NOT NULL,
  responsibility int NOT NULL,
  teamwork int NOT NULL,
  evaluated_by int NOT NULL,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY unique_user_month (user_id,evaluation_month),
  KEY evaluated_by (evaluated_by),
  CONSTRAINT competency_evaluations_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (id),
  CONSTRAINT competency_evaluations_ibfk_2 FOREIGN KEY (evaluated_by) REFERENCES users (id),
  CONSTRAINT competency_evaluations_chk_1 CHECK (frugality BETWEEN 1 AND 5),
  CONSTRAINT competency_evaluations_chk_2 CHECK (productivity BETWEEN 1 AND 5),
  CONSTRAINT competency_evaluations_chk_3 CHECK (creativity BETWEEN 1 AND 5),
  CONSTRAINT competency_evaluations_chk_4 CHECK (responsibility BETWEEN 1 AND 5),
  CONSTRAINT competency_evaluations_chk_5 CHECK (teamwork BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: kpi_categories
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS kpi_categories (
  id int NOT NULL AUTO_INCREMENT,
  category_key varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  category_name varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  description text COLLATE utf8mb4_unicode_ci,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY category_key (category_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO kpi_categories VALUES
(1,'productivity','Productivity','Work efficiency and output quality',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(2,'attendance','Attendance','Punctuality and attendance records',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(3,'teamwork','Teamwork','Collaboration and team contribution',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(4,'communication','Communication','Effective communication skills',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP),
(5,'problem_solving','Problem Solving','Ability to solve workplace challenges',CURRENT_TIMESTAMP,CURRENT_TIMESTAMP);

-- --------------------------------------------------------
-- Table: roles
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS roles (
  id int NOT NULL AUTO_INCREMENT,
  role_name varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY role_name (role_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles VALUES
(1,'System Administrator',CURRENT_TIMESTAMP),
(2,'Supervisor',CURRENT_TIMESTAMP),
(3,'Employee',CURRENT_TIMESTAMP);

-- --------------------------------------------------------
-- Table: user_statuses
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS user_statuses (
  id int NOT NULL AUTO_INCREMENT,
  status_name varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY status_name (status_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO user_statuses VALUES
(1,'Active',CURRENT_TIMESTAMP),
(2,'Inactive',CURRENT_TIMESTAMP),
(3,'Pending Approval',CURRENT_TIMESTAMP);

-- --------------------------------------------------------
-- Table: users
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id int NOT NULL AUTO_INCREMENT,
  role_id int NOT NULL,
  status_id int NOT NULL DEFAULT 1,
  username varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  email varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  password_hash varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  first_name varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  last_name varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY username (username),
  UNIQUE KEY email (email),
  CONSTRAINT users_ibfk_1 FOREIGN KEY (role_id) REFERENCES roles (id),
  CONSTRAINT users_ibfk_2 FOREIGN KEY (status_id) REFERENCES user_statuses (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: tasks
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS tasks (
  id int NOT NULL AUTO_INCREMENT,
  title varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  description text COLLATE utf8mb4_unicode_ci,
  assigned_to_user_id int NOT NULL,
  assigned_by_user_id int NOT NULL,
  status enum('pending','in_progress','completed','pending_approval') DEFAULT 'pending',
  priority enum('low','medium','high') DEFAULT 'medium',
  deadline date DEFAULT NULL,
  created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  kpi_category_id int DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_tasks_kpi_category FOREIGN KEY (kpi_category_id) REFERENCES kpi_categories (id),
  CONSTRAINT tasks_ibfk_1 FOREIGN KEY (assigned_to_user_id) REFERENCES users (id),
  CONSTRAINT tasks_ibfk_2 FOREIGN KEY (assigned_by_user_id) REFERENCES users (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table: support_messages
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS support_messages (
  id int NOT NULL AUTO_INCREMENT,
  from_user_id int NOT NULL,
  to_user_id int NOT NULL,
  message text NOT NULL,
  is_read tinyint(1) DEFAULT 0,
  created_at datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_support_from FOREIGN KEY (from_user_id) REFERENCES users (id) ON DELETE CASCADE,
  CONSTRAINT fk_support_to FOREIGN KEY (to_user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Restore settings
-- --------------------------------------------------------
/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;