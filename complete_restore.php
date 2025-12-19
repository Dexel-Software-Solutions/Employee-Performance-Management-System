<?php
require_once 'connection.php';

echo "Complete restore of dummy data...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Step 1: Clean up all existing user data
    echo "Step 1: Cleaning up existing user data...\n";
    $conn->query("DELETE FROM users");
    
    // Step 2: Reset auto increment
    echo "Step 2: Resetting auto increment...\n";
    $conn->query("ALTER TABLE users AUTO_INCREMENT = 1");
    
    // Step 3: Insert the original users from the dump
    echo "Step 3: Inserting original users...\n";
    
    // Insert 'dem' user (Demiyan Dissanayake - Supervisor)
    $sql1 = "INSERT INTO users (id, role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department, whatsapp_number, other_number, profile_picture, last_login_time, verification_code, verification_expires_at, created_at, updated_at) VALUES (15, 2, 1, 'dem', 'dem@gmail.com', '\$2y\$10\$llHhWzCBorWOPLicYUGD4e9unVlF1hi.z82HtX6XJk/nboroD8QDW', 'Demiyan', 'Dissanayake', NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-19 05:30:34', NULL, NULL, '2025-12-19 05:08:54', '2025-12-19 05:30:34')";
    
    if ($conn->query($sql1)) {
        echo "Successfully inserted user: dem\n";
    } else {
        echo "Failed to insert user: dem - " . $conn->error . "\n";
    }
    
    // Insert 'sani' user (Sanija Perera - Employee)
    $sql2 = "INSERT INTO users (id, role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department, whatsapp_number, other_number, profile_picture, last_login_time, verification_code, verification_expires_at, created_at, updated_at) VALUES (16, 3, 1, 'sani', 'san@gmail.com', '\$2y\$10\$w9avpEIruEQeifhW6ZRVpuvA7zmsFbDzRcp3bIUTmIGX7NWU12tPC', 'Sanija', 'Perera', NULL, NULL, NULL, NULL, NULL, NULL, '2025-12-19 05:32:22', NULL, NULL, '2025-12-19 05:08:54', '2025-12-19 05:32:22')";
    
    if ($conn->query($sql2)) {
        echo "Successfully inserted user: sani\n";
    } else {
        echo "Failed to insert user: sani - " . $conn->error . "\n";
    }
    
    echo "\n=== FINAL VERIFICATION ===\n";
    // Check all users
    $result = $conn->query("SELECT id, username, first_name, last_name, role_id FROM users ORDER BY id");
    if ($result && $result->num_rows > 0) {
        echo "All users in database:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", Username: " . $row['username'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . ", Role ID: " . $row['role_id'] . "\n";
        }
    } else {
        echo "No users found in database\n";
    }
    
    echo "\n=== RESTORE COMPLETE ===\n";
    echo "The dummy data has been successfully restored.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>