<?php
require_once 'connection.php';

echo "Testing database connection...\n";

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Test connection
    if ($mysqli->ping()) {
        echo "Database connection successful!\n";
        
        // Test if tables exist
        $tables = ['users', 'roles', 'user_statuses', 'tasks', 'system_settings'];
        
        foreach ($tables as $table) {
            $result = $mysqli->query("SHOW TABLES LIKE '$table'");
            if ($result && $result->num_rows > 0) {
                echo "Table '$table' exists\n";
            } else {
                echo "Table '$table' does NOT exist\n";
            }
        }
        
        // Test if we can query users
        $result = $mysqli->query("SELECT COUNT(*) as count FROM users");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "Total users in database: " . $row['count'] . "\n";
        }
        
        echo "Database setup verification completed!\n";
    } else {
        echo "Database connection failed!\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>