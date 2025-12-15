<?php
require_once 'connection.php';

session_start();

// Check if user is authenticated as supervisor
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized - Supervisor access required']);
    exit;
}

header('Content-Type: application/json');

$type = $_GET['type'] ?? 'progress';
$fromDate = $_GET['from_date'] ?? '';
$toDate = $_GET['to_date'] ?? '';

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    $data = [];
    
    if ($type === 'progress') {
        // Employee Progress Report with date filtering
        $query = "
            SELECT 
                CONCAT(u.first_name, ' ', u.last_name) as name,
                u.department,
                COUNT(DISTINCT ta.task_id) as total_tasks,
                SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed_tasks,
                SUM(CASE WHEN t.status IN ('draft', 'assigned', 'in_progress', 'submitted') THEN 1 ELSE 0 END) as pending_tasks,
                AVG(tr.rating_out_of_10) as avg_rating
            FROM users u
            JOIN task_assignments ta ON ta.user_id = u.id
            JOIN tasks t ON t.id = ta.task_id
            LEFT JOIN task_reviews tr ON tr.task_id = t.id
            WHERE u.role_id = 3
        ";
        
        $params = [];
        $types = '';
        
        if (!empty($fromDate)) {
            $query .= " AND DATE(t.created_at) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        
        if (!empty($toDate)) {
            $query .= " AND DATE(t.created_at) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }
        
        $query .= " GROUP BY u.id, u.first_name, u.last_name, u.department";
        
        $stmt = $mysqli->prepare($query);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $total = (int)$row['total_tasks'];
            $completed = (int)$row['completed_tasks'];
            $pending = (int)$row['pending_tasks'];
            $progress = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
            $avgRating = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
            
            // Determine status based on progress
            $status = 'Good';
            if ($progress >= 80) $status = 'Excellent';
            elseif ($progress >= 60) $status = 'Good';
            elseif ($progress >= 40) $status = 'Average';
            else $status = 'Needs Improvement';
            
            $data[] = [
                'name' => $row['name'],
                'department' => $row['department'],
                'total_tasks' => $total,
                'completed_tasks' => $completed,
                'pending_tasks' => $pending,
                'avg_rating' => $avgRating,
                'progress' => $progress,
                'status' => $status
            ];
        }
        $stmt->close();
    }
    
    echo json_encode(['success' => true, 'data' => $data]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>