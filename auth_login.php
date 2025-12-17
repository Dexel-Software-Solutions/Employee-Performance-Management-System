<?php
require_once 'session_init.php';
require_once 'connection.php';
require_once 'email_sender.php';

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['role'], $input['username'], $input['password'])) {
        throw new Exception('Missing required fields');
    }

    $role_id = (int)$input['role'];
    $username = trim($input['username']);
    $password = $input['password'];
    $rememberMe = $input['rememberMe'] ?? false;

    if (!in_array($role_id, [1, 2, 3])) {
        throw new Exception('Invalid role selected');
    }

    Database::setupConnection();
    

    $stmt = Database::$connection->prepare("SELECT * FROM users WHERE username = ? AND role_id = ? AND status_id = 1");
    $stmt->bind_param("si", $username, $role_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Invalid username, password, or role');
    }
    
    $user = $result->fetch_assoc();
    
    // Check password using proper hashing
    $passwordValid = password_verify($password, $user['password_hash']);
    
    if (!$passwordValid) {
        throw new Exception('Invalid username, password, or role');
    }
    
    $verificationCode = sprintf('%06d', mt_rand(0, 999999));
    $expiresAt = date('Y-m-d H:i:s', time() + 900);
    

    $updateStmt = Database::$connection->prepare("UPDATE users SET verification_code = ?, verification_expires_at = ? WHERE id = ?");
    $updateStmt->bind_param("ssi", $verificationCode, $expiresAt, $user['id']);
    $updateStmt->execute();
    
    // Update last login time
    $loginStmt = Database::$connection->prepare("UPDATE users SET last_login_time = NOW() WHERE id = ?");
    $loginStmt->bind_param("i", $user['id']);
    $loginStmt->execute();
    

    // In development environment, we can bypass email verification
    if (defined('APP_ENV') && APP_ENV === 'development') {
        // For development, we'll auto-verify the user
        $clearStmt = Database::$connection->prepare("UPDATE users SET verification_code = NULL, verification_expires_at = NULL WHERE id = ?");
        $clearStmt->bind_param("i", $user['id']);
        $clearStmt->execute();
        
        // Set session data
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = (int)$user['role_id'];
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['email'] = $user['email'];
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => getRedirectUrl($user['role_id']),
            'skip_verification' => true
        ]);
        exit;
    } else {
        // Production environment - send verification email
        $emailSent = sendVerificationEmail($user['email'], $verificationCode, $user['first_name']);
        
        if (!$emailSent) {
            throw new Exception('Failed to send verification email');
        }
    }
    

    if ($rememberMe) {
        setcookie('remembered_username', $username, time() + (30 * 24 * 60 * 60), '/');
        setcookie('remembered_role', $role_id, time() + (30 * 24 * 60 * 60), '/');
    } else {
        setcookie('remembered_username', '', time() - 3600, '/');
        setcookie('remembered_role', '', time() - 3600, '/');
    }
    

    // Update session with user data
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role_id'] = (int)$user['role_id'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['email'] = $user['email'];
    
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'redirect' => getRedirectUrl($user['role_id'])
    ]);
    
} catch (Exception $e) {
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