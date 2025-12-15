<?php
require_once 'connection.php';

header('Content-Type: application/json');

try {
    // Get user ID from session or parameter
    $userId = $_GET['user_id'] ?? 0;
    
    if (!$userId) {
        throw new Exception('User ID is required');
    }
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    $notifications = [];
    
    // Get pending user verifications
    $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE verified_at IS NULL");
    $stmt->execute();
    $pendingVerifications = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    
    if ($pendingVerifications > 0) {
        $notifications[] = [
            'type' => 'warning',
            'message' => "$pendingVerifications user(s) pending verification",
            'count' => $pendingVerifications
        ];
    }
    
    // Get inactive users
    $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE status_id = 2");
    $stmt->execute();
    $inactiveUsers = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    
    if ($inactiveUsers > 0) {
        $notifications[] = [
            'type' => 'info',
            'message' => "$inactiveUsers inactive user(s)",
            'count' => $inactiveUsers
        ];
    }
    
    // Get pending task reviews
    $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks WHERE status = 'submitted'");
    $stmt->execute();
    $pendingTasks = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    
    if ($pendingTasks > 0) {
        $notifications[] = [
            'type' => 'primary',
            'message' => "$pendingTasks task(s) pending review",
            'count' => $pendingTasks
        ];
    }
    
    // Get recent support messages
    $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM support_messages WHERE is_read = 0 AND to_user_id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $unreadMessages = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    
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