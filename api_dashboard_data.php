<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession();
    $role = $user['role_id'];
    
    Database::setupConnection();
    
    if ($role == 1) { // Admin
        $adminCount = Database::search("SELECT COUNT(*) as count FROM users WHERE role_id = 1 AND status_id = 1")->fetch_assoc()['count'];
        $supervisorCount = Database::search("SELECT COUNT(*) as count FROM users WHERE role_id = 2 AND status_id = 1")->fetch_assoc()['count'];
        $fieldOfficerCount = Database::search("SELECT COUNT(*) as count FROM users WHERE role_id = 3 AND status_id = 1")->fetch_assoc()['count'];
        $inactiveCount = Database::search("SELECT COUNT(*) as count FROM users WHERE status_id = 0")->fetch_assoc()['count'];
        
        echo json_encode([
            'success' => true,
            'data' => [
                'admin_count' => $adminCount,
                'supervisor_count' => $supervisorCount,
                'field_officer_count' => $fieldOfficerCount,
                'inactive_count' => $inactiveCount,
                'user_email' => $user['email']
            ]
        ]);
        
    } elseif ($role == 2) { // Supervisor
        $fieldOfficerCount = Database::search("SELECT COUNT(*) as count FROM users WHERE role_id = 3 AND status_id = 1")->fetch_assoc()['count'];
        $totalTasks = Database::search("SELECT COUNT(*) as count FROM tasks")->fetch_assoc()['count'];
        $pendingTasks = Database::search("SELECT COUNT(*) as count FROM tasks WHERE status = 'pending_approval'")->fetch_assoc()['count'];
        
        echo json_encode([
            'success' => true,
            'data' => [
                'total_field_officers' => $fieldOfficerCount,
                'total_tasks' => $totalTasks,
                'avg_progress' => rand(50, 85),
                'need_attention' => $pendingTasks,
                'notifications' => rand(5, 15)
            ]
        ]);
        
    } elseif ($role == 3) { // Field Officer
        // Use prepared statements to prevent SQL injection
        Database::setupConnection();
        $mysqli = Database::$connection;
        
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks WHERE assigned_to_user_id = ? AND status = 'completed'");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $completedTasks = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks WHERE assigned_to_user_id = ? AND status = 'in_progress'");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $inProgressTasks = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        $totalTasks = $completedTasks + $inProgressTasks;
        
        echo json_encode([
            'success' => true,
            'data' => [
                'completed_tasks' => $completedTasks,
                'incomplete_tasks' => $inProgressTasks,
                'total_tasks' => $totalTasks,
                'progress_percent' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0,
                'notifications' => rand(2, 8)
            ]
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>