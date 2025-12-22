<?php
require_once 'config.php';
require_once 'connection.php';

Database::setupConnection();
$conn = Database::$connection;

// Create task_evidence table
$sql = "CREATE TABLE IF NOT EXISTS task_evidence (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size INT NOT NULL,
    uploaded_by INT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id),
    INDEX idx_task_id (task_id),
    INDEX idx_uploaded_by (uploaded_by)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table task_evidence created successfully\n";
} else {
    echo "Error creating table: " . $conn->error . "\n";
}

// Test inserting a sample record
/*
$stmt = $conn->prepare("INSERT INTO task_evidence (task_id, file_name, file_path, file_size, uploaded_by) VALUES (?, ?, ?, ?, ?)");
$task_id = 1;
$file_name = "sample_evidence.pdf";
$file_path = "/storage/evidence/sample_evidence.pdf";
$file_size = 1024000; // 1MB
$uploaded_by = 3;

$stmt->bind_param("issii", $task_id, $file_name, $file_path, $file_size, $uploaded_by);

if ($stmt->execute()) {
    echo "Sample record inserted successfully\n";
} else {
    echo "Error inserting sample record: " . $stmt->error . "\n";
}

$stmt->close();
*/
?>