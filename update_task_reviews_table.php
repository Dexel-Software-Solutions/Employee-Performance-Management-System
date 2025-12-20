<?php
require_once 'connection.php';

echo "Updating task_reviews table structure...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Add rating column to task_reviews table
    $alterQuery = "ALTER TABLE task_reviews ADD COLUMN rating INT DEFAULT NULL";
    
    if ($conn->query($alterQuery)) {
        echo "Successfully added rating column to task_reviews table\n";
    } else {
        // Check if the column already exists
        $checkQuery = "SHOW COLUMNS FROM task_reviews LIKE 'rating'";
        $result = $conn->query($checkQuery);
        
        if ($result && $result->num_rows > 0) {
            echo "Rating column already exists in task_reviews table\n";
        } else {
            echo "Failed to add rating column: " . $conn->error . "\n";
        }
    }
    
    echo "Database update completed!\n";
    
} catch (Exception $e) {
    echo "Error updating database: " . $e->getMessage() . "\n";
}
?>