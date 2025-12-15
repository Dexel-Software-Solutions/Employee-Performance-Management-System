<?php
// Robust API guard: consistent JSON, error handling, and CORS for safety
ob_start();
ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

set_error_handler(function($severity, $message, $file, $line) {
    $dir = __DIR__ . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'logs';
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    @file_put_contents($dir . DIRECTORY_SEPARATOR . 'api_errors.log', date('Y-m-d H:i:s') . " | $message @ $file:$line\n", FILE_APPEND);
    if (!(error_reporting() & $severity)) { return; }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json');
    }
    $out = ['success'=>false,'message'=>'Server error'];
    echo json_encode($out);
    ob_end_clean();
    exit;
});

// Support chat API
// GET  action=list&username=...                   -> fetch thread (user <-> admin)
// GET  action=admin_inbox                         -> latest messages grouped per user, unread counts
// POST action=send  { from_username, message }    -> user -> admin
// POST action=send_admin { to_username, message } -> admin -> user
// POST action=mark_read { with_username }         -> mark admin's unread msgs from that user as read

Database::setupConnection();
$mysqli = Database::$connection;

$ensureSupportTable = function() use ($mysqli) {
    $sql = "CREATE TABLE IF NOT EXISTS support_messages (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        from_user_id BIGINT UNSIGNED NOT NULL,
        to_user_id BIGINT UNSIGNED NOT NULL,
        message TEXT NOT NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX (from_user_id),
        INDEX (to_user_id),
        CONSTRAINT fk_support_from FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_support_to   FOREIGN KEY (to_user_id)   REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";
    @$mysqli->query($sql);
};

$ensureSupportTable();

