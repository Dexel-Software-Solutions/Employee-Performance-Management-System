<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession();
    $action = $_GET['action'] ?? $_POST['action'] ?? '';
    
    Database::setupConnection();
    
    switch ($action) {
        case 'get_evaluations':
            $userId = $user['role_id'] == 3 ? $user['id'] : ($_GET['user_id'] ?? 0);
            $month = $_GET['month'] ?? date('Y-m');
            
            $query = "SELECT * FROM competency_evaluations 
                      WHERE user_id = $userId AND evaluation_month = '$month'";
            
            $result = Database::search($query);
            $evaluation = $result->fetch_assoc();
            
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
            
            $query = "INSERT INTO competency_evaluations 
                      (user_id, evaluation_month, frugality, productivity, creativity, responsibility, teamwork, evaluated_by, created_at)
                      VALUES ($userId, '$month', $frugality, $productivity, $creativity, $responsibility, $teamwork, {$user['id']}, NOW())
                      ON DUPLICATE KEY UPDATE
                      frugality = $frugality, productivity = $productivity, creativity = $creativity,
                      responsibility = $responsibility, teamwork = $teamwork, evaluated_by = {$user['id']}, updated_at = NOW()";
            
            Database::iud($query);
            
            echo json_encode(['success' => true, 'message' => 'Evaluation saved successfully']);
            break;
            
        case 'get_history':
            $userId = $user['role_id'] == 3 ? $user['id'] : ($_GET['user_id'] ?? 0);
            
            $query = "SELECT evaluation_month, frugality, productivity, creativity, responsibility, teamwork,
                             (frugality + productivity + creativity + responsibility + teamwork) / 5 as average_score
                      FROM competency_evaluations 
                      WHERE user_id = $userId
                      ORDER BY evaluation_month DESC
                      LIMIT 12";
            
            $result = Database::search($query);
            $history = [];
            while ($row = $result->fetch_assoc()) {
                $history[] = $row;
            }
            
            echo json_encode(['success' => true, 'data' => $history]);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>