<?php
// Suppress errors to prevent HTML output that breaks JSON
error_reporting(0);
ini_set('display_errors', 0);

require_once 'connection.php';

header('Content-Type: application/json');

try {
    // Check if this is an AJAX request (API call)
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        // For AJAX requests, check session manually to avoid redirect
        // Only start session if it's not already active
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
            echo json_encode([
                'success' => false,
                'message' => 'Authentication required'
            ]);
            exit;
        }
        
        // If session is valid, continue with the API logic
        $user_id = $_SESSION['user_id'];
    } else {
        // For non-AJAX requests, use the standard session check
        // Start output buffering to catch any redirects
        ob_start();
        
        require_once 'session_check.php';
        $user = checkUserSession(2); // Supervisor role required
        $user_id = $user['id'];
        
        // Clean the output buffer if no redirect occurred
        ob_end_clean();
    }

    Database::setupConnection();
    $conn = Database::$connection;

    $action = $_GET['action'] ?? '';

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
                WHERE mpp.month_year = ? AND u.status_id = 1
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
            
        case 'yearly_progress':
            // For yearly progress, we'll aggregate monthly data for the current year
            $currentYear = date('Y');
            
            $stmt = $conn->prepare("
                SELECT 
                    u.id,
                    CONCAT(u.first_name, ' ', u.last_name) as name,
                    ? as year,
                    AVG(mpp.percentage) as percentage,
                    'Yearly average of monthly progress' as comment
                FROM users u
                LEFT JOIN monthly_progress_percentage mpp ON u.id = mpp.user_id 
                    AND mpp.month_year LIKE ?
                WHERE u.role_id = 3 AND u.status_id = 1 -- Field Officers, active users only
                GROUP BY u.id
                ORDER BY percentage DESC
            ");
            $yearPattern = $currentYear . '-%';
            $stmt->bind_param("ss", $currentYear, $yearPattern);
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
            throw new Exception('Invalid action');
    }

} catch (Exception $e) {
    // Check if output buffer contains redirect content
    $buffer_content = ob_get_contents();
    ob_end_clean();
    
    // If there's content in buffer, it's likely the redirect script
    if (!empty($buffer_content)) {
        // Return proper JSON error instead of redirect
        echo json_encode([
            'success' => false,
            'message' => 'Authentication required'
        ]);
        exit;
    }
    
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>