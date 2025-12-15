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
    
    $searchTerm = $_GET['search'] ?? '';
    
    $query = "
        SELECT 
            u.id,
            u.username,
            u.first_name,
            u.last_name,
            u.email,
            u.nic,
            u.ministry,
            u.department,
            u.whatsapp_number,
            u.other_number,
            u.created_at,
            u.updated_at,
            r.role_name,
            us.status_name
        FROM users u
        LEFT JOIN roles r ON u.role_id = r.id
        LEFT JOIN user_statuses us ON u.status_id = us.id
        ORDER BY u.created_at DESC
    ";
    
    $stmt = $mysqli->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $users = [];
    
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $stmt->close();
    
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