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
        $user = [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'] ?? '',
            'role_id' => $_SESSION['role_id'],
            'first_name' => $_SESSION['first_name'] ?? 'User',
            'last_name' => $_SESSION['last_name'] ?? '',
            'email' => $_SESSION['email'] ?? ''
        ];
    } else {
        // For non-AJAX requests, use the standard session check
        // Start output buffering to catch any redirects
        ob_start();
        
        require_once 'session_check.php';
        $user = checkUserSession(2); // Supervisor role required
        
        // Clean the output buffer if no redirect occurred
        ob_end_clean();
    }

    $mysqli = Database::$connection;
    
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    // Create table if it doesn't exist (using correct table name)
    $createTable = "CREATE TABLE IF NOT EXISTS competency_evaluations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        evaluation_month VARCHAR(7) NOT NULL,
        frugality INT NOT NULL CHECK (frugality BETWEEN 0 AND 20),
        productivity INT NOT NULL CHECK (productivity BETWEEN 0 AND 20),
        creativity INT NOT NULL CHECK (creativity BETWEEN 0 AND 20),
        responsibility INT NOT NULL CHECK (responsibility BETWEEN 0 AND 20),
        teamwork INT NOT NULL CHECK (teamwork BETWEEN 0 AND 20),
        evaluated_by INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user_month (user_id, evaluation_month),
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (evaluated_by) REFERENCES users(id)
    )";
    $mysqli->query($createTable);
    
    switch($action) {
        case 'get_user_evaluation':
            $userId = $_GET['user_id'] ?? 0;
            $month = $_GET['month'] ?? date('Y-m');
            
            $stmt = $mysqli->prepare("SELECT * FROM competency_evaluations WHERE user_id = ? AND evaluation_month = ?");
            $stmt->bind_param("is", $userId, $month);
            $stmt->execute();
            $result = $stmt->get_result();
            $evaluation = $result->fetch_assoc();
            $stmt->close();
            
            echo json_encode(['success' => true, 'data' => $evaluation]);
            break;
            
        case 'submit_evaluation':
            $userId = $_POST['employee_id'];
            $month = $_POST['month'];
            $frugality = $_POST['frugality'];
            $productivity = $_POST['productivity'];
            $creativity = $_POST['creativity'];
            $responsibility = $_POST['responsibility'];
            $teamwork = $_POST['teamwork'];
            $evaluatedBy = $_POST['evaluator_id'];
            
            // Calculate total and percentage
            $totalScore = $frugality + $productivity + $creativity + $responsibility + $teamwork;
            $percentage = ($totalScore / 100) * 100; // Out of 100 max possible points (5 * 20)
            
            $stmt = $mysqli->prepare("INSERT INTO competency_evaluations 
                      (user_id, evaluation_month, frugality, productivity, creativity, responsibility, teamwork, evaluated_by, created_at)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
                      ON DUPLICATE KEY UPDATE
                      frugality = ?, productivity = ?, creativity = ?,
                      responsibility = ?, teamwork = ?, evaluated_by = ?, updated_at = NOW()");
            $stmt->bind_param("issiiiiiiiiiiii", 
                $userId, $month, $frugality, $productivity, $creativity, $responsibility, $teamwork, $evaluatedBy,
                $frugality, $productivity, $creativity, $responsibility, $teamwork, $evaluatedBy);
            
            if ($stmt->execute()) {
                // Insert or update monthly progress percentage
                $comment = "Competency evaluation for month";
                $progressStmt = $mysqli->prepare("INSERT INTO monthly_progress_percentage 
                          (user_id, month_year, percentage, comment) 
                          VALUES (?, ?, ?, ?) 
                          ON DUPLICATE KEY UPDATE 
                          percentage = ?, comment = ?, updated_at = NOW()");
                $progressStmt->bind_param("isdsds", $userId, $month, $percentage, $comment, $percentage, $comment);
                $progressStmt->execute();
                $progressStmt->close();
                
                echo json_encode(['success' => true, 'message' => 'Evaluation saved successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to save evaluation']);
            }
            $stmt->close();
            break;
            
        case 'get_employees':
            $month = $_GET['month'] ?? date('Y-m');
            
            // Get employees who don't have evaluations for the selected month and are active
            $stmt = $mysqli->prepare("SELECT u.id, CONCAT(u.first_name, ' ', u.last_name) as name 
                                     FROM users u 
                                     LEFT JOIN competency_evaluations ce ON u.id = ce.user_id AND ce.evaluation_month = ? 
                                     WHERE u.role_id = 3 AND u.status_id = 1 AND ce.user_id IS NULL"); // Role 3 is for Field Officers, status_id = 1 for active users
            $stmt->bind_param("s", $month);
            $stmt->execute();
            $result = $stmt->get_result();
            $employees = [];
            while ($row = $result->fetch_assoc()) {
                $employees[] = $row;
            }
            $stmt->close();
            
            echo json_encode(['success' => true, 'employees' => $employees]);
            break;
            
        case 'get_evaluations':
            $month = $_GET['month'] ?? date('Y-m');
            
            $stmt = $mysqli->prepare("SELECT ce.*, CONCAT(u.first_name, ' ', u.last_name) as employee_name,
                                     (ce.frugality + ce.productivity + ce.creativity + ce.responsibility + ce.teamwork) as total_marks,
                                     ((ce.frugality + ce.productivity + ce.creativity + ce.responsibility + ce.teamwork) / 100 * 100) as percentage,
                                     ce.created_at as evaluation_date
                                     FROM competency_evaluations ce 
                                     JOIN users u ON ce.user_id = u.id 
                                     WHERE ce.evaluation_month = ?");
            $stmt->bind_param("s", $month);
            $stmt->execute();
            $result = $stmt->get_result();
            $evaluations = [];
            while ($row = $result->fetch_assoc()) {
                $evaluations[] = $row;
            }
            $stmt->close();
            
            echo json_encode(['success' => true, 'evaluations' => $evaluations]);
            break;
            
        case 'get_history':
            $userId = $_GET['user_id'] ?? 0;
            
            $stmt = $mysqli->prepare("SELECT evaluation_month, frugality, productivity, creativity, responsibility, teamwork,
                             (frugality + productivity + creativity + responsibility + teamwork) / 5 as average_score
                      FROM competency_evaluations 
                      WHERE user_id = ?
                      ORDER BY evaluation_month DESC
                      LIMIT 12");
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            $history = [];
            while ($row = $result->fetch_assoc()) {
                $history[] = $row;
            }
            $stmt->close();
            
            echo json_encode(['success' => true, 'data' => $history]);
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
    
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>