$ensureAdminUser = function() use ($mysqli) {
    $admin = $mysqli->query("SELECT id,username FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1")->fetch_assoc();
    if ($admin) { return $admin; }
    // Auto-create a minimal admin if none exists
    $username = 'admin@autogen.local';
    $email = $username;
    $passwordHash = password_hash(bin2hex(random_bytes(8)), PASSWORD_BCRYPT);
    $first = 'Auto'; $last = 'Admin';
    $nic = 'ADMIN' . time();
    $ministry = 'System'; $department = 'Administration';
    $whatsapp = ''; $other = null; $roleId = 1; $statusId = 1;
    $stmt = $mysqli->prepare("INSERT INTO users (role_id,status_id,username,email,password_hash,first_name,last_name,nic,ministry,department,whatsapp_number,other_number) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('iissssssssss', $roleId, $statusId, $username, $email, $passwordHash, $first, $last, $nic, $ministry, $department, $whatsapp, $other);
    if ($stmt->execute()) {
        $stmt->close();
        return ['id' => $stmt->insert_id, 'username' => $username];
    }
    $stmt->close();
    return null;
};

$functionEnsureUser = function($username) use ($mysqli) {
    // Try to find by username first
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($u) { return (int)$u['id']; }

    // Try to find by email equals username
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($u) { return (int)$u['id']; }

    // Auto-create minimal employee if not found (to avoid sender not found)
    $email = (strpos($username, '@') !== false) ? $username : ($username . '@autogen.local');
    $first = explode('@', $username)[0];
    $last = 'User';
    $nic = 'AUTO' . time() . sprintf('%04d', random_int(0, 9999));
    $ministry = 'Unknown';
    $department = 'Unknown';
    $whatsapp = '';
    $other = null;
    $statusId = 3; // pending
    $roleId = 3;   // employee
    $passwordHash = password_hash(bin2hex(random_bytes(8)), PASSWORD_BCRYPT);

    $stmt = $mysqli->prepare("INSERT INTO users (role_id,status_id,username,email,password_hash,first_name,last_name,nic,ministry,department,whatsapp_number,other_number) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param('iissssssssss', $roleId, $statusId, $username, $email, $passwordHash, $first, $last, $nic, $ministry, $department, $whatsapp, $other);
    if (!$stmt->execute()) {
        $stmt->close();
        return null;
    }
    $newId = $stmt->insert_id;
    $stmt->close();
    return (int)$newId;
};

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
if ($method === 'GET') {
    $action = $_GET['action'] ?? 'list';
    if ($action === 'admin_inbox') {
        // find admin
        $admin = $mysqli->query("SELECT id,username FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1")->fetch_assoc();
        if (!$admin) { $admin = $ensureAdminUser(); }
        if (!$admin) { sendJsonResponse(['success'=>true,'threads'=>[]]); }

        // For each user who sent at least one msg to admin, get last msg and unread count
        $sql = "SELECT fu.username AS username,
                       SUM(CASE WHEN sm.to_user_id=? AND sm.is_read=0 THEN 1 ELSE 0 END) AS unread_count,
                       MAX(sm.created_at) AS last_time,
                       SUBSTRING_INDEX(MAX(CONCAT(sm.created_at,'\t',sm.message)), '\t', -1) AS last_message
                FROM support_messages sm
                JOIN users fu ON fu.id = sm.from_user_id
                WHERE sm.from_user_id <> ? AND (sm.from_user_id = fu.id OR sm.to_user_id = fu.id) AND (sm.from_user_id = fu.id)
                  AND (sm.from_user_id <> sm.to_user_id) 
                GROUP BY fu.username
                ORDER BY last_time DESC";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ii', $admin['id'], $admin['id']);
        $stmt->execute();
        $rs = $stmt->get_result();
        $threads = [];
        while ($row = $rs->fetch_assoc()) {
            $threads[] = [
                'username' => $row['username'],
                'unread' => (int)($row['unread_count'] ?? 0),
                'last_message' => (string)($row['last_message'] ?? ''),
                'last_time' => (string)($row['last_time'] ?? '')
            ];
        }
        $stmt->close();
        sendJsonResponse(['success'=>true,'threads'=>$threads]);
    }

    if ($action !== 'list') { sendJsonResponse(['success'=>false,'message'=>'Unknown action'],400); }
    $username = trim((string)($_GET['username'] ?? ''));
    if ($username === '') { sendJsonResponse(['success'=>false,'message'=>'username required'],400); }

    // find admin user id (first active admin)
    $admin = $mysqli->query("SELECT id,username FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1")->fetch_assoc();
    if (!$admin) {
        $admin = $ensureAdminUser();
        // Be tolerant: return empty list instead of error
        sendJsonResponse(['success'=>true,'messages'=>[]]);
    }

    $stmt = $mysqli->prepare("SELECT sm.id, sm.from_user_id, sm.to_user_id, sm.message, sm.created_at,
                                     fu.username AS from_username, tu.username AS to_username
                              FROM support_messages sm
                              LEFT JOIN users fu ON fu.id=sm.from_user_id
                              LEFT JOIN users tu ON tu.id=sm.to_user_id
                              WHERE (fu.username=? AND tu.username=?) OR (fu.username=? AND tu.username=?)
                              ORDER BY sm.created_at ASC, sm.id ASC");
    $stmt->bind_param('ssss', $username, $admin['username'], $admin['username'], $username);
    $stmt->execute();
    $rs = $stmt->get_result();
    $rows = [];
    while ($row = $rs->fetch_assoc()) {
        $rows[] = [
            'id' => (int)$row['id'],
            'from_username' => $row['from_username'],
            'to_username' => $row['to_username'],
            'message' => $row['message'],
            'created_at' => $row['created_at']
        ];
    }
    $stmt->close();
    sendJsonResponse(['success'=>true,'messages'=>$rows]);
}

if ($method === 'POST') {
    $payload = readPayload();
    $payload = readPayload();
    $action = $payload['action'] ?? '';

    if ($action === 'send') {
        $fromUsername = trim((string)($payload['from_username'] ?? ''));
        $message = trim((string)($payload['message'] ?? ''));
        if ($fromUsername === '' || $message === '') { sendJsonResponse(['success'=>false,'message'=>'missing fields'],400); }

        // Resolve or auto-create sender
        $fromId = $functionEnsureUser($fromUsername);
        if (!$fromId) { sendJsonResponse(['success'=>false,'message'=>'sender not found'],404); }

        $admin = $mysqli->query("SELECT id FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1")->fetch_assoc();
        if (!$admin) { $admin = $ensureAdminUser(); }
        if (!$admin) { sendJsonResponse(['success'=>false,'message'=>'no admin found'],500); }
        $adminId = (int)$admin['id'];

        $stmt = $mysqli->prepare("INSERT INTO support_messages (from_user_id, to_user_id, message, is_read) VALUES (?,?,?,0)");
        $stmt->bind_param('iis', $fromId, $adminId, $message);
        $stmt->execute();
        $stmt->close();
        sendJsonResponse(['success'=>true]);
    }

    if ($action === 'send_admin') {
        $toUsername = trim((string)($payload['to_username'] ?? ''));
        $message = trim((string)($payload['message'] ?? ''));
        if ($toUsername === '' || $message === '') { sendJsonResponse(['success'=>false,'message'=>'missing fields'],400); }

        $admin = $mysqli->query("SELECT id FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1")->fetch_assoc();
        if (!$admin) { $admin = $ensureAdminUser(); }
        if (!$admin) { sendJsonResponse(['success'=>false,'message'=>'no admin found'],500); }
        $adminId = (int)$admin['id'];

        $toId = $functionEnsureUser($toUsername);
        if (!$toId) { sendJsonResponse(['success'=>false,'message'=>'recipient not found'],404); }

        $stmt = $mysqli->prepare("INSERT INTO support_messages (from_user_id, to_user_id, message, is_read) VALUES (?,?,?,0)");
        $stmt->bind_param('iis', $adminId, $toId, $message);
        $stmt->execute();
        $stmt->close();
        sendJsonResponse(['success'=>true]);
    }

    if ($action === 'mark_read') {
        $withUsername = trim((string)($payload['with_username'] ?? ''));
        if ($withUsername === '') { sendJsonResponse(['success'=>false,'message'=>'with_username required'],400); }
        $admin = $mysqli->query("SELECT id FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1")->fetch_assoc();
        if (!$admin) { $admin = $ensureAdminUser(); }
        if (!$admin) { sendJsonResponse(['success'=>true]); }
        $adminId = (int)$admin['id'];
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param('s', $withUsername);
        $stmt->execute();
        $u = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($u) {
            $userId = (int)$u['id'];
            $stmt = $mysqli->prepare("UPDATE support_messages SET is_read=1 WHERE to_user_id=? AND from_user_id=? AND is_read=0");
            $stmt->bind_param('ii', $adminId, $userId);
            $stmt->execute();
            $stmt->close();
        }
        sendJsonResponse(['success'=>true]);
    }

    sendJsonResponse(['success'=>false,'message'=>'Unknown action'],400);
}

sendJsonResponse(['success'=>false,'message'=>'Method not allowed'],405);

?>



