<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';
require_once __DIR__ . '/session_check.php';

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

// Check user session for employee
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];

if ($method === 'GET') {
    if ($action === 'list_reviewed') {
        // Get reviewed tasks for the current employee
        $stmt = $mysqli->prepare("
            SELECT 
                t.id,
                t.title,
                k.category_key,
                tr.rating,
                tr.comments,
                tr.created_at
            FROM tasks t 
            JOIN task_reviews tr ON t.id = tr.task_id 
            JOIN kpi_categories k ON t.kpi_category_id = k.id
            WHERE t.assigned_by_user_id = ?
            ORDER BY tr.created_at DESC
        ");
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $rs = $stmt->get_result();
        $rows = $rs->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        
        jsonOk(['tasks' => $rows]);
    }

    sendJsonResponse(['success' => false, 'message' => 'Unknown action'], 400);
}

sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
?>