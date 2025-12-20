<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

// Admin registration endpoint: expects JSON payload with user fields

$data = readJsonInput();

$required = ['first_name','last_name','nic','email','ministry','department','whatsapp_number','other_number','role_id','status_id','username','password'];
foreach ($required as $key) {
    if (!isset($data[$key]) || trim((string)$data[$key]) === '') {
        sendJsonResponse(['success' => false, 'message' => 'Missing field: ' . $key], 400);
    }
}

Database::setupConnection();
$mysqli = Database::$connection;

$passwordHash = password_hash((string)$data['password'], PASSWORD_BCRYPT);

$stmt = $mysqli->prepare("INSERT INTO users (role_id, status_id, username, email, password_hash, first_name, last_name, nic, ministry, department, whatsapp_number, other_number) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param(
    'iissssssssss',
    $data['role_id'],
    $data['status_id'],
    $data['username'],
    $data['email'],
    $passwordHash,
    $data['first_name'],
    $data['last_name'],
    $data['nic'],
    $data['ministry'],
    $data['department'],
    $data['whatsapp_number'],
    $data['other_number']
);

try {
    if ($stmt->execute()) {
        $stmt->close();
        sendJsonResponse(['success' => true, 'message' => 'User registered successfully']);
    } else {
        $error = $stmt->error;
        $stmt->close();
        sendJsonResponse(['success' => false, 'message' => 'Registration failed', 'error' => $error], 500);
    }
} catch (Throwable $e) {
    if (isset($stmt)) {
        $stmt->close();
    }
    sendJsonResponse(['success' => false, 'message' => 'Registration failed', 'error' => $e->getMessage()], 500);
}

?>


