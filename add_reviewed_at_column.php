<?php
/**
 * Database Migration Script
 * Adds reviewed_at column to task_reviews table
 * Run this script ONCE to update the database schema
 */

require_once 'connection.php';

echo "<h2>Database Migration: Adding reviewed_at column</h2>";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Check if column already exists
    $checkColumn = $conn->query("SHOW COLUMNS FROM task_reviews LIKE 'reviewed_at'");
    
    if ($checkColumn && $checkColumn->num_rows > 0) {
        echo "<div style='padding: 20px; background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 5px; margin: 20px 0;'>";
        echo "<strong>⚠️ Column already exists:</strong> The 'reviewed_at' column already exists in the task_reviews table.";
        echo "</div>";
    } else {
        // Add the column
        $alterQuery = "ALTER TABLE `task_reviews` ADD COLUMN `reviewed_at` TIMESTAMP NULL AFTER `created_at`";
        
        if ($conn->query($alterQuery)) {
            echo "<div style='padding: 20px; background-color: #d4edda; border: 1px solid #28a745; border-radius: 5px; margin: 20px 0;'>";
            echo "<strong>✅ Success!</strong> The 'reviewed_at' column has been added to the task_reviews table.";
            echo "</div>";
            
            echo "<h3>Migration Details:</h3>";
            echo "<ul>";
            echo "<li>Table: task_reviews</li>";
            echo "<li>Column: reviewed_at</li>";
            echo "<li>Type: TIMESTAMP NULL</li>";
            echo "<li>Position: After created_at</li>";
            echo "</ul>";
        } else {
            echo "<div style='padding: 20px; background-color: #f8d7da; border: 1px solid #dc3545; border-radius: 5px; margin: 20px 0;'>";
            echo "<strong>❌ Error:</strong> Failed to add column. Error: " . $conn->error;
            echo "</div>";
        }
    }
    
    // Verify the table structure
    echo "<h3>Current task_reviews table structure:</h3>";
    $result = $conn->query("SHOW COLUMNS FROM task_reviews");
    if ($result) {
        echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
            echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch (Exception $e) {
    echo "<div style='padding: 20px; background-color: #f8d7da; border: 1px solid #dc3545; border-radius: 5px; margin: 20px 0;'>";
    echo "<strong>❌ Exception:</strong> " . htmlspecialchars($e->getMessage());
    echo "</div>";
}

echo "<hr>";
echo "<p><strong>Note:</strong> This script should only be run once. You can delete it after successful execution.</p>";
?>
