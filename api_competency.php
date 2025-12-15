<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    switch ($action) {
        case 'get_evaluations':
            $userId = $user['role_id'] == 3 ? $user['id'] : ($_GET['user_id'] ?? 0);
            $month = $_GET['month'] ?? date('Y-m');
            
            $stmt = $mysqli->prepare("SELECT * FROM competency_evaluations 
                      WHERE user_id = ? AND evaluation_month = ?");
            $stmt->bind_param("is", $userId, $month);
            $stmt->execute();
            $result = $stmt->get_result();
            $evaluation = $result->fetch_assoc();
            $stmt->close();
            
            echo json_encode(['success' => true, 'data' => $evaluation]);
            break;
            
        case 'save_evaluation':
            if ($user['role_id'] != 2) throw new Exception('Access denied');
            
            $userId = $_POST['user_id'];
            $month = $_POST['month'];
            $frugality = $_POST['frugality'];
            $productivity = $_POST['productivity'];
            $creativity = $_POST['creativity'];
            $responsibility = $_POST['responsibility'];
            $teamwork = $_POST['teamwork'];
            
            $stmt = $mysqli->prepare("INSERT INTO competency_evaluations 
                      (user_id, evaluation_month, frugality, productivity, creativity, responsibility, teamwork, evaluated_by, created_at)
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
                      ON DUPLICATE KEY UPDATE
                      frugality = ?, productivity = ?, creativity = ?,
                      responsibility = ?, teamwork = ?, evaluated_by = ?, updated_at = NOW()");
            $stmt->bind_param("issiiiiiiiiiiii", 
                $userId, $month, $frugality, $productivity, $creativity, $responsibility, $teamwork, $user['id'],
                $frugality, $productivity, $creativity, $responsibility, $teamwork, $user['id']);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Evaluation saved successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to save evaluation']);
            }
            $stmt->close();
            break;
            
        case 'get_history':
            $userId = $user['role_id'] == 3 ? $user['id'] : ($_GET['user_id'] ?? 0);
            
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