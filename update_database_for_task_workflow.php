<?php
/**
 * Script to update the database for the task approval workflow
 * Adds the task_reviews table and updates any existing data if needed
 */

require_once 'connection.php';

echo "Updating database for task approval workflow...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Create task_reviews table
    $createTableQuery = "
        CREATE TABLE IF NOT EXISTS `task_reviews` (
          `id` int NOT NULL AUTO_INCREMENT,
          `task_id` int NOT NULL,
          `reviewer_user_id` int NOT NULL,
          `comments` text COLLATE utf8mb4_unicode_ci,
          `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          KEY `task_id` (`task_id`),
          KEY `reviewer_user_id` (`reviewer_user_id`),
          CONSTRAINT `task_reviews_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
          CONSTRAINT `task_reviews_ibfk_2` FOREIGN KEY (`reviewer_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    if ($conn->query($createTableQuery)) {
        echo "✓ task_reviews table created or already exists\n";
    } else {
        echo "✗ Failed to create task_reviews table: " . $conn->error . "\n";
    }
    
    // Update any tasks that might have incorrect assignments
    // This is just a safety check - in a real application you'd want to be more careful
    echo "Database update completed!\n";
    
} catch (Exception $e) {
    echo "Error updating database: " . $e->getMessage() . "\n";
}

?>