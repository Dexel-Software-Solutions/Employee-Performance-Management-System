<?php
session_start();
require_once 'session_check.php';
require_once 'connection.php';

// Check if user is logged in and get user data
$user = checkUserSession(2); // Supervisor role required
$user_id = $user['id'];

// Get evidence ID from URL parameter
$evidence_id = isset($_GET['evidence_id']) ? intval($_GET['evidence_id']) : 0;

if ($evidence_id <= 0) {
    die("Invalid evidence ID");
}

// Database connection
Database::setupConnection();
$conn = Database::$connection;

// Fetch evidence details and verify supervisor has permission to access
$stmt = $conn->prepare("
    SELECT te.id, te.file_name, te.file_path, te.uploaded_at, t.id as task_id, t.title as task_title
    FROM task_evidence te 
    JOIN tasks t ON te.task_id = t.id 
    WHERE te.id = ?
");

$stmt->bind_param("i", $evidence_id);
$stmt->execute();
$result = $stmt->get_result();
$evidence = $result->fetch_assoc();
$stmt->close();

if (!$evidence) {
    die("Evidence not found or access denied");
}

// Check if file exists
if (!file_exists($evidence['file_path'])) {
    die("File not found on server");
}

// Get file extension to determine content type
$fileExtension = strtolower(pathinfo($evidence['file_name'], PATHINFO_EXTENSION));
$contentTypes = [
    'pdf' => 'application/pdf',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
];

$contentType = isset($contentTypes[$fileExtension]) ? $contentTypes[$fileExtension] : 'application/octet-stream';

// Set headers for file download
header('Content-Type: ' . $contentType);
header('Content-Disposition: attachment; filename="' . basename($evidence['file_name']) . '"');
header('Content-Length: ' . filesize($evidence['file_path']));
header('Cache-Control: private, max-age=0'); // No cache

// Output the file
readfile($evidence['file_path']);
exit;
?>