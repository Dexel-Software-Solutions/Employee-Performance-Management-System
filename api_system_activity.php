    // Check if monthly_progress table exists
    $tableCheck = $mysqli->query("SHOW TABLES LIKE 'monthly_progress'");
    
    if ($tableCheck && $tableCheck->num_rows > 0) {
        // Fetch recent activities from various sources including monthly progress
        $stmt = $mysqli->prepare("        SELECT 
            'fas fa-user-plus' as icon,
            'text-success' as color,
            CONCAT('New employee \"', u.first_name, ' ', u.last_name, '\" registered') as message,
            created_at as timestamp
        FROM users u 
        WHERE u.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND u.role_id = 3
        AND u.created_by = ?
        
        UNION ALL
        
        SELECT 
            'fas fa-tasks' as icon,
            'text-warning' as color,
            CONCAT('Task \"', t.title, '\" needs review') as message,
            t.created_at as timestamp
        FROM tasks t 
        WHERE t.status = 'pending_approval' 
        AND t.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        
        UNION ALL
        
        SELECT 
            'fas fa-check-circle' as icon,
            'text-info' as color,
            CONCAT('Task \"', t.title, '\" has been approved') as message,
            tr.created_at as timestamp
        FROM task_reviews tr
        JOIN tasks t ON tr.task_id = t.id
        WHERE tr.status = 'approved' 
        AND tr.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        
        UNION ALL
        
        SELECT 
            'fas fa-chart-line' as icon,
            'text-primary' as color,
            CONCAT('Monthly progress report for \"', u.first_name, ' ', u.last_name, '\" generated') as message,
            mp.created_at as timestamp
        FROM monthly_progress mp
        JOIN users u ON mp.user_id = u.id
        WHERE mp.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        
        ORDER BY timestamp DESC
        LIMIT 10
        ");
        $stmt->bind_param('i', $user['id']);
    } else {
        // Fetch recent activities without monthly progress
        $stmt = $mysqli->prepare("        SELECT 
            'fas fa-user-plus' as icon,
            'text-success' as color,
            CONCAT('New employee \"', u.first_name, ' ', u.last_name, '\" registered') as message,
            created_at as timestamp
        FROM users u 
        WHERE u.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND u.role_id = 3
        AND u.created_by = ?
        
        UNION ALL
        
        SELECT 
            'fas fa-tasks' as icon,
            'text-warning' as color,
            CONCAT('Task \"', t.title, '\" needs review') as message,
            t.created_at as timestamp
        FROM tasks t 
        WHERE t.status = 'pending_approval' 
        AND t.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        
        UNION ALL
        
        SELECT 
            'fas fa-check-circle' as icon,
            'text-info' as color,
            CONCAT('Task \"', t.title, '\" has been approved') as message,
            tr.created_at as timestamp
        FROM task_reviews tr
        JOIN tasks t ON tr.task_id = t.id
        WHERE tr.status = 'approved' 
        AND tr.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        
        ORDER BY timestamp DESC
        LIMIT 10
        ");
        $stmt->bind_param('i', $user['id']);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $activities = [];
    while ($row = $result->fetch_assoc()) {
        $activities[] = [
            'icon' => $row['icon'],
            'color' => $row['color'],
            'message' => $row['message'],
            'time' => formatDateTime($row['timestamp'])
        ];
    }
    
    echo json_encode([
        'success' => true,
        'activities' => $activities
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching system activity: ' . $e->getMessage()
    ]);
}

// Function to format datetime for display
function formatDateTime($dateString) {
    if (!$dateString) return '';
    
    $date = new DateTime($dateString);
    $now = new DateTime();
    
    $diff = $now->getTimestamp() - $date->getTimestamp();
    $diffHours = $diff / 3600;
    $diffDays = $diff / 86400;
    
    if ($diffDays >= 1) {
        return $date->format('M j, Y');
    } elseif ($diffHours >= 1) {
        $hours = floor($diffHours);
        return $hours . ' hour' . ($hours != 1 ? 's' : '') . ' ago';
    } else {
        $minutes = floor($diff / 60);
        return $minutes . ' minute' . ($minutes != 1 ? 's' : '') . ' ago';
    }
}