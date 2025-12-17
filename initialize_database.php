<?php
require_once 'connection.php';

Database::setupConnection();
$mysqli = Database::$connection;

echo "Initializing database tables...\n";

// Create roles table
$sql = "CREATE TABLE IF NOT EXISTS roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($mysqli->query($sql)) {
    echo "Roles table created successfully\n";
} else {
    echo "Error creating roles table: " . $mysqli->error . "\n";
}

// Create user_statuses table
$sql = "CREATE TABLE IF NOT EXISTS user_statuses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    status_name VARCHAR(50) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($mysqli->query($sql)) {
    echo "User statuses table created successfully\n";
} else {
    echo "Error creating user_statuses table: " . $mysqli->error . "\n";
}

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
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
)";
if ($mysqli->query($sql)) {
    echo "Users table created successfully\n";
} else {
    echo "Error creating users table: " . $mysqli->error . "\n";
}

// Create system_settings table
$sql = "CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if ($mysqli->query($sql)) {
    echo "System settings table created successfully\n";
} else {
    echo "Error creating system_settings table: " . $mysqli->error . "\n";
}

// Create competency_evaluations table
$sql = "CREATE TABLE IF NOT EXISTS competency_evaluations (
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
)";
if ($mysqli->query($sql)) {
    echo "Competency evaluations table created successfully\n";
} else {
    echo "Error creating competency_evaluations table: " . $mysqli->error . "\n";
}

// Create tasks table
$sql = "CREATE TABLE IF NOT EXISTS tasks (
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
)";
if ($mysqli->query($sql)) {
    echo "Tasks table created successfully\n";
} else {
    echo "Error creating tasks table: " . $mysqli->error . "\n";
}

// Create support_messages table
$sql = "CREATE TABLE IF NOT EXISTS support_messages (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";
if ($mysqli->query($sql)) {
    echo "Support messages table created successfully\n";
} else {
    echo "Error creating support_messages table: " . $mysqli->error . "\n";
}

// Insert default roles
$roles = [
    ['id' => 1, 'role_name' => 'System Administrator'],
    ['id' => 2, 'role_name' => 'Supervisor'],
    ['id' => 3, 'role_name' => 'Employee']
];

foreach ($roles as $role) {
    $stmt = $mysqli->prepare("INSERT IGNORE INTO roles (id, role_name) VALUES (?, ?)");
    $stmt->bind_param("is", $role['id'], $role['role_name']);
    if ($stmt->execute()) {
        echo "Inserted role: " . $role['role_name'] . "\n";
    } else {
        echo "Error inserting role " . $role['role_name'] . ": " . $stmt->error . "\n";
    }
    $stmt->close();
}

// Insert default statuses
$statuses = [
    ['id' => 1, 'status_name' => 'Active'],
    ['id' => 2, 'status_name' => 'Inactive'],
    ['id' => 3, 'status_name' => 'Pending Approval']
];

foreach ($statuses as $status) {
    $stmt = $mysqli->prepare("INSERT IGNORE INTO user_statuses (id, status_name) VALUES (?, ?)");
    $stmt->bind_param("is", $status['id'], $status['status_name']);
    if ($stmt->execute()) {
        echo "Inserted status: " . $status['status_name'] . "\n";
    } else {
        echo "Error inserting status " . $status['status_name'] . ": " . $stmt->error . "\n";
    }
    $stmt->close();
}

// Insert default admin user
$passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT IGNORE INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$roleId = 1;
$statusId = 1;
$username = 'admin';
$email = 'admin@example.com';
$firstName = 'System';
$lastName = 'Administrator';
$nic = 'ADMIN001';
$ministry = 'Administration';
$department = 'IT Department';

$stmt->bind_param("iissssssss", $roleId, $statusId, $username, $email, $passwordHash, $firstName, $lastName, $nic, $ministry, $department);
if ($stmt->execute()) {
    echo "Default admin user created successfully\n";
} else {
    echo "Error creating default admin user: " . $stmt->error . "\n";
}
$stmt->close();

// Insert default supervisor user
$passwordHash = password_hash('sup123', PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT IGNORE INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$roleId = 2;
$username = 'supervisor';
$email = 'supervisor@example.com';
$firstName = 'John';
$lastName = 'Supervisor';
$nic = 'SUP001';
$ministry = 'Operations';
$department = 'Management';

$stmt->bind_param("iissssssss", $roleId, $statusId, $username, $email, $passwordHash, $firstName, $lastName, $nic, $ministry, $department);
if ($stmt->execute()) {
    echo "Default supervisor user created successfully\n";
} else {
    echo "Error creating default supervisor user: " . $stmt->error . "\n";
}
$stmt->close();

// Insert default employee user
$passwordHash = password_hash('emp123', PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT IGNORE INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$roleId = 3;
$username = 'employee';
$email = 'employee@example.com';
$firstName = 'Jane';
$lastName = 'Employee';
$nic = 'EMP001';
$ministry = 'Operations';
$department = 'Sales';

$stmt->bind_param("iissssssss", $roleId, $statusId, $username, $email, $passwordHash, $firstName, $lastName, $nic, $ministry, $department);
if ($stmt->execute()) {
    echo "Default employee user created successfully\n";
} else {
    echo "Error creating default employee user: " . $stmt->error . "\n";
}
$stmt->close();

// Insert default system settings
$settings = [
    ['site_name', 'Employee Progress System'],
    ['maintenance_mode', '0'],
    ['email_notifications', '1'],
    ['max_file_size', '10'],
    ['session_timeout', '30']
];

foreach ($settings as $setting) {
    $stmt = $mysqli->prepare("INSERT IGNORE INTO system_settings (setting_key, setting_value) VALUES (?, ?)");
    $stmt->bind_param("ss", $setting[0], $setting[1]);
    if ($stmt->execute()) {
        echo "Inserted setting: " . $setting[0] . "\n";
    } else {
        echo "Error inserting setting " . $setting[0] . ": " . $stmt->error . "\n";
    }
    $stmt->close();
}

echo "Database initialization completed!\n";
?>