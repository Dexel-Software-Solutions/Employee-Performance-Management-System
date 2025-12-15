<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/auth_utils.php';

// Tasks API
// Actions (via GET action or POST JSON action):
// list_my (employee) -> tasks assigned to me grouped by status
// create (employee) -> create new task draft and assign to employee
// submit_for_approval (employee) -> move draft to submitted
// approve (supervisor) -> approve submitted -> status=assigned or reviewed
// list_pending (supervisor) -> submitted tasks with employee info
// list_approved (supervisor/employee) -> approved/assigned tasks

Database::setupConnection();
$mysqli = Database::$connection;

$payload = $_SERVER['REQUEST_METHOD'] === 'POST' ? readJsonInput() : [];
$action = $payload['action'] ?? ($_GET['action'] ?? 'list_my');

function jsonOk($data = []) { sendJsonResponse(['success' => true] + $data); }

if ($action === 'list_my') {
    $username = $_GET['username'] ?? '';
    if ($username === '') { sendJsonResponse(['success' => false, 'message' => 'username required'], 400); }

    $stmt = $mysqli->prepare("SELECT u.id FROM users u WHERE u.username=? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$user) { sendJsonResponse(['success'=>false,'message'=>'user not found'],404); }

    $userId = (int)$user['id'];
    $sql = "SELECT t.id,t.title,t.description,t.priority,t.due_date,t.status,t.created_at
            FROM tasks t
            JOIN task_assignments ta ON ta.task_id=t.id AND ta.user_id=? AND ta.role_at_assignment='employee'
            ORDER BY t.created_at DESC";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $rs = $stmt->get_result();
    $rows = $rs->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    jsonOk(['tasks' => $rows]);
}

if ($action === 'create') {
    $title = trim((string)($payload['title'] ?? ''));
    $description = trim((string)($payload['description'] ?? ''));
    $employeeUsername = trim((string)($payload['employee_username'] ?? ''));
    $priority = in_array(($payload['priority'] ?? 'medium'), ['low','medium','high']) ? $payload['priority'] : 'medium';
    $dueDate = $payload['due_date'] ?? null; // YYYY-MM-DD
    if ($title === '' || $employeeUsername === '') {
        sendJsonResponse(['success'=>false,'message'=>'title and employee_username required'],400);
    }

    // find employee
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param('s', $employeeUsername);
    $stmt->execute();
    $emp = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$emp) { sendJsonResponse(['success'=>false,'message'=>'employee not found'],404); }
    $empId = (int)$emp['id'];

    // creator can be same employee or admin/supervisor; optional username
    $creatorUsername = trim((string)($payload['creator_username'] ?? $employeeUsername));
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param('s', $creatorUsername);
    $stmt->execute();
    $creator = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $creatorId = $creator ? (int)$creator['id'] : $empId;

    // insert task as draft
    $stmt = $mysqli->prepare("INSERT INTO tasks (title,description,created_by_user_id,priority,due_date,status) VALUES (?,?,?,?,?, 'draft')");
    $stmt->bind_param('ssiss', $title, $description, $creatorId, $priority, $dueDate);
    $stmt->execute();
    $taskId = $stmt->insert_id;
    $stmt->close();

    // assign to employee
    $stmt = $mysqli->prepare("INSERT INTO task_assignments (task_id,user_id,role_at_assignment) VALUES (?,?, 'employee')");
    $stmt->bind_param('ii', $taskId, $empId);
    $stmt->execute();
    $stmt->close();

    jsonOk(['task_id' => $taskId]);
}

if ($action === 'submit_for_approval') {
    $taskId = (int)($payload['task_id'] ?? 0);
    $employeeUsername = trim((string)($payload['employee_username'] ?? ''));
    if ($taskId <= 0 || $employeeUsername === '') { sendJsonResponse(['success'=>false,'message'=>'task_id and employee_username required'],400); }

    // ensure this user is assigned employee
    $sql = "SELECT 1 FROM task_assignments ta JOIN users u ON u.id=ta.user_id
            WHERE ta.task_id=? AND u.username=? AND ta.role_at_assignment='employee' LIMIT 1";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('is', $taskId, $employeeUsername);
    $stmt->execute();
    $ok = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$ok) { sendJsonResponse(['success'=>false,'message'=>'not assigned'],403); }

    $mysqli->query("UPDATE tasks SET status='submitted' WHERE id=" . $taskId);
    jsonOk();
}

if ($action === 'list_pending') {
    // tasks awaiting review/approval
    $sql = "SELECT t.id,t.title,t.description,t.created_at,u.username AS employee_username
            FROM tasks t
            JOIN task_assignments ta ON ta.task_id=t.id AND ta.role_at_assignment='employee'
            JOIN users u ON u.id=ta.user_id
            WHERE t.status IN ('submitted')
            ORDER BY t.created_at DESC";
    $rs = $mysqli->query($sql);
    $rows = $rs->fetch_all(MYSQLI_ASSOC);
    jsonOk(['tasks'=>$rows]);
}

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
    $mysqli->query("UPDATE tasks SET status='assigned' WHERE id=" . $taskId);
    jsonOk();
}

if ($action === 'list_approved') {
    $sql = "SELECT t.id,t.title,t.description,t.priority,t.due_date,t.updated_at
            FROM tasks t WHERE t.status IN ('assigned','reviewed','completed') ORDER BY t.updated_at DESC";
    $rs = $mysqli->query($sql);
    $rows = $rs->fetch_all(MYSQLI_ASSOC);
    jsonOk(['tasks'=>$rows]);
}

sendJsonResponse(['success'=>false,'message'=>'Unknown action'],400);

?>


