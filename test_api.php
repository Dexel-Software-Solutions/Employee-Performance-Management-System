<?php
require_once 'session_check.php';
require_once 'connection.php';

// Mock user session for testing
$_SESSION['user'] = [
    'id' => 1,
    'username' => 'test_supervisor',
    'role_id' => 2  // Supervisor role
];

Database::setupConnection();
$conn = Database::$connection;

$action = $_GET['action'] ?? 'monthly_progress';

switch($action) {
    case 'monthly_progress':
        // Get monthly progress data for all employees for the current month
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
            WHERE mpp.month_year = ?
            ORDER BY mpp.percentage DESC
        ");
        $stmt->bind_param("s", $currentMonth);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        $stmt->close();
        
        echo json_encode([
            'success' => true,
            'data' => $data
        ]);
        break;
        
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Invalid action: ' . $action
        ]);
}

?>