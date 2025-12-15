<?php
require_once 'session_init.php';
require_once 'connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id'])) {
    echo json_encode(['success' => false, 'message' => 'Session expired']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (isset($_GET['debug'])) {
        error_log('Password change attempt for user: ' . $_SESSION['user_id']);
    }
    
    if (!$input || !isset($input['currentPassword'], $input['newPassword'])) {
        throw new Exception('Missing password fields');
    }

    $currentPassword = $input['currentPassword'];
    $newPassword = $input['newPassword'];
    $userId = $_SESSION['user_id'];

    if (strlen($newPassword) < 6) {
        throw new Exception('New password must be at least 6 characters');
    }

    Database::setupConnection();
    
    $stmt = Database::$connection->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    // Verify current password
    $passwordValid = password_verify($currentPassword, $user['password_hash']);

    if (!$passwordValid) {
        if (isset($_GET['debug'])) {
            error_log('Password validation failed for user: ' . $_SESSION['user_id']);
        }
        throw new Exception('Current password is incorrect');
    }

    // Hash the new password properly
    $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
    
    $updateStmt = Database::$connection->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $updateStmt->bind_param("si", $newPasswordHash, $userId);
    
    if ($updateStmt->execute()) {
        if (isset($_GET['debug'])) {
            error_log('Password updated successfully for user: ' . $_SESSION['user_id']);
        }
        echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
    } else {
        throw new Exception('Failed to update password');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>