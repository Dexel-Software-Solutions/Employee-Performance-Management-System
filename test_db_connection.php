<?php
require_once 'connection.php';

echo "<h2>Database Connection Test</h2>";

try {
    Database::setupConnection();
    
    if (Database::$connection) {
        echo "<p>✅ Database connection established successfully</p>";
        
        // Test a simple query
        $result = Database::$connection->query("SELECT 1 as test");
        if ($result) {
            echo "<p>✅ Database query execution working</p>";
        } else {
            echo "<p>❌ Database query execution failed: " . Database::$connection->error . "</p>";
        }
        
        // Check if essential tables exist
        $tables = ['users', 'roles', 'user_statuses', 'tasks', 'support_messages'];
        foreach ($tables as $table) {
            $result = Database::$connection->query("SHOW TABLES LIKE '$table'");
            if ($result && $result->num_rows > 0) {
                echo "<p>✅ Table '$table' exists</p>";
            } else {
                echo "<p>❌ Table '$table' does not exist</p>";
            }
        }
    } else {
        echo "<p>❌ Database connection failed</p>";
    }
} catch (Exception $e) {
    echo "<p>❌ Database connection error: " . $e->getMessage() . "</p>";
}

echo "<h3>Configuration Values:</h3>";
echo "<p>DB_HOST: " . DB_HOST . "</p>";
echo "<p>DB_NAME: " . DB_NAME . "</p>";
echo "<p>DB_PORT: " . DB_PORT . "</p>";
?>