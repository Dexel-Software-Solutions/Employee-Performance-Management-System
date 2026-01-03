<?php
require_once 'session_check.php';
require_once 'connection.php';

// Mock user session for testing
session_start();
$_SESSION['user'] = [
    'id' => 1,
    'username' => 'test_supervisor',
    'role_id' => 2  // Supervisor role
];

// Suppress errors to prevent HTML output that breaks JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

try {
    // Check if user is logged in and has supervisor role
    $user = checkUserSession(2); // Supervisor role required
    $user_id = $user['id'];

    Database::setupConnection();
    $conn = Database::$connection;

    // Test monthly progress query
    $currentMonth = date('Y-m');
    
    $stmt = $conn->prepare("
        SELECT 
            mpp.id,
            CONCAT(u.first_name, ' ', u.last_name) as name,
            mpp.month_year as month,
            mpp.percentage,
            mpp.comment,
            mpp.created_at
        FROM monthly_progress_percentage mpp
        JOIN users u ON mpp.user_id = u.id
        WHERE mpp.month_year = ? AND u.status_id = 1
        ORDER BY mpp.percentage DESC
    ");
    $stmt->bind_param('s', $currentMonth);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'data' => $data,
        'current_month' => $currentMonth,
        'count' => count($data),
        'message' => 'Query executed successfully'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>