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
    
    // Get activity data for the last 7 days
    $activityData = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        
        // Count user registrations on this date
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE DATE(created_at) = ?");
        $stmt->bind_param('s', $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $registrations = $result->fetch_assoc()['count'];
        
        // Count tasks created on this date
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks WHERE DATE(created_at) = ?");
        $stmt->bind_param('s', $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $tasks = $result->fetch_assoc()['count'];
        
        // Count task updates on this date
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM task_progress WHERE DATE(created_at) = ?");
        $stmt->bind_param('s', $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $progress = $result->fetch_assoc()['count'];
        
        $activityData[] = [
            'date' => $date,
            'registrations' => (int)$registrations,
            'tasks' => (int)$tasks,
            'progress_updates' => (int)$progress
        ];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $activityData
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>

