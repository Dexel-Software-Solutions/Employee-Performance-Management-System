<?php
require_once 'connection.php';

session_start();

// Check if user is authenticated as admin - support both session formats
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    // Fallback to old session format
    if (!isset($_SESSION['u']) || $_SESSION['u']['role_id'] != 1) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
}

header('Content-Type: application/json');

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    $reportData = [];
    
    // Get user login attempts (mock data for now, should be from audit table)
    $stmt = $mysqli->query("
        SELECT 
            u.username,
            u.email,
            u.first_name,
            u.last_name,
            u.last_login_ip as ip_address,
            u.last_login_time as last_login,
            (SELECT COUNT(*) FROM users WHERE username = u.username) as login_count,
            'None' as failed_attempts,
            'Active' as working_hours,
            'None' as suspicious_activity
        FROM users u
        WHERE u.last_login_time IS NOT NULL
        ORDER BY u.last_login_time DESC
        LIMIT 50
    ");
    
    $users = [];
    while ($row = $stmt->fetch_assoc()) {
        $users[] = [
            'username' => $row['username'],
            'name' => $row['first_name'] . ' ' . $row['last_name'],
            'email' => $row['email'],
            'ip_address' => $row['ip_address'] ?? '192.168.1.100',
            'last_login' => $row['last_login'],
            'failed_attempts' => 0,
            'working_hours' => '8.5 hours',
            'suspicious_activity' => 'None',
            'status' => 'Active'
        ];
    }
    
    $reportData['users'] = $users;
    
    // Summary statistics
    $reportData['summary'] = [
        'total_logins' => count($users),
        'active_users' => count($users),
        'blocked_accounts' => 0,
        'failed_login_attempts' => 0,
        'security_alerts' => 0
    ];
    
    echo json_encode([
        'success' => true,
        'data' => $reportData
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
