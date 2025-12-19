<?php
require_once 'connection.php';

echo "Testing user login...\n";

$username = 'sani';
$role_id = 3;

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    echo "Connected to database\n";
    
    // Test the exact query used in auth_login.php
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND role_id = ? AND status_id = 1");
    $stmt->bind_param("si", $username, $role_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo "Query executed\n";
    echo "Number of rows found: " . $result->num_rows . "\n";
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "User found:\n";
        echo "- ID: " . $user['id'] . "\n";
        echo "- Username: " . $user['username'] . "\n";
        echo "- Role ID: " . $user['role_id'] . "\n";
        echo "- Status ID: " . $user['status_id'] . "\n";
        echo "- Email: " . $user['email'] . "\n";
        echo "- First Name: " . $user['first_name'] . "\n";
        echo "- Last Name: " . $user['last_name'] . "\n";
    } else {
        echo "No user found with username='$username', role_id=$role_id, and status_id=1\n";
        
        // Let's check if the user exists with different criteria
        echo "\nChecking all users:\n";
        $allStmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $allStmt->bind_param("s", $username);
        $allStmt->execute();
        $allResult = $allStmt->get_result();
        
        echo "Total users with username '$username': " . $allResult->num_rows . "\n";
        
        while ($user = $allResult->fetch_assoc()) {
            echo "- ID: " . $user['id'] . ", Role ID: " . $user['role_id'] . ", Status ID: " . $user['status_id'] . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>