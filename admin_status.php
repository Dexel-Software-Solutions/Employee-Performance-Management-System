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

Database::setupConnection();
$mysqli = Database::$connection;

// Get real-time system status
$status = [];

// Database status
$result = $mysqli->query("SHOW STATUS LIKE 'Threads_connected'");
$status['database']['active_connections'] = $result ? (int)$result->fetch_assoc()['Value'] : 0;

$result = $mysqli->query("SHOW STATUS LIKE 'Uptime'");
$uptime_seconds = $result ? (int)$result->fetch_assoc()['Value'] : 0;
$status['database']['uptime_hours'] = round($uptime_seconds / 3600, 1);

// User statistics
$result = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE status_id = 1");
$status['users']['active'] = (int)$result->fetch_assoc()['count'];

$result = $mysqli->query("SELECT COUNT(*) as count FROM users");
$status['users']['total'] = (int)$result->fetch_assoc()['count'];

// Task statistics
$result = $mysqli->query("SELECT COUNT(*) as count FROM tasks");
$status['tasks']['total'] = (int)$result->fetch_assoc()['count'];

$result = $mysqli->query("SELECT COUNT(*) as count FROM tasks WHERE status = 'completed'");
$status['tasks']['completed'] = (int)$result->fetch_assoc()['count'];

// System health (mock data for demonstration)
$status['system'] = [
    'cpu_usage' => rand(20, 80),
    'memory_usage' => rand(40, 85),
    'disk_usage' => rand(25, 75),
    'network_load' => rand(10, 50)
];

// Recent activity
$result = $mysqli->query("
    SELECT u.first_name, u.last_name, u.created_at, 'User Registration' as activity
    FROM users u
    ORDER BY u.created_at DESC
    LIMIT 5
");

$status['recent_activity'] = [];
while ($row = $result->fetch_assoc()) {
    $status['recent_activity'][] = [
        'user' => $row['first_name'] . ' ' . $row['last_name'],
        'activity' => $row['activity'],
        'timestamp' => $row['created_at']
    ];
}

$status['timestamp'] = date('Y-m-d H:i:s');

echo json_encode(['success' => true, 'data' => $status]);
?>