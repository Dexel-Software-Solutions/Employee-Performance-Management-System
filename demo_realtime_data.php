<?php
// Demo real-time data without database
header('Content-Type: application/json');

$type = $_GET['type'] ?? 'admin';

$data = [];

switch($type) {
    case 'admin':
        $data = [
            'admin_count' => rand(1, 5),
            'supervisor_count' => rand(5, 15),
            'employee_count' => rand(20, 50),
            'inactive_count' => rand(0, 5),
            'cpu_usage' => rand(15, 85),
            'memory_usage' => rand(25, 75),
            'disk_usage' => rand(30, 60),
            'network_load' => rand(10, 40)
        ];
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
        
    default:
        $data = ['error' => 'Invalid type'];
}

echo json_encode(['success' => true, 'data' => $data]);
?>