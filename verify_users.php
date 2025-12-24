<?php
// Script to verify test users in the database
require_once 'config.php';
require_once 'connection.php';

echo "Verifying test users...\n";

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Select the database
    $mysqli->select_db('employee_progress_system');
    
    // Query to get the users
    $stmt = $mysqli->prepare("SELECT id, username, email, role_id FROM users WHERE username IN (?, ?)");
    $user1 = 'dem@gmail.com';
    $user2 = 'san@gmail.com';
    $stmt->bind_param("ss", $user1, $user2);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            echo "✅ Found test users:\n";
            while ($row = $result->fetch_assoc()) {
                $role = ($row['role_id'] == 2) ? 'Supervisor' : 'Field Officer';
                echo "  - ID: {$row['id']}, Username: {$row['username']}, Email: {$row['email']}, Role: $role\n";
            }
        } else {
            echo "❌ No test users found\n";
        }
    } else {
        echo "❌ Failed to query users: " . $stmt->error . "\n";
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>