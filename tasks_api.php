<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

Database::setupConnection();
$mysqli = Database::$connection;

$method = $_SERVER['REQUEST_METHOD'];

// Accept JSON or form-encoded fallback
function readPayload() {
    $ct = isset($_SERVER['CONTENT_TYPE']) ? strtolower($_SERVER['CONTENT_TYPE']) : '';
    if (strpos($ct, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);
        return is_array($data) ? $data : [];
    }
    return $_POST ?: [];
}

$payload = readPayload();
$action = $payload['action'] ?? '';

if ($method === 'GET') {
    if ($action === 'list_submitted') {
        $stmt = $mysqli->prepare("SELECT t.id,t.title,t.description,t.created_at,u.username AS employee_username FROM tasks t JOIN task_assignments ta ON ta.task_id=t.id AND ta.role_at_assignment='employee' JOIN users u ON u.id=ta.user_id WHERE t.status IN ('submitted') ORDER BY t.created_at DESC");
        $stmt->execute();
        $rs = $stmt->get_result();
        $rows = $rs->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        jsonOk(['tasks'=>$rows]);
    }

    if ($action === 'list_approved') {
        $stmt = $mysqli->prepare("SELECT t.id,t.title,t.description,t.priority,t.due_date,t.updated_at FROM tasks t WHERE t.status IN ('assigned','reviewed','completed') ORDER BY t.updated_at DESC");
        $stmt->execute();
        $rs = $stmt->get_result();
        $rows = $rs->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        jsonOk(['tasks'=>$rows]);
    }

    sendJsonResponse(['success'=>false,'message'=>'Unknown action'],400);
}

if ($method === 'POST') {
    if ($action === 'approve') {
        $taskId = (int)($payload['task_id'] ?? 0);
        $supervisorUsername = trim((string)($payload['supervisor_username'] ?? ''));
        if ($taskId<=0 || $supervisorUsername==='') { sendJsonResponse(['success'=>false,'message'=>'task_id and supervisor_username required'],400); }

        // ensure supervisor exists and is assigned as supervisor (create assignment if missing)
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param('s', $supervisorUsername);
        $stmt->execute();
        $sup = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$sup) { sendJsonResponse(['success'=>false,'message'=>'supervisor not found'],404); }
        $supId = (int)$sup['id'];

        $stmt = $mysqli->prepare("INSERT IGNORE INTO task_assignments (task_id,user_id,role_at_assignment) VALUES (?,?, 'supervisor')");
        $stmt->bind_param('ii', $taskId, $supId);
        $stmt->execute();
        $stmt->close();

        // mark as assigned (approved)
        $stmt = $mysqli->prepare("UPDATE tasks SET status='assigned' WHERE id=?");
        $stmt->bind_param('i', $taskId);
        $stmt->execute();
        $stmt->close();
        jsonOk();
    }

    sendJsonResponse(['success'=>false,'message'=>'Unknown action'],400);
}

sendJsonResponse(['success'=>false,'message'=>'Method not allowed'],405);
?>