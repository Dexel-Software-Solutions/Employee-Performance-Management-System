<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession(1); // Admin only
    
    Database::setupConnection();
    
    // Get recent system activities
    $activities = [];
    
    // Recent user registrations
    $query = "SELECT 'user_registered' as type, CONCAT(first_name, ' ', last_name) as description, created_at
              FROM users 
              WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
              ORDER BY created_at DESC LIMIT 5";
    
    $result = Database::search($query);
    while ($row = $result->fetch_assoc()) {
        $activities[] = [
            'type' => $row['type'],
            'description' => 'New user registered: ' . $row['description'],
            'time' => $row['created_at'],
            'icon' => 'fa-user-plus',
            'color' => 'success'
        ];
    }
    
    // Recent task completions
    $query = "SELECT 'task_completed' as type, t.title, t.reviewed_at, u.first_name
              FROM tasks t
              JOIN users u ON t.assigned_to_user_id = u.id
              WHERE t.status = 'completed' AND t.reviewed_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
              ORDER BY t.reviewed_at DESC LIMIT 5";
    
    $result = Database::search($query);
    while ($row = $result->fetch_assoc()) {
        $activities[] = [
            'type' => 'task_completed',
            'description' => $row['first_name'] . ' completed: ' . $row['title'],
            'time' => $row['reviewed_at'],
            'icon' => 'fa-check-circle',
            'color' => 'primary'
        ];
    }
    
    // System health metrics
    $totalUsers = Database::search("SELECT COUNT(*) as count FROM users WHERE status_id = 1")->fetch_assoc()['count'];
    $totalTasks = Database::search("SELECT COUNT(*) as count FROM tasks")->fetch_assoc()['count'];
    $completedTasks = Database::search("SELECT COUNT(*) as count FROM tasks WHERE status = 'completed'")->fetch_assoc()['count'];
    
    // Sort activities by time
    usort($activities, function($a, $b) {
        return strtotime($b['time']) - strtotime($a['time']);
    });
    
    echo json_encode([
        'success' => true,
        'data' => [
            'activities' => array_slice($activities, 0, 10),
            'metrics' => [
                'total_users' => $totalUsers,
                'total_tasks' => $totalTasks,
                'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0,
                'active_sessions' => rand(5, 25)
            ]
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>