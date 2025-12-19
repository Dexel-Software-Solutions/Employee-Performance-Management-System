<?php
require_once 'session_check.php';
require_once 'connection.php';
require_once 'input_validation.php';

header('Content-Type: application/json');

try {
    // Check if user is logged in
    $user = checkUserSession(); // Any authenticated user
    
    $action = $_POST['action'] ?? '';
    $taskId = intval($_POST['task_id'] ?? 0);
    
    if (!$taskId || !$action) {
        throw new Exception('Missing required parameters');
    }
    
    Database::setupConnection();
    $conn = Database::$connection;
    
    // First, get the current task details
    $stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ?");
    $stmt->bind_param("i", $taskId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception('Task not found');
    }
    
    $task = $result->fetch_assoc();
    
    switch ($action) {
        case 'approve':
            // Only supervisors/admins can approve tasks
            if (!in_array($user['role_id'], [1, 2])) {
                throw new Exception('Insufficient permissions');
            }
            
            $stmt = $conn->prepare("UPDATE tasks SET status = 'approved' WHERE id = ?");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();
            
            echo json_encode(['success' => true, 'message' => 'Task approved successfully']);
            break;
            
        case 'reject':
            // Only supervisors/admins can reject tasks
            if (!in_array($user['role_id'], [1, 2])) {
                throw new Exception('Insufficient permissions');
            }
            
            $stmt = $conn->prepare("UPDATE tasks SET status = 'rejected' WHERE id = ?");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();
            
            echo json_encode(['success' => true, 'message' => 'Task rejected successfully']);
            break;
            
        case 'request_changes':
            // Only supervisors/admins can request changes
            if (!in_array($user['role_id'], [1, 2])) {
                throw new Exception('Insufficient permissions');
            }
            
            $comments = sanitizeInput($_POST['comments'] ?? '');
            
            // Update task status
            $stmt = $conn->prepare("UPDATE tasks SET status = 'pending_approval' WHERE id = ?");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();
            
            // Add review record with comments
            $stmt = $conn->prepare("INSERT INTO task_reviews (task_id, reviewer_user_id, comments, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->bind_param("iis", $taskId, $user['id'], $comments);
            $stmt->execute();
            
            echo json_encode(['success' => true, 'message' => 'Changes requested successfully']);
            break;
            
        case 'complete':
            // Only employees can complete their own tasks
            if ($user['role_id'] != 3 || $task['assigned_by_user_id'] != $user['id']) {
                throw new Exception('Insufficient permissions');
            }
            
            $stmt = $conn->prepare("UPDATE tasks SET status = 'completed', completed_date = NOW() WHERE id = ?");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();
            
            echo json_encode(['success' => true, 'message' => 'Task marked as completed']);
            break;
            
        case 'cancel':
            // Only the task creator or admins can cancel
            if ($user['role_id'] != 1 && $task['assigned_by_user_id'] != $user['id']) {
                throw new Exception('Insufficient permissions');
            }
            
            $stmt = $conn->prepare("UPDATE tasks SET status = 'cancelled' WHERE id = ?");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();
            
            echo json_encode(['success' => true, 'message' => 'Task cancelled successfully']);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>