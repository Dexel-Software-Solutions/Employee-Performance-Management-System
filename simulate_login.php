<?php
require_once 'auth_login.php';

echo "Simulating login process...\n";

// Simulate the input that would come from the login form
$input = [
    'role' => 3, // Employee
    'username' => 'sani',
    'password' => 'sani123',
    'rememberMe' => false
];

// Convert to JSON as the frontend does
$json_input = json_encode($input);
echo "JSON input: " . $json_input . "\n";

// Simulate putting this in php://input
// We'll directly call the logic from auth_login.php with our test data

try {
    // Replicate the logic from auth_login.php
    
    if (!isset($input['role'], $input['username'], $input['password'])) {
        throw new Exception('Missing required fields');
    }

    $role_id = (int)$input['role'];
    $username = trim($input['username']);
    $password = $input['password'];
    $rememberMe = $input['rememberMe'] ?? false;

    echo "Processing login:\n";
    echo "- Role ID: $role_id\n";
    echo "- Username: $username\n";
    echo "- Password: $password\n";
    echo "- Remember Me: " . ($rememberMe ? 'true' : 'false') . "\n";

    if (!in_array($role_id, [1, 2, 3])) {
        throw new Exception('Invalid role selected');
    }

    Database::setupConnection();
    
    // Query user directly - no email verification needed
    $stmt = Database::$connection->prepare("SELECT * FROM users WHERE username = ? AND role_id = ? AND status_id = 1");
    $stmt->bind_param("si", $username, $role_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    echo "Query executed, found " . $result->num_rows . " rows\n";
    
    if ($result->num_rows === 0) {
        // Let's debug what we're actually querying
        error_log("Login attempt - Username: $username, Role ID: $role_id");
        throw new Exception('Invalid username, password, or role');
    }
    
    $user = $result->fetch_assoc();
    echo "User found in database:\n";
    echo "- ID: " . $user['id'] . "\n";
    echo "- Username: " . $user['username'] . "\n";
    echo "- Role ID: " . $user['role_id'] . "\n";
    echo "- Status ID: " . $user['status_id'] . "\n";
    
    // Check password using proper hashing
    $passwordValid = password_verify($password, $user['password_hash']);
    echo "Password validation: " . ($passwordValid ? 'VALID' : 'INVALID') . "\n";
    
    if (!$passwordValid) {
        error_log("Password invalid for user: $username");
        throw new Exception('Invalid username, password, or role');
    }
    
    echo "Login SUCCESSFUL!\n";
    echo "User can log in with these credentials.\n";
    
} catch (Exception $e) {
    echo "Login FAILED: " . $e->getMessage() . "\n";
}
?>