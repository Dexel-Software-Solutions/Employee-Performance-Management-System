<?php
// Test script to verify evidence viewing functionality
require_once 'connection.php';

echo "Testing Evidence Viewing Functionality\n";
echo "=====================================\n\n";

Database::setupConnection();
$conn = Database::$connection;

// Check if we have any evidence records
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM task_evidence");
$stmt->execute();
$count = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

echo "Total evidence records: " . $count . "\n";

if ($count > 0) {
    // Get sample evidence record
    $stmt = $conn->prepare("
        SELECT te.id, te.file_name, te.file_path, te.uploaded_at, 
               t.id as task_id, t.title as task_title,
               u.first_name, u.last_name
        FROM task_evidence te 
        JOIN tasks t ON te.task_id = t.id 
        JOIN users u ON t.assigned_by_user_id = u.id
        LIMIT 1
    ");
    $stmt->execute();
    $evidence = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    
    if ($evidence) {
        echo "\nSample Evidence Record:\n";
        echo "ID: " . $evidence['id'] . "\n";
        echo "File Name: " . $evidence['file_name'] . "\n";
        echo "File Path: " . $evidence['file_path'] . "\n";
        echo "Uploaded At: " . $evidence['uploaded_at'] . "\n";
        echo "Task ID: " . $evidence['task_id'] . "\n";
        echo "Task Title: " . $evidence['task_title'] . "\n";
        echo "Uploaded By: " . $evidence['first_name'] . " " . $evidence['last_name'] . "\n";
        echo "File Exists: " . (file_exists($evidence['file_path']) ? 'Yes' : 'No') . "\n";
        
        // Test file viewing URL
        $viewUrl = "view_evidence_file.php?evidence_id=" . $evidence['id'];
        echo "View URL: " . $viewUrl . "\n";
    }
} else {
    echo "No evidence records found in database.\n";
    echo "To test this functionality, you'll need to:\n";
    echo "1. Create an approved task\n";
    echo "2. Submit evidence for that task\n";
    echo "3. Then visit the employee tasks page and click 'View/Replace'\n";
}

echo "\nTest completed!\n";
?>