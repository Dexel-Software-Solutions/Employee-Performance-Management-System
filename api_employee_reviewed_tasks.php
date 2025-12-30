<?php
require_once 'session_check.php';
require_once 'connection.php';

try {
    // Check if user is logged in
    $user = checkUserSession(3); // Field Officer role required
    $user_id = $user['id'];

    Database::setupConnection();
    $conn = Database::$connection;

    // Fetch reviewed tasks with ratings and messages
    $stmt = $conn->prepare("
        SELECT 
            t.id,
            t.title,
            k.category_key,
            tr.rating,
            tr.comments as message,
            tr.created_at as reviewed_at
        FROM task_reviews tr
        JOIN tasks t ON tr.task_id = t.id
        JOIN kpi_categories k ON t.kpi_category_id = k.id
        WHERE t.assigned_by_user_id = ?
        ORDER BY tr.created_at DESC
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $tasks = [];
    while ($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }

    $stmt->close();

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'tasks' => $tasks
    ]);

} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>