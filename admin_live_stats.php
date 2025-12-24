<?php
require_once 'connection.php';

header('Content-Type: application/json');

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Get admin count
    $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 1");
    $stmt->execute();
    $adminCount = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    
    // Get supervisor count
    $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 2");
    $stmt->execute();
    $supervisorCount = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    
    // Get employee count
    $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 3");
    $stmt->execute();
    $employeeCount = $stmt->get_result()->fetch_assoc()['count'];
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'data' => [
            'admin_count' => $adminCount,
            'supervisor_count' => $supervisorCount,
            'field_officer_count' => $employeeCount
        ]
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>