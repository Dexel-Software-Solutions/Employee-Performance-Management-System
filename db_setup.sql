-- Database setup script for Employee Progress System

-- Create the database
CREATE DATABASE IF NOT EXISTS employee_progress_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE employee_progress_system;

-- Create roles table
CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create user_statuses table
CREATE TABLE IF NOT EXISTS user_statuses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    status_id INT NOT NULL DEFAULT 1,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    nic VARCHAR(50),
    ministry VARCHAR(100),
    department VARCHAR(100),
    whatsapp_number VARCHAR(20),
    other_number VARCHAR(20),
    profile_picture VARCHAR(255),
    last_login_time TIMESTAMP NULL,
    verification_code VARCHAR(10) NULL,
    verification_expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id),
    FOREIGN KEY (status_id) REFERENCES user_statuses(id)
);

-- Create system_settings table
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create tasks table
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    assigned_to_user_id INT NOT NULL,
    assigned_by_user_id INT NOT NULL,
    status ENUM('pending', 'in_progress', 'completed', 'pending_approval') DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    deadline DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to_user_id) REFERENCES users(id),
    FOREIGN KEY (assigned_by_user_id) REFERENCES users(id)
);

-- Create competency_evaluations table
CREATE TABLE IF NOT EXISTS competency_evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    evaluation_month VARCHAR(7) NOT NULL,
    frugality INT NOT NULL CHECK (frugality BETWEEN 1 AND 5),
    productivity INT NOT NULL CHECK (productivity BETWEEN 1 AND 5),
    creativity INT NOT NULL CHECK (creativity BETWEEN 1 AND 5),
    responsibility INT NOT NULL CHECK (responsibility BETWEEN 1 AND 5),
    teamwork INT NOT NULL CHECK (teamwork BETWEEN 1 AND 5),
    evaluated_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_month (user_id, evaluation_month),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (evaluated_by) REFERENCES users(id)
);

-- Create support_messages table
CREATE TABLE IF NOT EXISTS support_messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    from_user_id BIGINT UNSIGNED NOT NULL,
    to_user_id BIGINT UNSIGNED NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX (from_user_id),
    INDEX (to_user_id),
    CONSTRAINT fk_support_from FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_support_to FOREIGN KEY (to_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Insert default roles
INSERT IGNORE INTO roles (id, role_name) VALUES 
(1, 'System Administrator'),
(2, 'Supervisor'),
(3, 'Employee');

-- Insert default statuses
INSERT IGNORE INTO user_statuses (id, status_name) VALUES 
(1, 'Active'),
(2, 'Inactive'),
(3, 'Pending Approval');

-- Insert default admin user
INSERT IGNORE INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department) VALUES 
(1, 1, 'admin', 'admin@example.com', '$2y$10$rE0x8wVJdS9Q6QbPzXv5.eZDfD6R7.8Q9W0X1Y2Z3a4b5c6d7e8f9g0h', 'System', 'Administrator', 'ADMIN001', 'Administration', 'IT Department');

-- Insert default supervisor user
INSERT IGNORE INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department) VALUES 
(2, 1, 'supervisor', 'supervisor@example.com', '$2y$10$BfjB5n8Q9W0X1Y2Z3a4b5eNfD6R7.8Q9W0X1Y2Z3a4b5c6d7e8f9g0h', 'John', 'Supervisor', 'SUP001', 'Operations', 'Management');

-- Insert default employee user
INSERT IGNORE INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department) VALUES 
(3, 1, 'employee', 'employee@example.com', '$2y$10$CfjC5n8Q9W0X1Y2Z3a4b5eNfD6R7.8Q9W0X1Y2Z3a4b5c6d7e8f9g0h', 'Jane', 'Employee', 'EMP001', 'Operations', 'Sales');

-- Insert default system settings
INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES 
('site_name', 'Employee Progress System'),
('maintenance_mode', '0'),
('email_notifications', '1'),
('max_file_size', '10'),
('session_timeout', '30');