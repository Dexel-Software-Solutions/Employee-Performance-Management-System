<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

// Simple reports API. GET param action=counts|security|db|performance

Database::setupConnection();
$mysqli = Database::$connection;

$action = $_GET['action'] ?? 'counts';

if ($action === 'counts') {
    $counts = [];
    
    // Get admin count
    $stmt = $mysqli->prepare("SELECT COUNT(*) c FROM users WHERE role_id=1");
    $stmt->execute();
    $counts['admins'] = (int)$stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();
    
    // Get supervisor count
    $stmt = $mysqli->prepare("SELECT COUNT(*) c FROM users WHERE role_id=2");
    $stmt->execute();
    $counts['supervisors'] = (int)$stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();
    
    // Get employee count
    $stmt = $mysqli->prepare("SELECT COUNT(*) c FROM users WHERE role_id=3");
    $stmt->execute();
    $counts['employees'] = (int)$stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();
    
    sendJsonResponse(['success' => true, 'counts' => $counts]);
}

if ($action === 'security') {
    // Placeholder sample structure; integrate with your login logs if available
    $sample = [
        ['username' => 'admin', 'ip' => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1', 'login_time' => date('Y-m-d H:i:s'), 'failed_attempts' => 0, 'working_hours' => '08:00-17:00', 'suspicious' => false],
    ];
    sendJsonResponse(['success' => true, 'entries' => $sample]);
}

if ($action === 'db') {
    // Placeholder: last backup info and growth
    $dir = __DIR__ . '/storage/backups';
    @mkdir($dir, 0777, true);
    $files = glob($dir . '/*.sql');
    $last = $files ? basename(end($files)) : null;
    sendJsonResponse(['success' => true, 'last_backup' => $last, 'growth' => ['size_mb' => 128, 'delta_mb_7d' => 12]]);
}

if ($action === 'performance') {
    $data = [
        'users' => [
            ['role' => 'admin', 'first_login' => '08:15', 'last_login' => '16:45', 'duration_mins' => 510],
            ['role' => 'supervisor', 'first_login' => '08:20', 'last_login' => '17:05', 'duration_mins' => 525],
            ['role' => 'employee', 'first_login' => '08:30', 'last_login' => '16:30', 'duration_mins' => 480],
        ],
        'system' => [
            'time' => date('H:i:s'),
            'cpu' => rand(10, 85),
            'memory' => rand(20, 90),
            'disk' => rand(30, 95)
        ]
    ];
    sendJsonResponse(['success' => true, 'data' => $data]);
}

sendJsonResponse(['success' => false, 'message' => 'Unknown action'], 400);

?>