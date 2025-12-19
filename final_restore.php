<?php
require_once 'connection.php';

echo "Final restore of dummy data...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Clean up any problematic data first
    echo "Cleaning up existing data...\n";
    $conn->query("DELETE FROM users WHERE username = '0'");
    
    // Check if our target users already exist
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR username = ?");
    $user1 = "dem";
    $user2 = "sani";
    $stmt->bind_param("ss", $user1, $user2);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows >= 2) {
        echo "Users 'dem' and 'sani' already exist. No need to restore.\n";
    } else {
        // Insert the original users from the dump
        echo "Restoring original users...\n";
        
        // Insert 'dem' user
        $stmt1 = $conn->prepare("INSERT IGNORE INTO users (id, role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department, whatsapp_number, other_number, profile_picture, last_login_time, verification_code, verification_expires_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $id1 = 15;
        $role_id1 = 2; // Supervisor
        $status_id1 = 1; // Active
        $username1 = 'dem';
        $email1 = 'dem@gmail.com';
        $password_hash1 = '$2y$10$llHhWzCBorWOPLicYUGD4e9unVlF1hi.z82HtX6XJk/nboroD8QDW';
        $first_name1 = 'Demiyan';
        $last_name1 = 'Dissanayake';
        $nic1 = null;
        $ministry1 = null;
        $department1 = null;
        $whatsapp_number1 = null;
        $other_number1 = null;
        $profile_picture1 = null;
        $last_login_time1 = '2025-12-19 05:30:34';
        $verification_code1 = null;
        $verification_expires_at1 = null;
        $created_at1 = '2025-12-19 05:08:54';
        $updated_at1 = '2025-12-19 05:30:34';
        
        $stmt1->bind_param("iiiisssssssssssssss", $id1, $role_id1, $status_id1, $username1, $email1, $password_hash1, $first_name1, $last_name1, $nic1, $ministry1, $department1, $whatsapp_number1, $other_number1, $profile_picture1, $last_login_time1, $verification_code1, $verification_expires_at1, $created_at1, $updated_at1);
        
        if ($stmt1->execute()) {
            echo "Restored user: $username1\n";
        } else {
            echo "Failed to restore user: $username1 - " . $stmt1->error . "\n";
        }
        
        $stmt1->close();
        
        // Insert 'sani' user
        $stmt2 = $conn->prepare("INSERT IGNORE INTO users (id, role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department, whatsapp_number, other_number, profile_picture, last_login_time, verification_code, verification_expires_at, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $id2 = 16;
        $role_id2 = 3; // Employee
        $status_id2 = 1; // Active
        $username2 = 'sani';
        $email2 = 'san@gmail.com';
        $password_hash2 = '$2y$10$w9avpEIruEQeifhW6ZRVpuvA7zmsFbDzRcp3bIUTmIGX7NWU12tPC';
        $first_name2 = 'Sanija';
        $last_name2 = 'Perera';
        $nic2 = null;
        $ministry2 = null;
        $department2 = null;
        $whatsapp_number2 = null;
        $other_number2 = null;
        $profile_picture2 = null;
        $last_login_time2 = '2025-12-19 05:32:22';
        $verification_code2 = null;
        $verification_expires_at2 = null;
        $created_at2 = '2025-12-19 05:08:54';
        $updated_at2 = '2025-12-19 05:32:22';
        
        $stmt2->bind_param("iiiisssssssssssssss", $id2, $role_id2, $status_id2, $username2, $email2, $password_hash2, $first_name2, $last_name2, $nic2, $ministry2, $department2, $whatsapp_number2, $other_number2, $profile_picture2, $last_login_time2, $verification_code2, $verification_expires_at2, $created_at2, $updated_at2);
        
        if ($stmt2->execute()) {
            echo "Restored user: $username2\n";
        } else {
            echo "Failed to restore user: $username2 - " . $stmt2->error . "\n";
        }
        
        $stmt2->close();
    }
    
    echo "\n=== FINAL VERIFICATION ===\n";
    // Check users
    $result = $conn->query("SELECT id, username, first_name, last_name, role_id FROM users WHERE username IN ('dem', 'sani') ORDER BY id");
    if ($result && $result->num_rows > 0) {
        echo "Dummy users in database:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", Username: " . $row['username'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . ", Role ID: " . $row['role_id'] . "\n";
        }
    } else {
        echo "Required dummy users not found in database\n";
    }
    
    echo "\n=== RESTORE COMPLETE ===\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>