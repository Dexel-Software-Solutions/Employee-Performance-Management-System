<?php
require_once 'session_init.php';
require_once 'connection.php';
require_once 'input_validation.php';

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON data');
    }
    
    // Define validation rules
    $validationRules = [
        'role' => ['type' => 'integer', 'required' => true, 'min' => 1, 'max' => 3, 'label' => 'Role'],
        'username' => ['type' => 'username', 'required' => true, 'max_length' => 50, 'label' => 'Username'],
        'password' => ['type' => 'string', 'required' => true, 'max_length' => 255, 'label' => 'Password'],
        'rememberMe' => ['type' => 'integer', 'required' => false, 'min' => 0, 'max' => 1, 'label' => 'Remember me']
    ];
    
    // Validate form data
    $validationResult = validateFormData($input, $validationRules);
    
    if (!$validationResult['valid']) {
        throw new Exception(implode(', ', $validationResult['errors']));
    }
    
    // Extract sanitized data
    $data = $validationResult['data'];
    $role_id = $data['role'];
    $username = $data['username'];
    $password = $data['password'];
    $rememberMe = $data['rememberMe'] ?? false;

    // Role validation is already handled by the integer validation with min/max

    Database::setupConnection();
    
    // Query user directly - no email verification needed
    $stmt = Database::$connection->prepare("SELECT * FROM users WHERE username = ? AND role_id = ? AND status_id = 1");
    $stmt->bind_param("si", $username, $role_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Let's debug what we're actually querying
        error_log("Login attempt - Username: $username, Role ID: $role_id");
        throw new Exception('Invalid username, password, or role');
    }
    
    $user = $result->fetch_assoc();
    
    // Check password using proper hashing
    $passwordValid = password_verify($password, $user['password_hash']);
    
    if (!$passwordValid) {
        error_log("Password invalid for user: $username");
        throw new Exception('Invalid username, password, or role');
    }
    
    // Update last login time
    $loginStmt = Database::$connection->prepare("UPDATE users SET last_login_time = NOW() WHERE id = ?");
    $loginStmt->bind_param("i", $user['id']);
    $loginStmt->execute();
    
    // Set session data immediately - no email verification needed
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = (int)$user['role_id'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['email'] = $user['email'];
    
    // Handle remember me
    if ($rememberMe) {
        setcookie('remembered_username', $username, time() + (30 * 24 * 60 * 60), '/');
        setcookie('remembered_role', $role_id, time() + (30 * 24 * 60 * 60), '/');
    } else {
        setcookie('remembered_username', '', time() - 3600, '/');
        setcookie('remembered_role', '', time() - 3600, '/');
    }
    
    // Success - redirect to appropriate dashboard immediately
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'user_id' => (int)$user['id'],
        'redirect' => getRedirectUrl($user['role_id'])
    ]);
    
} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function getRedirectUrl($roleId) {
    switch ($roleId) {
        case 1: return 'admin-dashboard.php';
        case 2: return 'supervisor-dashboard.php';
        case 3: return 'employee-dashboard.php';
        default: return 'login.php';
    }
}
?>