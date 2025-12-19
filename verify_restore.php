<?php
require_once 'connection.php';

echo "Verifying restore...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Check users
    $result = $conn->query("SELECT id, username, first_name, last_name, role_id FROM users WHERE username IN ('dem', 'sani') ORDER BY id");
    if ($result && $result->num_rows > 0) {
        echo "Dummy users in database:\n";
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", Username: " . $row['username'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . ", Role ID: " . $row['role_id'] . "\n";
        }
    } else {
        echo "Required dummy users not found in database\n";
        // Show all users
        echo "\nAll users in database:\n";
        $result = $conn->query("SELECT id, username, first_name, last_name, role_id FROM users ORDER BY id");
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "- ID: " . $row['id'] . ", Username: " . $row['username'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . ", Role ID: " . $row['role_id'] . "\n";
            }
        }
    }
    
    echo "\n=== VERIFICATION COMPLETE ===\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>