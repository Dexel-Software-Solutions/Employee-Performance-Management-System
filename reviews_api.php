<?php
require_once 'session_check.php';
require_once 'connection.php';
require_once 'input_validation.php';

header('Content-Type: application/json');

try {
    // Check if user is logged in (Supervisor or Admin)
    $user = checkUserSession([1, 2]); // Admin or Supervisor role required
    $user_id = $user['id'];
    
    // Get action
    $action = $_POST['action'] ?? '';
    
    if (!$action) {
        throw new Exception('Missing action parameter');
    }
    
    Database::setupConnection();
    $conn = Database::$connection;
    
    switch ($action) {
        case 'submit_review':
            // Validate inputs
            $task_id = isset($_POST['task_id']) ? intval($_POST['task_id']) : 0;
            $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
            $comments = sanitizeInput($_POST['comments'] ?? '');
            
            if ($task_id <= 0) {
                throw new Exception('Invalid task ID');
            }
            
            if ($rating < 1 || $rating > 10) {
                throw new Exception('Rating must be between 1 and 10');
            }
            
            if (empty($comments)) {
                throw new Exception('Review comments are required');
            }
            
            // Check if task exists and is approved
            $stmt = $conn->prepare("SELECT id, assigned_to_user_id FROM tasks WHERE id = ? AND status = 'approved'");
            $stmt->bind_param("i", $task_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                throw new Exception('Task not found or not in approved status');
            }
            
            $task = $result->fetch_assoc();
            $stmt->close();
            
            // Verify that the supervisor is assigned to this task
            if ($task['assigned_to_user_id'] != $user_id && $user['role_id'] != 1) {
                throw new Exception('You are not authorized to review this task');
            }
            
            // Check if review already exists
            $stmt = $conn->prepare("SELECT id FROM task_reviews WHERE task_id = ?");
            $stmt->bind_param("i", $task_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                throw new Exception('A review already exists for this task');
            }
            $stmt->close();
            
            // Begin transaction
            $conn->begin_transaction();
            
            try {
                // Insert review
                $stmt = $conn->prepare("INSERT INTO task_reviews (task_id, reviewer_user_id, rating, comments, created_at) VALUES (?, ?, ?, ?, NOW())");
                $stmt->bind_param("iiis", $task_id, $user_id, $rating, $comments);
                $stmt->execute();
                $stmt->close();
                
                // Don't update task status - it should remain as 'approved'
                // The task status will be managed separately based on business requirements
                
                // Commit transaction
                $conn->commit();
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Review submitted successfully!'
                ]);
                
            } catch (Exception $e) {
                // Rollback transaction
                $conn->rollback();
                throw $e;
            }
            
            break;
            
        case 'get_reviews_summary':
            // Get reviews summary for a user
            $employee_id = isset($_POST['employee_id']) ? intval($_POST['employee_id']) : 0;
            
            if ($employee_id <= 0) {
                throw new Exception('Invalid employee ID');
            }
            
            // Get average rating and total reviews
            $stmt = $conn->prepare("SELECT AVG(tr.rating) as avg_rating, COUNT(tr.id) as total_reviews FROM task_reviews tr JOIN tasks t ON tr.task_id = t.id WHERE t.assigned_by_user_id = ?");
            $stmt->bind_param("i", $employee_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $summary = $result->fetch_assoc();
            $stmt->close();
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'avg_rating' => $summary['avg_rating'] ? round($summary['avg_rating'], 2) : 0,
                    'total_reviews' => $summary['total_reviews'] ?: 0
                ]
            ]);
            
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>