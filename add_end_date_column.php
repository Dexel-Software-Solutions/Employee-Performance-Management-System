<?php
require 'connection.php';

Database::setupConnection();
$conn = Database::$connection;

// Add end_date column to tasks table
$query = "ALTER TABLE tasks ADD COLUMN end_date DATETIME AFTER start_date";
if ($conn->query($query)) {
    echo "Column 'end_date' added successfully\n";
} else {
    echo "Error adding column: " . $conn->error . "\n";
}

$conn->close();
?>