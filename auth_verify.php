<?php
require_once 'session_init.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['user_id'])) {
        throw new Exception('Missing user ID');
    }

    $userId = (int)$input['user_id'];
    
    Database::setupConnection();
    
    // Simple user validation - no email verification needed
    $stmt = Database::$connection->prepare("
        SELECT * FROM users 
        WHERE id = ? AND status_id = 1
    ");
    $stmt->bind_param("i", $userId);
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Invalid user');
    }
    
    $user = $result->fetch_assoc();
    
    // Set session data
    $firstName = $user['first_name'] ?? 'User';
    if (filter_var($firstName, FILTER_VALIDATE_EMAIL)) {
        $firstName = $user['username'] ?? 'User';
    }
    
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['username'] = $user['username'] ?? '';
    $_SESSION['role_id'] = (int)$user['role_id'];
    $_SESSION['first_name'] = $firstName;
    $_SESSION['last_name'] = $user['last_name'] ?? '';
    $_SESSION['email'] = str_replace('mailto:', '', $user['email'] ?? '');
    
    // Determine redirect URL based on role
    $redirectUrl = '';
    switch ($user['role_id']) {
        case 1:
            $redirectUrl = 'admin-dashboard.php';
            break;
        case 2:
            $redirectUrl = 'supervisor-dashboard.php';
            break;
        case 3:
            $redirectUrl = 'employee-dashboard.php';
            break;
        default:
            throw new Exception('Invalid user role');
    }
    
    echo json_encode([
        'success' => true,
        'message' => 'Login successful',
        'redirect' => $redirectUrl
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>