<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession();
    $action = $_GET['action'] ?? '';
    
    Database::setupConnection();
    
    switch ($action) {
        case 'pending_review':
            if ($user['role_id'] != 2) throw new Exception('Access denied');
            
            $query = "SELECT t.id, t.title, t.description, t.status, t.created_at, t.evidence_file,
                             u.first_name, u.last_name, k.category_name
                      FROM tasks t
                      JOIN users u ON t.assigned_to_user_id = u.id
                      JOIN kpi_categories k ON t.kpi_category_id = k.id
                      WHERE t.status = 'pending_approval'
                      ORDER BY t.created_at DESC";
            
            $result = Database::search($query);
            $tasks = [];
            while ($row = $result->fetch_assoc()) {
                $tasks[] = $row;
            }
            
            echo json_encode(['success' => true, 'data' => $tasks]);
            break;
            
        case 'employee_tasks':
            if ($user['role_id'] != 3) throw new Exception('Access denied');
            
            $query = "SELECT t.id, t.title, t.description, t.status, t.created_at, t.evidence_file,
                             k.category_name, t.rating
                      FROM tasks t
                      JOIN kpi_categories k ON t.kpi_category_id = k.id
                      WHERE t.assigned_to_user_id = {$user['id']}
                      ORDER BY t.created_at DESC";
            
            $result = Database::search($query);
            $tasks = [];
            while ($row = $result->fetch_assoc()) {
                $tasks[] = $row;
            }
            
            echo json_encode(['success' => true, 'data' => $tasks]);
            break;
            
        case 'approve_task':
            if ($user['role_id'] != 2) throw new Exception('Access denied');
            
            $taskId = $_POST['task_id'] ?? 0;
            $rating = $_POST['rating'] ?? 0;
            
            $query = "UPDATE tasks SET status = 'completed', rating = $rating, reviewed_at = NOW() WHERE id = $taskId";
            Database::iud($query);
            
            echo json_encode(['success' => true, 'message' => 'Task approved successfully']);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>