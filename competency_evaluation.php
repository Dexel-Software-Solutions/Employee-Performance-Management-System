<?php
require_once 'session_init.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Create table if it doesn't exist (using correct table name)
    $createTable = "CREATE TABLE IF NOT EXISTS competency_evaluations (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        evaluation_month VARCHAR(7) NOT NULL,
        frugality INT NOT NULL CHECK (frugality BETWEEN 1 AND 5),
        productivity INT NOT NULL CHECK (productivity BETWEEN 1 AND 5),
        creativity INT NOT NULL CHECK (creativity BETWEEN 1 AND 5),
        responsibility INT NOT NULL CHECK (responsibility BETWEEN 1 AND 5),
        teamwork INT NOT NULL CHECK (teamwork BETWEEN 1 AND 5),
        evaluated_by INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        UNIQUE KEY unique_user_month (user_id, evaluation_month),
        FOREIGN KEY (user_id) REFERENCES users(id),
        FOREIGN KEY (evaluated_by) REFERENCES users(id)
    )";
    $mysqli->query($createTable);
    
    switch($action) {
        case 'get_evaluations':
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
            
        case 'save_evaluation':
            $userId = $_POST['user_id'];
            $month = $_POST['month'];
            $frugality = $_POST['frugality'];
            $productivity = $_POST['productivity'];
            $creativity = $_POST['creativity'];
            $responsibility = $_POST['responsibility'];
            $teamwork = $_POST['teamwork'];
            $evaluatedBy = $_POST['evaluated_by'];
            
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
                echo json_encode(['success' => true, 'message' => 'Evaluation saved successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to save evaluation']);
            }
            $stmt->close();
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
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>