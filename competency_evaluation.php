<?php
require_once 'connection.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    if ($mysqli->connect_error) {
        throw new Exception("Database connection failed: " . $mysqli->connect_error);
    }
    
    // Create table if it doesn't exist
    $createTable = "CREATE TABLE IF NOT EXISTS competence_evaluation (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id INT NOT NULL,
        evaluator_id INT NOT NULL DEFAULT 1,
        frugality INT DEFAULT 0,
        productivity INT DEFAULT 0,
        creativity INT DEFAULT 0,
        responsibility INT DEFAULT 0,
        teamwork INT DEFAULT 0,
        total_marks INT DEFAULT 0,
        evaluation_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $mysqli->query($createTable);
    
    switch($action) {
        case 'get_employees':
            $currentMonth = date('Y-m');
            
            // Get all employees first
            $query = "SELECT u.id, CONCAT(COALESCE(u.first_name, 'Employee'), ' ', COALESCE(u.last_name, u.id)) as name 
                     FROM users u 
                     WHERE u.role_id = 3
                     ORDER BY u.first_name";
            
            $result = $mysqli->query($query);
            $allEmployees = [];
            
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $allEmployees[] = $row;
                }
            }
            
            // Filter out already evaluated employees
            $employees = [];
            foreach ($allEmployees as $emp) {
                $checkQuery = "SELECT id FROM competence_evaluation 
                              WHERE employee_id = {$emp['id']} AND DATE_FORMAT(evaluation_date, '%Y-%m') = '$currentMonth'";
                $checkResult = $mysqli->query($checkQuery);
                
                if (!$checkResult || $checkResult->num_rows == 0) {
                    $employees[] = $emp;
                }
            }
            
            echo json_encode(['success' => true, 'employees' => $employees]);
            break;
            
        case 'submit_evaluation':
            $employeeId = $_POST['employee_id'] ?? '';
            $frugality = $_POST['frugality'] ?? 0;
            $productivity = $_POST['productivity'] ?? 0;
            $creativity = $_POST['creativity'] ?? 0;
            $responsibility = $_POST['responsibility'] ?? 0;
            $teamwork = $_POST['teamwork'] ?? 0;
            $evaluatorId = $_POST['evaluator_id'] ?? 1;
            
            if (!$employeeId) {
                echo json_encode(['success' => false, 'message' => 'Employee ID is required']);
                break;
            }
            
            $totalMarks = $frugality + $productivity + $creativity + $responsibility + $teamwork;
            
            // Check if already evaluated this month
            $currentMonth = date('Y-m');
            $checkQuery = "SELECT id FROM competence_evaluation 
                          WHERE employee_id = $employeeId AND DATE_FORMAT(evaluation_date, '%Y-%m') = '$currentMonth'";
            $checkResult = $mysqli->query($checkQuery);
            
            if ($checkResult && $checkResult->num_rows > 0) {
                echo json_encode(['success' => false, 'message' => 'Employee already evaluated this month']);
                break;
            }
            
            // Insert evaluation
            $insertQuery = "INSERT INTO competence_evaluation 
                           (employee_id, evaluator_id, frugality, productivity, creativity, responsibility, teamwork, total_marks, evaluation_date) 
                           VALUES ($employeeId, $evaluatorId, $frugality, $productivity, $creativity, $responsibility, $teamwork, $totalMarks, NOW())";
            
            if ($mysqli->query($insertQuery)) {
                echo json_encode(['success' => true, 'message' => 'Evaluation submitted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to submit evaluation: ' . $mysqli->error]);
            }
            break;
            
        case 'get_evaluations':
            $currentMonth = date('Y-m');
            $query = "SELECT ce.*, CONCAT(COALESCE(u.first_name, 'Employee'), ' ', COALESCE(u.last_name, u.id)) as employee_name
                     FROM competence_evaluation ce
                     LEFT JOIN users u ON ce.employee_id = u.id
                     WHERE DATE_FORMAT(ce.evaluation_date, '%Y-%m') = '$currentMonth'
                     ORDER BY ce.evaluation_date DESC";
            
            $result = $mysqli->query($query);
            $evaluations = [];
            
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $evaluations[] = $row;
                }
            }
            
            echo json_encode(['success' => true, 'evaluations' => $evaluations]);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>