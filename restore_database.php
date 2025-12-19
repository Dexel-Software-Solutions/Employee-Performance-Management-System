<?php
require_once 'connection.php';

echo "Restoring database from dump file...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Read the dump file
    $sql = file_get_contents('storage/evidence/dump.sql');
    
    // Split the SQL into individual statements
    $statements = explode(";\n", $sql);
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        // Skip empty statements and comments
        if (empty($statement) || strpos($statement, '--') === 0 || strpos($statement, '/*') === 0) {
            continue;
        }
        
        // Skip CREATE DATABASE and USE statements
        if (stripos($statement, 'CREATE DATABASE') === 0 || stripos($statement, 'USE ') === 0) {
            continue;
        }
        
        // Skip DROP TABLE statements to avoid errors
        if (stripos($statement, 'DROP TABLE') === 0) {
            continue;
        }
        
        // Execute the statement
        if ($conn->query($statement)) {
            $successCount++;
        } else {
            // Only show errors for INSERT statements (which is what we care about)
            if (stripos($statement, 'INSERT INTO') === 0) {
                echo "Error executing statement: " . $conn->error . "\n";
                echo "Statement: " . substr($statement, 0, 100) . "...\n\n";
            }
            $errorCount++;
        }
    }
    
    echo "\n=== RESTORE SUMMARY ===\n";
    echo "Successful statements: $successCount\n";
    echo "Failed statements: $errorCount\n";
    
    echo "\n=== VERIFICATION ===\n";
    // Check users
    $result = $conn->query("SELECT id, username, first_name, last_name, role_id FROM users ORDER BY id");
    if ($result && $result->num_rows > 0) {
        echo "Users in database:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", Username: " . $row['username'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . ", Role ID: " . $row['role_id'] . "\n";
        }
    } else {
        echo "No users found in database\n";
    }
    
    echo "\n=== RESTORE COMPLETE ===\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>