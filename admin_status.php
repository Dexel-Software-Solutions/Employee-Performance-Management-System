<?php
require_once __DIR__ . '/connection.php';

session_start();

// Support both session formats
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    // Fallback to old session format
    if (!isset($_SESSION['u']) || $_SESSION['u']['role_id'] != 1) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
}
//example code chathumi
Database::setupConnection();
$mysqli = Database::$connection;

// Get real-time system status
$status = [];

// Database status
$stmt = $mysqli->prepare("SHOW STATUS LIKE 'Threads_connected'");
$stmt->execute();
$result = $stmt->get_result();
$status['database']['active_connections'] = $result ? (int)$result->fetch_assoc()['Value'] : 0;
$stmt->close();

$stmt = $mysqli->prepare("SHOW STATUS LIKE 'Uptime'");
$stmt->execute();
$result = $stmt->get_result();
$uptime_seconds = $result ? (int)$result->fetch_assoc()['Value'] : 0;
$status['database']['uptime_hours'] = round($uptime_seconds / 3600, 1);
$stmt->close();

// User statistics
$stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE status_id = 1");
$stmt->execute();
$result = $stmt->get_result();
$status['users']['active'] = (int)$result->fetch_assoc()['count'];
$stmt->close();

$stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users");
$stmt->execute();
$result = $stmt->get_result();
$status['users']['total'] = (int)$result->fetch_assoc()['count'];
$stmt->close();

// Task statistics
$stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks");
$stmt->execute();
$result = $stmt->get_result();
$status['tasks']['total'] = (int)$result->fetch_assoc()['count'];
$stmt->close();

$stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks WHERE status = 'completed'");
$stmt->execute();
$result = $stmt->get_result();
$status['tasks']['completed'] = (int)$result->fetch_assoc()['count'];
$stmt->close();

// System health (mock data for demonstration)
$status['system'] = [
    'cpu_usage' => rand(20, 80),
    'memory_usage' => rand(40, 85),
    'disk_usage' => rand(25, 75),
    'network_load' => rand(10, 50)
];

// Recent activity
$stmt = $mysqli->prepare("SELECT u.first_name, u.last_name, u.created_at, 'User Registration' as activity FROM users u ORDER BY u.created_at DESC LIMIT 5");
$stmt->execute();
$result = $stmt->get_result();

$status['recent_activity'] = [];
while ($row = $result->fetch_assoc()) {
    $status['recent_activity'][] = [
        'user' => $row['first_name'] . ' ' . $row['last_name'],
        'activity' => $row['activity'],
        'timestamp' => $row['created_at']
    ];
}
$stmt->close();

$status['timestamp'] = date('Y-m-d H:i:s');

echo json_encode(['success' => true, 'data' => $status]);
?>