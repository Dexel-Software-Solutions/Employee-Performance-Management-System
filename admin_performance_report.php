<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession(1); // Only admin can access
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Get performance data with proper column reference
    $stmt = $mysqli->prepare("SELECT u.username, CONCAT(u.first_name, ' ', u.last_name) as name, r.role_name as role, u.created_at as first_login, u.last_login_time as last_login, CASE WHEN u.last_login_time IS NOT NULL AND DATEDIFF(NOW(), u.last_login_time) = 0 THEN 'Active' WHEN u.status_id = 1 THEN 'Offline' ELSE 'Inactive' END as status, CASE WHEN u.last_login_time IS NOT NULL AND DATEDIFF(NOW(), u.last_login_time) = 0 THEN TIMESTAMPDIFF(MINUTE, u.last_login_time, NOW()) ELSE 0 END as duration_mins FROM users u JOIN roles r ON u.role_id = r.id WHERE u.status_id = 1 ORDER BY u.last_login_time DESC LIMIT 50");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'data' => $users]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>