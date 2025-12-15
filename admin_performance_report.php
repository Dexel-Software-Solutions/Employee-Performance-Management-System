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
    
    // Get system usage data
    $usageData = [];
    
    // Get user activity data
    $stmt = $mysqli->query("
        SELECT 
            u.username,
            CONCAT(u.first_name, ' ', u.last_name) as name,
            r.role_name as role,
            u.created_at as first_login,
            u.last_login_time as last_login,
            CASE 
                WHEN u.last_login_time IS NOT NULL AND DATEDIFF(NOW(), u.last_login_time) = 0 THEN 'Active'
                WHEN u.status_id = 1 THEN 'Offline'
                ELSE 'Inactive'
            END as status,
            CASE 
                WHEN u.last_login_time IS NOT NULL AND DATEDIFF(NOW(), u.last_login_time) = 0 
                THEN TIMESTAMPDIFF(MINUTE, u.last_login_time, NOW())
                ELSE 0
            END as duration_mins
        FROM users u
        JOIN roles r ON u.role_id = r.id
        WHERE u.status_id = 1
        ORDER BY u.last_login_time DESC
        LIMIT 50
    ");
    
    while ($row = $stmt->fetch_assoc()) {
        $usageData[] = $row;
    }
    
    // System performance metrics (mock data)
    $performanceMetrics = [
        'cpu_usage' => rand(20, 80),
        'memory_usage' => rand(40, 85),
        'disk_usage' => rand(25, 75),
        'network_load' => rand(10, 50)
    ];
    
    echo json_encode([
        'success' => true,
        'data' => [
            'users' => $usageData,
            'performance' => $performanceMetrics
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
