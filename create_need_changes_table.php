<?php
require_once 'connection.php';

Database::setupConnection();
$conn = Database::$connection;

$sql = "
CREATE TABLE IF NOT EXISTS need_changes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL,
    is_resolved TINYINT(1) DEFAULT 0,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;";

if ($conn->query($sql) === TRUE) {
    echo "Table 'need_changes' created successfully or already exists.\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

echo "Process completed.";
?>