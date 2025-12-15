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
    
    // Get recent activities from various sources
    $activities = [];
    
    // Recent user registrations
    $stmt = $mysqli->prepare("
        SELECT u.first_name, u.last_name, u.created_at, 'User Registration' as activity, 'success' as icon_class
        FROM users u
        ORDER BY u.created_at DESC
        LIMIT 5
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $activities[] = [
            'user' => $row['first_name'] . ' ' . $row['last_name'],
            'activity' => $row['activity'],
            'icon_class' => $row['icon_class'],
            'timestamp' => $row['created_at']
        ];
    }
    
    // Recent task completions
    $stmt = $mysqli->prepare("
        SELECT u.first_name, u.last_name, t.title, t.updated_at, 'Task Completed' as activity, 'check-circle' as icon_class
        FROM tasks t
        JOIN task_assignments ta ON ta.task_id = t.id
        JOIN users u ON u.id = ta.user_id
        WHERE t.status = 'completed'
        ORDER BY t.updated_at DESC
        LIMIT 3
    ");
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $activities[] = [
            'user' => $row['first_name'] . ' ' . $row['last_name'],
            'activity' => $row['activity'],
            'icon_class' => $row['icon_class'],
            'timestamp' => $row['updated_at'],
            'details' => $row['title']
        ];
    }
    
    // Sort by timestamp descending
    usort($activities, function($a, $b) {
        return strtotime($b['timestamp']) - strtotime($a['timestamp']);
    });
    
    // Return top 8 activities
    $activities = array_slice($activities, 0, 8);
    
    echo json_encode([
        'success' => true,
        'data' => $activities
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>

