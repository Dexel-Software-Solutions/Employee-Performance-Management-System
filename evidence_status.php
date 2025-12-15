<?php
require_once 'connection.php';
header('Content-Type: application/json');

$taskId = $_GET['task_id'] ?? '';

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Check if task is approved and has evidence
    $query = "SELECT 
        t.status,
        COUNT(te.id) as has_evidence
        FROM tasks t
        LEFT JOIN task_evidence te ON t.id = te.task_id
        WHERE t.id = ?
        GROUP BY t.id";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $taskId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $isApproved = $row['status'] === 'approved';
        $hasEvidence = $row['has_evidence'] > 0;
        $canReview = $isApproved && $hasEvidence;
        
        echo json_encode([
            'success' => true,
            'is_approved' => $isApproved,
            'has_evidence' => $hasEvidence,
            'can_review' => $canReview
        ]);
    } else {
        echo json_encode([
            'success' => true,
            'is_approved' => false,
            'has_evidence' => false,
            'can_review' => false
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => true,
        'is_approved' => false,
        'has_evidence' => false,
        'can_review' => false
    ]);
}
?>