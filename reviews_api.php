<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

// Reviews API
// submit: { task_id, supervisor_username, rating_out_of_10, comments }
// list_for_task: ?task_id=ID -> list reviews

Database::setupConnection();
$mysqli = Database::$connection;

$payload = $_SERVER['REQUEST_METHOD'] === 'POST' ? readJsonInput() : [];
$action = $payload['action'] ?? ($_GET['action'] ?? 'list_for_task');

if ($action === 'submit') {
    $taskId = (int)($payload['task_id'] ?? 0);
    $supUsername = trim((string)($payload['supervisor_username'] ?? ''));
    $rating = (int)($payload['rating_out_of_10'] ?? 0);
    $comments = trim((string)($payload['comments'] ?? ''));
    if ($taskId<=0 || $supUsername==='' || $rating<0 || $rating>10) {
        sendJsonResponse(['success'=>false,'message'=>'invalid data'],400);
    }

    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param('s', $supUsername);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$u) { sendJsonResponse(['success'=>false,'message'=>'supervisor not found'],404); }

    $supId = (int)$u['id'];
    $stmt = $mysqli->prepare("INSERT INTO task_reviews (task_id, reviewer_user_id, rating_out_of_10, comments) VALUES (?,?,?,?)");
    $stmt->bind_param('iiis', $taskId, $supId, $rating, $comments);
    $stmt->execute();
    $stmt->close();

    // mark task reviewed
    $stmt = $mysqli->prepare("UPDATE tasks SET status='reviewed' WHERE id=?");
    $stmt->bind_param('i', $taskId);
    $stmt->execute();
    $stmt->close();
    sendJsonResponse(['success'=>true]);
}

if ($action === 'list_for_task') {
    $taskId = (int)($_GET['task_id'] ?? 0);
    if ($taskId<=0) { sendJsonResponse(['success'=>false,'message'=>'task_id required'],400); }
    $stmt = $mysqli->prepare("SELECT tr.id,tr.rating_out_of_10,tr.comments,tr.created_at,u.username AS supervisor
            FROM task_reviews tr JOIN users u ON u.id=tr.reviewer_user_id
            WHERE tr.task_id=? ORDER BY tr.created_at DESC");
    $stmt->bind_param('i', $taskId);
    $stmt->execute();
    $rs = $stmt->get_result();
    $rows = $rs->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    sendJsonResponse(['success'=>true,'reviews'=>$rows]);
}

sendJsonResponse(['success'=>false,'message'=>'Unknown action'],400);

?>


