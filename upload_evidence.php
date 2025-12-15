<?php
require_once 'connection.php';
header('Content-Type: application/json');

$taskId = $_POST['task_id'] ?? '';
$description = $_POST['description'] ?? 'Sample evidence';

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    // Insert evidence record
    $query = "INSERT INTO task_evidence (task_id, evidence_file, evidence_description, submitted_at) 
              VALUES (?, 'sample_file.pdf', ?, NOW())";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("is", $taskId, $description);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Evidence uploaded successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to upload evidence']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>