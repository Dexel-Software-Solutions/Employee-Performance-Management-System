<?php
require_once 'connection.php';

header('Content-Type: application/json');

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    $adminCount = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE role_id = 1")->fetch_assoc()['count'];
    $supervisorCount = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE role_id = 2")->fetch_assoc()['count'];
    $employeeCount = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE role_id = 3")->fetch_assoc()['count'];
    
    echo json_encode([
        'success' => true,
        'data' => [
            'admin_count' => $adminCount,
            'supervisor_count' => $supervisorCount,
            'employee_count' => $employeeCount
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>