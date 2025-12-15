<?php
require_once 'connection.php';

session_start();

// Check if user is authenticated as admin - support both session formats  
$userId = $_SESSION['user_id'] ?? $_SESSION['u']['id'] ?? null;
if (!$userId || ($_SESSION['role_id'] ?? $_SESSION['u']['role_id']) != 1) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json');

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    $notifications = [];
    
    // Count pending user verifications
    $stmt = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE verified_at IS NULL");
    $pendingVerifications = $stmt->fetch_assoc()['count'];
    if ($pendingVerifications > 0) {
        $notifications[] = [
            'type' => 'warning',
            'message' => "$pendingVerifications user(s) pending verification",
            'count' => $pendingVerifications
        ];
    }
    
    // Count inactive users
    $stmt = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE status_id = 2");
    $inactiveUsers = $stmt->fetch_assoc()['count'];
    if ($inactiveUsers > 0) {
        $notifications[] = [
            'type' => 'info',
            'message' => "$inactiveUsers inactive user(s)",
            'count' => $inactiveUsers
        ];
    }
    
    // Count tasks pending review
    $stmt = $mysqli->query("SELECT COUNT(*) as count FROM tasks WHERE status = 'submitted'");
    $pendingTasks = $stmt->fetch_assoc()['count'];
    if ($pendingTasks > 0) {
        $notifications[] = [
            'type' => 'primary',
            'message' => "$pendingTasks task(s) pending review",
            'count' => $pendingTasks
        ];
    }
    
    // Get recent support messages
    $stmt = $mysqli->query("
        SELECT COUNT(*) as count FROM support_messages 
        WHERE is_read = 0 AND to_user_id = " . (int)$userId
    );
    $unreadMessages = $stmt->fetch_assoc()['count'];
    if ($unreadMessages > 0) {
        $notifications[] = [
            'type' => 'success',
            'message' => "$unreadMessages unread support message(s)",
            'count' => $unreadMessages
        ];
    }
    
    $totalCount = array_sum(array_column($notifications, 'count'));
    
    echo json_encode([
        'success' => true,
        'data' => [
            'notifications' => $notifications,
            'total_count' => $totalCount
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>

