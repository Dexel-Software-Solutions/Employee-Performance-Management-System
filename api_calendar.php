<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession();
    $month = $_GET['month'] ?? date('Y-m');
    $year = $_GET['year'] ?? date('Y');
    
    Database::setupConnection();
    
    // Get task deadlines and events for the calendar
    $query = "SELECT DATE(deadline) as date, COUNT(*) as task_count, 'task' as type
              FROM tasks 
              WHERE assigned_to_user_id = {$user['id']} 
              AND YEAR(deadline) = $year AND MONTH(deadline) = " . date('n', strtotime($month . '-01')) . "
              GROUP BY DATE(deadline)
              
              UNION ALL
              
              SELECT DATE(created_at) as date, COUNT(*) as event_count, 'created' as type
              FROM tasks 
              WHERE assigned_to_user_id = {$user['id']} 
              AND YEAR(created_at) = $year AND MONTH(created_at) = " . date('n', strtotime($month . '-01')) . "
              GROUP BY DATE(created_at)";
    
    $result = Database::search($query);
    $events = [];
    while ($row = $result->fetch_assoc()) {
        $events[] = $row;
    }
    
    // Get calendar structure
    $firstDay = date('w', strtotime($year . '-' . date('n', strtotime($month . '-01')) . '-01'));
    $daysInMonth = date('t', strtotime($month . '-01'));
    
    echo json_encode([
        'success' => true,
        'data' => [
            'events' => $events,
            'first_day' => $firstDay,
            'days_in_month' => $daysInMonth,
            'month_name' => date('F Y', strtotime($month . '-01'))
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>