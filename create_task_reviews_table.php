<?php
require_once 'connection.php';

echo "Creating task_reviews table...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Create task_reviews table
    $createQuery = "
        CREATE TABLE IF NOT EXISTS task_reviews (
            id int NOT NULL AUTO_INCREMENT,
            task_id int NOT NULL,
            reviewer_user_id int NOT NULL,
            rating int DEFAULT NULL,
            comments text COLLATE utf8mb4_unicode_ci,
            created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY task_id (task_id),
            KEY reviewer_user_id (reviewer_user_id),
            CONSTRAINT task_reviews_ibfk_1 FOREIGN KEY (task_id) REFERENCES tasks (id) ON DELETE CASCADE,
            CONSTRAINT task_reviews_ibfk_2 FOREIGN KEY (reviewer_user_id) REFERENCES users (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    if ($conn->query($createQuery)) {
        echo "Successfully created task_reviews table\n";
    } else {
        echo "Failed to create task_reviews table: " . $conn->error . "\n";
    }
    
    echo "Database setup completed!\n";
    
} catch (Exception $e) {
    echo "Error creating table: " . $e->getMessage() . "\n";
}
?>