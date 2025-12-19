<?php
// Debug the password hash issue

echo "Debugging password hash...\n";

// The hash from our database test (user ID 18)
$hashFromDatabase = '$2y$10$w9avpEIruEQeifhW6ZRVpuvA7zmsFbDzRcp3bIUTmIGX7NWU12tPC';
$passwordFromReadme = 'sani123';

echo "Hash from database: $hashFromDatabase\n";
echo "Password from readme: $passwordFromReadme\n";

// Test the password verification
$result = password_verify($passwordFromReadme, $hashFromDatabase);
echo "Direct password_verify result: " . ($result ? 'VALID' : 'INVALID') . "\n";

// Let's also get the actual hash from the database to be sure
require_once 'connection.php';

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    $stmt = $conn->prepare("SELECT id, username, password_hash FROM users WHERE username = ? AND role_id = 3");
    $username = "sani";
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "\nActual database values:\n";
        echo "- ID: " . $user['id'] . "\n";
        echo "- Username: " . $user['username'] . "\n";
        echo "- Password Hash: " . $user['password_hash'] . "\n";
        
        // Test with the actual hash from database
        $actualResult = password_verify($passwordFromReadme, $user['password_hash']);
        echo "Password verification with actual hash: " . ($actualResult ? 'VALID' : 'INVALID') . "\n";
        
        // Compare hashes
        echo "Hashes match: " . ($hashFromDatabase === $user['password_hash'] ? 'YES' : 'NO') . "\n";
        if ($hashFromDatabase !== $user['password_hash']) {
            echo "DIFFERENT HASHES FOUND!\n";
            echo "Dump hash: $hashFromDatabase\n";
            echo "Actual hash: " . $user['password_hash'] . "\n";
        }
    } else {
        echo "User 'sani' not found in database!\n";
    }
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
?>