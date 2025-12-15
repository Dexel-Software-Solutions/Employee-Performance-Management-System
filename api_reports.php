<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession();
    $type = $_GET['type'] ?? '';
    $startDate = $_GET['start_date'] ?? date('Y-m-01');
    $endDate = $_GET['end_date'] ?? date('Y-m-t');
    
    Database::setupConnection();
    
    switch ($type) {
        case 'employee_details':
            if ($user['role_id'] < 2) throw new Exception('Access denied');
            
            $query = "SELECT u.id, u.first_name, u.last_name, u.email, u.username,
                             COUNT(t.id) as total_tasks,
                             SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
                             AVG(t.rating) as avg_rating
                      FROM users u
                      LEFT JOIN tasks t ON u.id = t.assigned_to_user_id 
                      AND t.created_at BETWEEN '$startDate' AND '$endDate'
                      WHERE u.role_id = 3 AND u.status_id = 1
                      GROUP BY u.id
                      ORDER BY u.first_name";
            
            $result = Database::search($query);
            $employees = [];
            while ($row = $result->fetch_assoc()) {
                $employees[] = $row;
            }
            
            echo json_encode(['success' => true, 'data' => $employees]);
            break;
            
        case 'employee_progress':
            if ($user['role_id'] == 3) {
                $userId = $user['id'];
            } else {
                $userId = $_GET['user_id'] ?? 0;
            }
            
            $query = "SELECT DATE(t.created_at) as date,
                             COUNT(*) as tasks_created,
                             SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as tasks_completed,
                             AVG(t.rating) as avg_rating
                      FROM tasks t
                      WHERE t.assigned_to_user_id = $userId
                      AND t.created_at BETWEEN '$startDate' AND '$endDate'
                      GROUP BY DATE(t.created_at)
                      ORDER BY date";
            
            $result = Database::search($query);
            $progress = [];
            while ($row = $result->fetch_assoc()) {
                $progress[] = $row;
            }
            
            echo json_encode(['success' => true, 'data' => $progress]);
            break;
            
        case 'monthly_progress':
            $userId = $user['role_id'] == 3 ? $user['id'] : ($_GET['user_id'] ?? 0);
            
            $query = "SELECT MONTH(t.created_at) as month,
                             COUNT(*) as total_tasks,
                             SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed_tasks
                      FROM tasks t
                      WHERE t.assigned_to_user_id = $userId
                      AND YEAR(t.created_at) = YEAR(CURDATE())
                      GROUP BY MONTH(t.created_at)
                      ORDER BY month";
            
            $result = Database::search($query);
            $monthly = [];
            while ($row = $result->fetch_assoc()) {
                $monthly[] = $row;
            }
            
            echo json_encode(['success' => true, 'data' => $monthly]);
            break;
            
        default:
            throw new Exception('Invalid report type');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>