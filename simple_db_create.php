<?php
try {
    // Try to connect with empty password first
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "Connected successfully with empty password!\n";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS employee_progress_system");
    echo "Database 'employee_progress_system' created successfully!\n";
    
    // Select the database
    $pdo->exec("USE employee_progress_system");
    
    // Create a simple test table
    $pdo->exec("CREATE TABLE IF NOT EXISTS test_table (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255))");
    echo "Test table created successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    
    // Try with 'root' as password
    try {
        $pdo = new PDO("mysql:host=localhost", "root", "root");
        echo "Connected successfully with 'root' as password!\n";
        
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS employee_progress_system");
        echo "Database 'employee_progress_system' created successfully!\n";
        
        // Select the database
        $pdo->exec("USE employee_progress_system");
        
        // Create a simple test table
        $pdo->exec("CREATE TABLE IF NOT EXISTS test_table (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(255))");
        echo "Test table created successfully!\n";
        
    } catch (PDOException $e2) {
        echo "Second attempt failed: " . $e2->getMessage() . "\n";
    }
}
?>