<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

// Accepts multipart/form-data or JSON with link/note
// Fields: task_id, username, evidence_type (file|link|note), file, path_or_url, description

Database::setupConnection();
$mysqli = Database::$connection;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task_id'])) {
    $taskId = (int)$_POST['task_id'];
    $username = trim((string)($_POST['username'] ?? ''));
    $type = $_POST['evidence_type'] ?? 'file';
    $description = trim((string)($_POST['description'] ?? ''));

    if ($taskId<=0 || $username==='') { sendJsonResponse(['success'=>false,'message'=>'task_id and username required'],400); }

    // resolve user
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$u) { sendJsonResponse(['success'=>false,'message'=>'user not found'],404); }
    $userId = (int)$u['id'];

    $path = null;
    if ($type === 'file' && isset($_FILES['file'])) {
        $uploadDir = __DIR__ . '/storage/evidence';
        @mkdir($uploadDir, 0777, true);
        $name = time() . '_' . basename($_FILES['file']['name']);
        $dest = $uploadDir . '/' . $name;
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
            sendJsonResponse(['success'=>false,'message'=>'upload failed'],500);
        }
        $path = 'storage/evidence/' . $name;
    } elseif ($type === 'link') {
        $path = trim((string)($_POST['path_or_url'] ?? ''));
    } else {
        $type = 'note';
        $path = null;
    }

    $stmt = $mysqli->prepare("INSERT INTO task_evidence (task_id,user_id,evidence_type,path_or_url,description) VALUES (?,?,?,?,?)");
    $stmt->bind_param('iisss', $taskId, $userId, $type, $path, $description);
    $stmt->execute();
    $stmt->close();

    sendJsonResponse(['success'=>true,'message'=>'evidence saved']);
}

// JSON mode
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === 0) {
    $data = readJsonInput();
    $_POST = $data; // reuse logic above if needed
}

sendJsonResponse(['success'=>false,'message'=>'Invalid request'],400);

?>


