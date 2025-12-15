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
    
    $method = $_SERVER['REQUEST_METHOD'];
    
    if ($method === 'GET') {
        // Get all notifications
        $notifications = [];
        
        // System notifications
        $stmt = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE verified_at IS NULL");
        $pendingVerifications = $stmt->fetch_assoc()['count'];
        
        if ($pendingVerifications > 0) {
            $notifications[] = [
                'id' => 1,
                'type' => 'warning',
                'title' => 'Pending Verifications',
                'message' => "$pendingVerifications user(s) pending verification",
                'count' => $pendingVerifications,
                'priority' => 'high',
                'action_required' => true
            ];
        }
        
        // Inactive users
        $stmt = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE status_id = 2");
        $inactiveUsers = $stmt->fetch_assoc()['count'];
        
        if ($inactiveUsers > 0) {
            $notifications[] = [
                'id' => 2,
                'type' => 'info',
                'title' => 'Inactive Users',
                'message' => "$inactiveUsers inactive user(s) detected",
                'count' => $inactiveUsers,
                'priority' => 'medium',
                'action_required' => false
            ];
        }
        
        // Pending task reviews
        $stmt = $mysqli->query("SELECT COUNT(*) as count FROM tasks WHERE status = 'submitted'");
        $pendingTasks = $stmt->fetch_assoc()['count'];
        
        if ($pendingTasks > 0) {
            $notifications[] = [
                'id' => 3,
                'type' => 'primary',
                'title' => 'Pending Task Reviews',
                'message' => "$pendingTasks task(s) awaiting review",
                'count' => $pendingTasks,
                'priority' => 'high',
                'action_required' => true
            ];
        }
        
        // System backup status
        $backupDir = __DIR__ . '/backups';
        $lastBackup = null;
        
        if (file_exists($backupDir)) {
            $files = glob($backupDir . '/backup_*.sql');
            if (!empty($files)) {
                $lastBackup = filemtime(max($files));
                $hoursSinceBackup = (time() - $lastBackup) / 3600;
                
                if ($hoursSinceBackup > 25) {
                    $notifications[] = [
                        'id' => 4,
                        'type' => 'warning',
                        'title' => 'Backup Overdue',
                        'message' => "Last backup was " . round($hoursSinceBackup, 1) . " hours ago",
                        'count' => 1,
                        'priority' => 'medium',
                        'action_required' => true
                    ];
                }
            }
        }
        
        $totalCount = array_sum(array_column($notifications, 'count'));
        
        echo json_encode([
            'success' => true,
            'data' => [
                'notifications' => $notifications,
                'total_count' => $totalCount,
                'unread_count' => $totalCount
            ]
        ]);
        
    } elseif ($method === 'POST') {
        // Mark notifications as read
        $data = json_decode(file_get_contents('php://input'), true);
        $notificationIds = $data['ids'] ?? [];
        
        // In a real application, you would update a notifications table
        // For now, we'll just return success
        
        echo json_encode([
            'success' => true,
            'message' => 'Notifications marked as read'
        ]);
        
    } elseif ($method === 'DELETE') {
        // Clear/delete notifications
        $notificationId = $_GET['id'] ?? null;
        
        if ($notificationId) {
            // Delete specific notification
            // In a real application, you would delete from database
            
            echo json_encode([
                'success' => true,
                'message' => 'Notification deleted'
            ]);
        } else {
            // Clear all notifications
            // In a real application, you would delete all from database
            
            echo json_encode([
                'success' => true,
                'message' => 'All notifications cleared'
            ]);
        }
        
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid method']);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>

