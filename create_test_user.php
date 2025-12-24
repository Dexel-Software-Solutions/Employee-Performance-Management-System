<?php
// Script to create a test user in the database
require_once 'config.php';
require_once 'connection.php';

echo "Creating test users...\n";

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Select the database
    $mysqli->select_db('employee_progress_system');
    
    // Create test users
    $users = [
        [
            'username' => 'dem@gmail.com',
            'email' => 'dem@gmail.com',
            'password' => 'dem123D',
            'role_id' => 2, // Supervisor
            'first_name' => 'Dem',
            'last_name' => 'User'
        ],
        [
            'username' => 'san@gmail.com',
            'email' => 'san@gmail.com',
            'password' => 'san123D',
            'role_id' => 3, // Field Officer
            'first_name' => 'San',
            'last_name' => 'User'
        ]
    ];
    
    foreach ($users as $userData) {
        // Hash the password
        $passwordHash = password_hash($userData['password'], PASSWORD_DEFAULT);
        
        // Prepare statement to insert user
        $stmt = $mysqli->prepare("INSERT IGNORE INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        // Default values for optional fields
        $status_id = 1; // Active
        $nic = strtoupper(substr($userData['username'], 0, 3)) . rand(100, 999);
        $ministry = 'Operations';
        $department = ($userData['role_id'] == 2) ? 'Management' : 'Sales';
        
        $stmt->bind_param("iissssssss", 
            $userData['role_id'], 
            $status_id, 
            $userData['username'], 
            $userData['email'], 
            $passwordHash, 
            $userData['first_name'], 
            $userData['last_name'], 
            $nic, 
            $ministry, 
            $department
        );
        
        if ($stmt->execute()) {
            echo "✅ Created user: {$userData['username']} (Role: " . ($userData['role_id'] == 2 ? 'Supervisor' : 'Field Officer') . ")\n";
        } else {
            echo "❌ Failed to create user {$userData['username']}: " . $stmt->error . "\n";
        }
        
        $stmt->close();
    }
    
    echo "Test user creation completed!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>