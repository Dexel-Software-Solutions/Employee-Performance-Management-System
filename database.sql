-- Database schema provided by user (with a small correction at the end)
CREATE DATABASE IF NOT EXISTS employee_progress CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE employee_progress;

CREATE TABLE roles (
  id            TINYINT UNSIGNED PRIMARY KEY,
  role_key      VARCHAR(32) NOT NULL UNIQUE,
  role_name     VARCHAR(64) NOT NULL
) ENGINE=InnoDB;

INSERT INTO roles (id, role_key, role_name) VALUES
  (1, 'admin', 'System Administrator'),
  (2, 'supervisor', 'Supervisor'),
  (3, 'employee', 'Employee')
ON DUPLICATE KEY UPDATE role_name=VALUES(role_name);

CREATE TABLE user_statuses (
  id            TINYINT UNSIGNED PRIMARY KEY,
  status_key    VARCHAR(32) NOT NULL UNIQUE,
  status_name   VARCHAR(64) NOT NULL
) ENGINE=InnoDB;

INSERT INTO user_statuses (id, status_key, status_name) VALUES
  (1, 'active', 'Active'),
  (2, 'inactive', 'Inactive'),
  (3, 'pending', 'Pending')
ON DUPLICATE KEY UPDATE status_name=VALUES(status_name);

CREATE TABLE users (
  id                    BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  role_id               TINYINT UNSIGNED NOT NULL,
  status_id             TINYINT UNSIGNED NOT NULL DEFAULT 3,
  username              VARCHAR(64) NOT NULL UNIQUE,
  email                 VARCHAR(255) NOT NULL UNIQUE,
  password_hash         VARCHAR(255) NOT NULL,
  verification_code     CHAR(6),
  verification_expires_at DATETIME NULL,
  verified_at           DATETIME NULL,
  first_name            VARCHAR(100) NOT NULL,
  last_name             VARCHAR(100) NOT NULL,
  nic                   VARCHAR(20) NOT NULL UNIQUE,
  ministry              VARCHAR(150) NOT NULL,
  department            VARCHAR(150) NOT NULL,
  whatsapp_number       VARCHAR(30) NOT NULL,
  other_number          VARCHAR(30),
  last_login_time       DATETIME NULL,
  created_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_users_role     FOREIGN KEY (role_id)   REFERENCES roles(id),
  CONSTRAINT fk_users_status   FOREIGN KEY (status_id) REFERENCES user_statuses(id)
) ENGINE=InnoDB;

CREATE INDEX idx_users_role    ON users(role_id);
CREATE INDEX idx_users_status  ON users(status_id);
CREATE INDEX idx_users_email   ON users(email);

CREATE TABLE kpi_categories (
  id            TINYINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  category_key  VARCHAR(5) NOT NULL UNIQUE,
  category_name VARCHAR(100) NOT NULL,
  description   TEXT NOT NULL
) ENGINE=InnoDB;

INSERT INTO kpi_categories (id, category_key, category_name, description) VALUES
  (1, 'A', 'General Assemblies / Forums / Committees / Public Day / Public Gatherings / Public Events', 'Activities related to public gatherings and assemblies'),
  (2, 'B', 'Investigations / Observations / Queries / Reporting / Follow Ups', 'Research and reporting activities'),
  (3, 'C', 'Collaborative Village Development', 'Community development initiatives'),
  (4, 'D', 'Training / Capacity Development / Awareness', 'Educational and training programs'),
  (5, 'E', 'Miscellaneous / Other', 'Other activities not covered by above categories')
ON DUPLICATE KEY UPDATE category_name=VALUES(category_name), description=VALUES(description);

