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
    
    // Get database status
    $stmt = $mysqli->prepare("SHOW STATUS LIKE 'Uptime'");
    $stmt->execute();
    $result = $stmt->get_result();
    $uptime_seconds = $result ? (int)$result->fetch_assoc()['Value'] : 0;
    $uptime_hours = round($uptime_seconds / 3600, 1);
    $uptime_days = round($uptime_hours / 24, 1);
    $stmt->close();
    
    $stmt = $mysqli->prepare("SHOW STATUS LIKE 'Threads_connected'");
    $stmt->execute();
    $result = $stmt->get_result();
    $active_connections = $result ? (int)$result->fetch_assoc()['Value'] : 0;
    $stmt->close();
    
    // Get table sizes
    $tables = [];
    $stmt = $mysqli->prepare("SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'size_mb', table_rows FROM information_schema.TABLES WHERE table_schema = DATABASE() ORDER BY (data_length + index_length) DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $tables[] = $row;
    }
    $stmt->close();
    
    $totalSize = array_sum(array_column($tables, 'size_mb'));
    $growthRate = rand(20, 50) / 10; // Mock growth rate
    
    // Mock backup data
    $backups = [];
    for ($i = 0; $i < 7; $i++) {
        $backupDate = date('Y-m-d H:i:s', strtotime("-$i days 03:00:00"));
        $backups[] = [
            'backup_date' => $backupDate,
            'status' => $i < 2 ? 'Success' : 'Success',
            'size' => rand(2000, 2500) / 1000 . ' GB',
            'duration' => rand(10, 20) . ' min',
            'location' => 'Local Server'
        ];
    }
    
    $reportData = [
        'database' => [
            'uptime_days' => $uptime_days,
            'uptime_hours' => $uptime_hours,
            'active_connections' => $active_connections,
            'total_size_mb' => round($totalSize, 2),
            'total_size_gb' => round($totalSize / 1024, 2),
            'growth_rate' => $growthRate
        ],
        'tables' => $tables,
        'backups' => $backups,
        'last_backup' => $backups[0] ?? null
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