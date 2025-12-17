<?php
// Simple script to execute the database setup SQL file
echo "Running database setup...\n";

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'employee_progress_system';

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read the SQL file
    $sql = file_get_contents('db_setup.sql');
    
    // Execute the SQL
    $pdo->exec($sql);
    
    echo "Database setup completed successfully!\n";
    echo "You can now log in with:\n";
    echo "- Username: admin, Password: admin123 (Administrator)\n";
    echo "- Username: supervisor, Password: sup123 (Supervisor)\n";
    echo "- Username: employee, Password: emp123 (Employee)\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>