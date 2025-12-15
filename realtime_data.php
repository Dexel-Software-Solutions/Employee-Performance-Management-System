<?php
require_once 'connection.php';

session_start();

header('Content-Type: application/json');

$type = $_GET['type'] ?? 'admin';

// Session validation based on type - support both session formats
$currentRoleId = $_SESSION['role_id'] ?? $_SESSION['u']['role_id'] ?? null;

if ($type === 'admin' && $currentRoleId != 1) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Admin access required']);
    exit;
}

if ($type === 'supervisor' && $currentRoleId != 2) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Supervisor access required']);
    exit;
}

if ($type === 'employee' && $currentRoleId != 3) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Employee access required']);
    exit;
}

$data = [];

switch($type) {
    case 'admin':
        try {
            Database::setupConnection();
            $mysqli = Database::$connection;
            
            // Get admin count
            $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 1");
            $stmt->execute();
            $adminCount = $stmt->get_result()->fetch_assoc()['count'];
            $stmt->close();
            
            // Get supervisor count
            $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 2");
            $stmt->execute();
            $supervisorCount = $stmt->get_result()->fetch_assoc()['count'];
            $stmt->close();
            
            // Get employee count
            $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 3");
            $stmt->execute();
            $employeeCount = $stmt->get_result()->fetch_assoc()['count'];
            $stmt->close();
            
            // Get inactive count
            $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE status_id != 1");
            $stmt->execute();
            $inactiveCount = $stmt->get_result()->fetch_assoc()['count'];
            $stmt->close();
            
            $data = [
                'admin_count' => (int)$adminCount,
                'supervisor_count' => (int)$supervisorCount,
                'employee_count' => (int)$employeeCount,
                'inactive_count' => (int)$inactiveCount,
                'cpu_usage' => rand(15, 85),
                'memory_usage' => rand(25, 75),
                'disk_usage' => rand(30, 60),
                'network_load' => rand(10, 40)
            ];
        } catch (Exception $e) {
            $data = [
                'admin_count' => 0,
                'supervisor_count' => 0,
                'employee_count' => 0,
                'inactive_count' => 0,
                'cpu_usage' => 0,
                'memory_usage' => 0,
                'disk_usage' => 0,
                'network_load' => 0
            ];
        }
        break;
        
    case 'supervisor':
        $data = [
            'total_employees' => rand(38, 45),
            'total_tasks' => rand(220, 250),
            'avg_progress' => rand(50, 65),
            'need_attention' => rand(8, 15),
            'notifications' => rand(5, 12)
        ];
        break;
        
    case 'employee':
        $completed = rand(25, 35);
        $incomplete = rand(8, 15);
        $total = $completed + $incomplete;
        $progress = round(($completed / $total) * 100);
        
        $data = [
            'completed_tasks' => $completed,
            'incomplete_tasks' => $incomplete,
            'total_tasks' => $total,
            'progress_percent' => $progress,
            'notifications' => rand(2, 6)
        ];
        break;
}

echo json_encode(['success' => true, 'data' => $data]);
?>