<?php
header("Content-Type: application/json");

require_once 'connection.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Parse the JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON input']);
    exit;
}

$taskId = (int)($input['task_id'] ?? 0);
$rating = (int)($input['rating'] ?? 0);
$comments = trim($input['comments'] ?? '');

if ($taskId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid task ID']);
    exit;
}

if ($rating < 1 || $rating > 10) {
    echo json_encode(['success' => false, 'message' => 'Rating must be between 1 and 10']);
    exit;
}

if (empty($comments)) {
    echo json_encode(['success' => false, 'message' => 'Comments cannot be empty']);
    exit;
}

try {
    Database::setupConnection();
    $conn = Database::$connection;

    // Check if task exists
    $checkTask = $conn->prepare("SELECT id, assigned_to_user_id FROM tasks WHERE id = ?");
    $checkTask->bind_param("i", $taskId);
    $checkTask->execute();
    $taskResult = $checkTask->get_result();

    if ($taskResult->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Task not found']);
        exit;
    }

    $task = $taskResult->fetch_assoc();
    $userId = $task['assigned_to_user_id'];

    // Check if a review already exists for this task
    $checkReview = $conn->prepare("SELECT id FROM task_reviews WHERE task_id = ?");
    $checkReview->bind_param("i", $taskId);
    $checkReview->execute();
    $reviewResult = $checkReview->get_result();

    if ($reviewResult->num_rows > 0) {
        // Update existing review
        $review = $reviewResult->fetch_assoc();
        $updateReview = $conn->prepare("UPDATE task_reviews SET rating = ?, comments = ?, reviewed_at = NOW() WHERE id = ?");
        $updateReview->bind_param("isi", $rating, $comments, $review['id']);
        $result = $updateReview->execute();
    } else {
        // Insert new review
        $insertReview = $conn->prepare("INSERT INTO task_reviews (task_id, user_id, rating, comments, reviewed_at) VALUES (?, ?, ?, ?, NOW())");
        $insertReview->bind_param("iiis", $taskId, $userId, $rating, $comments);
        $result = $insertReview->execute();
    }

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Rating and comment submitted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Failed to save rating and comment'
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>