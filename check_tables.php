<?php
require_once 'connection.php';

echo "Checking database tables...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Check if task_evidence table exists
    $result = $conn->query("SHOW TABLES LIKE 'task_evidence'");
    if ($result && $result->num_rows > 0) {
        echo "task_evidence table exists\n";
    } else {
        echo "task_evidence table does not exist\n";
    }
    
    // Check if task_reviews table exists
    $result = $conn->query("SHOW TABLES LIKE 'task_reviews'");
    if ($result && $result->num_rows > 0) {
        echo "task_reviews table exists\n";
    } else {
        echo "task_reviews table does not exist\n";
    }
    
    // List all tables
    echo "\nAll tables in database:\n";
    $result = $conn->query("SHOW TABLES");
    if ($result) {
        while ($row = $result->fetch_row()) {
            echo "- " . $row[0] . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>