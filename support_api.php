<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

Database::setupConnection();
$mysqli = Database::$connection;

$ensureSupportTable = function() use ($mysqli) {
    $sql = "CREATE TABLE IF NOT EXISTS support_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        from_user_id INT NOT NULL,
        to_user_id INT NOT NULL,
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
    $stmt = $mysqli->prepare("SELECT id,username FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();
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
        // Get user_id from GET parameter
        $userId = intval($_GET['user_id'] ?? 0);
        
        // Validate user_id
        if ($userId <= 0) {
            sendJsonResponse(['success'=>false,'message'=>'Invalid user ID'],400);
            return;
        }
        
        // Verify user exists and is admin
        $stmt = $mysqli->prepare("SELECT id,username FROM users WHERE id = ? AND role_id = 1 AND status_id IN (1,3)");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if (!$admin) { 
            sendJsonResponse(['success'=>false,'message'=>'Unauthorized access'],403);
            return;
        }

        // For each user who sent at least one msg to admin, get last msg and unread count
        $sql = "SELECT fu.username AS username,
                       SUM(CASE WHEN sm.to_user_id=? AND sm.is_read=0 THEN 1 ELSE 0 END) AS unread_count,
                       MAX(sm.created_at) AS last_time,
                       SUBSTRING_INDEX(MAX(CONCAT(sm.created_at,'\t',sm.message)), '\t', -1) AS last_message
                FROM support_messages sm
                JOIN users fu ON fu.id = sm.from_user_id
                WHERE sm.to_user_id = ? 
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
    $currentUser = trim((string)($_GET['current_user'] ?? ''));
    if ($username === '') { sendJsonResponse(['success'=>false,'message'=>'username required'],400); }

    // Check if we're in supervisor mode
    if ($currentUser !== '') {
        // Get current user details
        $stmt = $mysqli->prepare("SELECT id,username,role_id FROM users WHERE username=?");
        $stmt->bind_param('s', $currentUser);
        $stmt->execute();
        $currentUserData = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($currentUserData && $currentUserData['role_id'] == 2) { // Supervisor
            // Get the other user's ID
            $stmt = $mysqli->prepare("SELECT id,username FROM users WHERE username=?");
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $otherUser = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            
            if ($otherUser) {
                // Get messages between supervisor and the other user
                $stmt = $mysqli->prepare("SELECT sm.id, sm.from_user_id, sm.to_user_id, sm.message, sm.created_at,
                                                 fu.username AS from_username, tu.username AS to_username
                                          FROM support_messages sm
                                          LEFT JOIN users fu ON fu.id=sm.from_user_id
                                          LEFT JOIN users tu ON tu.id=sm.to_user_id
                                          WHERE (fu.id=? AND tu.id=?) OR (fu.id=? AND tu.id=?)
                                          ORDER BY sm.created_at ASC, sm.id ASC");
                $stmt->bind_param('iiii', $currentUserData['id'], $otherUser['id'], $otherUser['id'], $currentUserData['id']);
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
                return;
            }
        }
    }

    // Default behavior (admin messages)
    // find admin user id (first active admin)
    $stmt = $mysqli->prepare("SELECT id,username FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    $stmt->close();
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
    $action = $payload['action'] ?? '';

    if ($action === 'send') {
        $fromUsername = trim((string)($payload['from_username'] ?? ''));
        $message = trim((string)($payload['message'] ?? ''));
        if ($fromUsername === '' || $message === '') { sendJsonResponse(['success'=>false,'message'=>'missing fields'],400); }

        // Resolve or auto-create sender
        $fromId = $functionEnsureUser($fromUsername);
        if (!$fromId) { sendJsonResponse(['success'=>false,'message'=>'sender not found'],404); }

        // For employees, send to admin by default
        // For supervisors, we need to determine the recipient
        $stmt = $mysqli->prepare("SELECT role_id FROM users WHERE id = ?");
        $stmt->bind_param('i', $fromId);
        $stmt->execute();
        $sender = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($sender && $sender['role_id'] == 2) { // Supervisor
            // Supervisors send to admin by default
            $stmt = $mysqli->prepare("SELECT id FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1");
            $stmt->execute();
            $admin = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$admin) { $admin = $ensureAdminUser(); }
            if (!$admin) { sendJsonResponse(['success'=>false,'message'=>'no admin found'],500); }
            $toUserId = (int)$admin['id'];
        } else { // Employee or other roles
            // Send to admin by default
            $stmt = $mysqli->prepare("SELECT id FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1");
            $stmt->execute();
            $admin = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$admin) { $admin = $ensureAdminUser(); }
            if (!$admin) { sendJsonResponse(['success'=>false,'message'=>'no admin found'],500); }
            $toUserId = (int)$admin['id'];
        }

        $stmt = $mysqli->prepare("INSERT INTO support_messages (from_user_id, to_user_id, message, is_read) VALUES (?,?,?,0)");
        $stmt->bind_param('iis', $fromId, $toUserId, $message);
        $stmt->execute();
        $stmt->close();
        sendJsonResponse(['success'=>true]);
    }

    if ($action === 'send_admin') {
        $toUsername = trim((string)($payload['to_username'] ?? ''));
        $message = trim((string)($payload['message'] ?? ''));
        if ($toUsername === '' || $message === '') { sendJsonResponse(['success'=>false,'message'=>'missing fields'],400); }

        $stmt = $mysqli->prepare("SELECT id FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1");
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();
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

    if ($action === 'send_supervisor') {
        $fromUsername = trim((string)($payload['from_username'] ?? ''));
        $toUsername = trim((string)($payload['to_username'] ?? ''));
        $message = trim((string)($payload['message'] ?? ''));
        if ($fromUsername === '' || $toUsername === '' || $message === '') { sendJsonResponse(['success'=>false,'message'=>'missing fields'],400); }

        // Verify supervisor
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ? AND role_id = 2 AND status_id IN (1,3)");
        $stmt->bind_param('s', $fromUsername);
        $stmt->execute();
        $supervisor = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$supervisor) { sendJsonResponse(['success'=>false,'message'=>'unauthorized supervisor'],403); }
        $fromId = (int)$supervisor['id'];

        // Get recipient
        $toId = $functionEnsureUser($toUsername);
        if (!$toId) { sendJsonResponse(['success'=>false,'message'=>'recipient not found'],404); }

        $stmt = $mysqli->prepare("INSERT INTO support_messages (from_user_id, to_user_id, message, is_read) VALUES (?,?,?,0)");
        $stmt->bind_param('iis', $fromId, $toId, $message);
        $stmt->execute();
        $stmt->close();
        sendJsonResponse(['success'=>true]);
    }

    if ($action === 'mark_read') {
        $withUsername = trim((string)($payload['with_username'] ?? ''));
        if ($withUsername === '') { sendJsonResponse(['success'=>false,'message'=>'missing with_username'],400); }

        // Get the user who sent the request (from session or other mechanism)
        // For now, we'll assume it's the admin (existing behavior)
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
        $stmt->bind_param('s', $withUsername);
        $stmt->execute();
        $otherUser = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$otherUser) { sendJsonResponse(['success'=>false,'message'=>'user not found'],404); }

        $stmt = $mysqli->prepare("SELECT id FROM users WHERE role_id=1 AND status_id IN (1,3) ORDER BY id ASC LIMIT 1");
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$admin) { sendJsonResponse(['success'=>false,'message'=>'no admin found'],500); }

        // Mark messages as read
        $stmt = $mysqli->prepare("UPDATE support_messages SET is_read=1 WHERE ((from_user_id=? AND to_user_id=?) OR (from_user_id=? AND to_user_id=?)) AND is_read=0");
        $stmt->bind_param('iiii', $otherUser['id'], $admin['id'], $admin['id'], $otherUser['id']);
        $stmt->execute();
        $stmt->close();
        sendJsonResponse(['success'=>true]);
    }

    sendJsonResponse(['success'=>false,'message'=>'Unknown action'],400);
}

sendJsonResponse(['success'=>false,'message'=>'Method not allowed'],405);
?>