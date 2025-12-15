<?php
require_once 'connection.php';

session_start();

// Check if user is authenticated as admin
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
    
    $query = "
        SELECT 
            u.username,
            CONCAT(u.first_name, ' ', u.last_name) as name,
            u.email,
            r.role_name as role,
            CASE 
                WHEN us.status_key = 'active' THEN 'Active'
                WHEN us.status_key = 'inactive' THEN 'Inactive'
                ELSE 'Pending'
            END as status,
            DATE_FORMAT(u.created_at, '%Y-%m-%d %H:%i') as created
        FROM users u
        LEFT JOIN roles r ON u.role_id = r.id
        LEFT JOIN user_statuses us ON u.status_id = us.id
        ORDER BY u.created_at DESC
    ";
    
    $result = $mysqli->query($query);
    $users = [];
    
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'data' => $users
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>