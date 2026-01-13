<?php
header("Content-Type: application/json");

require_once 'connection.php';
require_once 'session_check.php';

// Check if user is logged in and is a supervisor
$user = checkUserSession([1, 2]); // Admin or Supervisor

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
    exit;
}

$taskId = (int)($input['task_id'] ?? 0);
$message = trim($input['message'] ?? '');
$recipient = $input['recipient'] ?? '';

if ($taskId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid task ID']);
    exit;
}

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Message cannot be empty']);
    exit;
}

if (empty($recipient)) {
    echo json_encode(['success' => false, 'message' => 'Recipient must be specified']);
    exit;
}

try {
    Database::setupConnection();
    $conn = Database::$connection;

    // Get task details to find the employee
    $taskQuery = $conn->prepare("SELECT assigned_to_user_id FROM tasks WHERE id = ?");
    $taskQuery->bind_param("i", $taskId);
    $taskQuery->execute();
    $taskResult = $taskQuery->get_result();

    if ($taskResult->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Task not found']);
        exit;
    }

    $task = $taskResult->fetch_assoc();
    $employeeId = $task['assigned_to_user_id'];

    // In this implementation, we'll use the support_messages table to store communications
    // between supervisor and employee regarding specific tasks
    $stmt = $conn->prepare("INSERT INTO support_messages (from_user_id, to_user_id, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $user['id'], $employeeId, $message);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Message sent successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to send message'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>