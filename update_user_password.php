<?php
require_once 'connection.php';

echo "Updating user password hash...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Update the user's password hash to the correct one
    $correctHash = '$2y$10$w9avpEIruEQeifhW6ZRVpuvA7zmsFbDzRcp3bIUTmIGX7NWU12tPC';
    $username = 'sani';
    
    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
    $stmt->bind_param("ss", $correctHash, $username);
    
    if ($stmt->execute()) {
        echo "Successfully updated password hash for user '$username'\n";
        
        // Verify the update
        $verifyStmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
        $verifyStmt->bind_param("s", $username);
        $verifyStmt->execute();
        $result = $verifyStmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo "Verification:\n";
            echo "- ID: " . $user['id'] . "\n";
            echo "- Username: " . $user['username'] . "\n";
            echo "- Password Hash: " . $user['password_hash'] . "\n";
            
            // Test password verification
            if (password_verify('sani123', $user['password_hash'])) {
                echo "Password verification: SUCCESS\n";
                echo "User '$username' can now log in with password 'sani123'\n";
            } else {
                echo "Password verification: FAILED\n";
            }
        }
    } else {
        echo "Failed to update password hash\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>