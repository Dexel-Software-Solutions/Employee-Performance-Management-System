<?php
// Test database connection with updated config
require_once 'config.php';
require_once 'connection.php';

echo "Testing database connection with updated configuration...\n";

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Test connection
    if ($mysqli->ping()) {
        echo "✅ Database connection successful!\n";
        
        // Test if database exists
        $result = $mysqli->query("SHOW DATABASES LIKE 'employee_progress_system'");
        if ($result && $result->num_rows > 0) {
            echo "✅ Database 'employee_progress_system' exists\n";
            
            // Select the database
            $mysqli->select_db('employee_progress_system');
            
            // Test if users table exists
            $result = $mysqli->query("SHOW TABLES LIKE 'users'");
            if ($result && $result->num_rows > 0) {
                echo "✅ Users table exists\n";
                
                // Test querying users
                $result = $mysqli->query("SELECT COUNT(*) as count FROM users");
                if ($result) {
                    $row = $result->fetch_assoc();
                    echo "✅ Successfully queried users table. Found {$row['count']} users.\n";
                } else {
                    echo "❌ Failed to query users table: " . $mysqli->error . "\n";
                }
            } else {
                echo "❌ Users table does not exist\n";
            }
        } else {
            echo "❌ Database 'employee_progress_system' does not exist\n";
        }
    } else {
        echo "❌ Database connection failed\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>