CREATE TABLE tasks (
  id                BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  title             VARCHAR(255) NOT NULL,
  description       TEXT,
  kpi_category_id   TINYINT UNSIGNED NOT NULL,
  created_by_user_id BIGINT UNSIGNED NOT NULL,
  assigned_to_user_id BIGINT UNSIGNED NOT NULL,
  priority          ENUM('low','medium','high') DEFAULT 'medium',
  due_date          DATE,
  start_date        DATETIME,
  end_date          DATETIME,
  status            ENUM('draft','pending_approval','approved','in_progress','completed','reviewed','cancelled','rejected') NOT NULL DEFAULT 'draft',
  completed_date    DATETIME,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_tasks_kpi_category FOREIGN KEY (kpi_category_id) REFERENCES kpi_categories(id),
  CONSTRAINT fk_tasks_created_by FOREIGN KEY (created_by_user_id) REFERENCES users(id),
  CONSTRAINT fk_tasks_assigned_to FOREIGN KEY (assigned_to_user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE INDEX idx_tasks_status ON tasks(status);
CREATE INDEX idx_tasks_kpi_category ON tasks(kpi_category_id);
CREATE INDEX idx_tasks_created_by ON tasks(created_by_user_id);

CREATE TABLE task_assignments (
  id                BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  task_id           BIGINT UNSIGNED NOT NULL,
  user_id           BIGINT UNSIGNED NOT NULL,
  role_at_assignment ENUM('supervisor','employee') NOT NULL,
  assigned_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_task_user_role (task_id, user_id, role_at_assignment),
  CONSTRAINT fk_ta_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_ta_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE task_progress (
  id                BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  task_id           BIGINT UNSIGNED NOT NULL,
  user_id           BIGINT UNSIGNED NOT NULL,
  progress_percent  TINYINT UNSIGNED NOT NULL,
  note              TEXT,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tp_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_tp_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_tp_task ON task_progress(task_id);

CREATE TABLE task_evidence (
  id                BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  task_id           BIGINT UNSIGNED NOT NULL,
  user_id           BIGINT UNSIGNED NOT NULL,
  evidence_type     ENUM('file','link','note') NOT NULL DEFAULT 'note',
  path_or_url       VARCHAR(1024),
  description       TEXT,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_te_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_te_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE task_reviews (
  id                BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  task_id           BIGINT UNSIGNED NOT NULL,
  reviewer_user_id  BIGINT UNSIGNED NOT NULL,
  rating_out_of_10  TINYINT UNSIGNED,
  comments          TEXT,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_tr_task FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
  CONSTRAINT fk_tr_reviewer FOREIGN KEY (reviewer_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Support chat table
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
  CONSTRAINT fk_support_to   FOREIGN KEY (to_user_id)   REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Wipe data (safe for dev) and insert requested users only
SET FOREIGN_KEY_CHECKS=0;
TRUNCATE TABLE task_reviews;
TRUNCATE TABLE task_evidence;
TRUNCATE TABLE task_progress;
TRUNCATE TABLE task_assignments;
TRUNCATE TABLE tasks;
TRUNCATE TABLE users;
TRUNCATE TABLE kpi_categories;
SET FOREIGN_KEY_CHECKS=1;

-- Insert KPI categories
INSERT INTO kpi_categories (id, category_key, category_name, description) VALUES
  (1, 'A', 'General Assemblies / Forums / Committees / Public Day / Public Gatherings / Public Events', 'Activities related to public gatherings and assemblies'),
  (2, 'B', 'Investigations / Observations / Queries / Reporting / Follow Ups', 'Research and reporting activities'),
  (3, 'C', 'Collaborative Village Development', 'Community development initiatives'),
  (4, 'D', 'Training / Capacity Development / Awareness', 'Educational and training programs'),
  (5, 'E', 'Miscellaneous / Other', 'Other activities not covered by above categories');

-- Insert requested three users (passwords will be hashed properly by the application)
INSERT INTO users (
  role_id, status_id, username, email, password_hash,
  first_name, last_name, nic, ministry, department, whatsapp_number, other_number,
  verification_code, verification_expires_at, verified_at
) VALUES
  -- System Administrator (password will be set by application)
  (1, 1, 'sanija2023@gmail.com', 'sanija2023@gmail.com', '',
   'Sanija', 'Admin', '901234567V', 'Public Administration', 'IT', '+94770000000', NULL,
   '123456', DATE_ADD(NOW(), INTERVAL 30 MINUTE), NOW()),

  -- Supervisor (password will be set by application)
  (2, 1, 'demiyandissanayake@gmail.com', 'demiyandissanayake@gmail.com', '',
   'Demiyan', 'Supervisor', '911234567V', 'Public Administration', 'Operations', '+94771111111', NULL,
   '654321', DATE_ADD(NOW(), INTERVAL 30 MINUTE), NOW()),

  -- Employee (password will be set by application)
  (3, 1, 'dinu95000@gmail.com', 'dinu95000@gmail.com', '',
   'Dinu', 'Employee', '921234567V', 'Public Administration', 'Operations', '+94772222222', NULL,
   '112233', DATE_ADD(NOW(), INTERVAL 30 MINUTE), NOW());