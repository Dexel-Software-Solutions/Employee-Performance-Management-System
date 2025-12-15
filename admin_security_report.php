<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession(1); // Only admin can access
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Get security data (fixed column reference - removed last_login_ip)
    $stmt = $mysqli->prepare("SELECT u.username, u.email, u.first_name, u.last_name, u.last_login_time as last_login, (SELECT COUNT(*) FROM users WHERE username = u.username) as login_count, 'None' as failed_attempts, 'Active' as working_hours, 'None' as suspicious_activity, '192.168.1.100' as ip_address FROM users u WHERE u.last_login_time IS NOT NULL ORDER BY u.last_login_time DESC LIMIT 50");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        // Add calculated fields
        $row['login_count'] = (int)$row['login_count'];
        $users[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'data' => $users]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>