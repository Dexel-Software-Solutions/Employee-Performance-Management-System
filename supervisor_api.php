<?php
require_once 'session_check.php';
require_once 'connection.php';
require_once 'auth_utils.php';

header('Content-Type: application/json');

try {
    // Ensure user is a supervisor
    $user = checkUserSession(2); // Supervisor role_id = 2
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? $_POST['action'] ?? '';
    
    switch ($method) {
        case 'GET':
            handleGetRequests($action, $mysqli, $user);
            break;
            
        case 'POST':
            handlePostRequests($action, $mysqli, $user);
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
    
} catch (Exception $e) {
    sendJsonResponse(['success' => false, 'message' => $e->getMessage()], 500);
}

function handleGetRequests($action, $mysqli, $user) {
    switch ($action) {
        case 'dashboard_stats':
            getDashboardStats($mysqli, $user);
            break;
            
        case 'employee_list':
            getEmployeeList($mysqli, $user);
            break;
            
        case 'employee_tasks':
            getEmployeeTasks($mysqli, $user);
            break;
            
        case 'pending_reviews':
            getPendingReviews($mysqli, $user);
            break;
            
        case 'competency_evaluations':
            getCompetencyEvaluations($mysqli, $user);
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
}

function handlePostRequests($action, $mysqli, $user) {
    switch ($action) {
        case 'assign_task':
            assignTask($mysqli, $user);
            break;
            
        case 'review_task':
            reviewTask($mysqli, $user);
            break;
            
        case 'submit_evaluation':
            submitEvaluation($mysqli, $user);
            break;
            
        case 'update_employee_status':
            updateEmployeeStatus($mysqli, $user);
            break;
            
        default:
            sendJsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
}

function getDashboardStats($mysqli, $user) {
    try {
        // Total employees under supervision
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 3");
        $stmt->execute();
        $totalEmployees = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        // Total tasks assigned
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks t JOIN task_assignments ta ON t.id = ta.task_id WHERE ta.user_id = ? AND ta.role_at_assignment = 'supervisor'");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $totalTasks = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        // Pending reviews
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks t JOIN task_assignments ta ON t.id = ta.task_id WHERE ta.user_id = ? AND ta.role_at_assignment = 'supervisor' AND t.status = 'completed'");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $pendingReviews = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        // Completed tasks this month
        $stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks t JOIN task_assignments ta ON t.id = ta.task_id WHERE ta.user_id = ? AND ta.role_at_assignment = 'supervisor' AND t.status = 'reviewed' AND MONTH(t.updated_at) = MONTH(NOW()) AND YEAR(t.updated_at) = YEAR(NOW())");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $completedThisMonth = $stmt->get_result()->fetch_assoc()['count'];
        $stmt->close();
        
        sendJsonResponse([
            'success' => true,
            'stats' => [
                'total_employees' => (int)$totalEmployees,
                'total_tasks' => (int)$totalTasks,
                'pending_reviews' => (int)$pendingReviews,
                'completed_this_month' => (int)$completedThisMonth
            ]
        ]);
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error fetching dashboard stats: ' . $e->getMessage()], 500);
    }
}

function getEmployeeList($mysqli, $user) {
    try {
        $search = $_GET['search'] ?? '';
        $limit = (int)($_GET['limit'] ?? 20);
        $offset = (int)($_GET['offset'] ?? 0);
        
        if (!empty($search)) {
            $query = "SELECT u.id, u.username, u.first_name, u.last_name, u.email, u.department, u.created_at, 
                             us.status_name as status
                      FROM users u
                      JOIN user_statuses us ON u.status_id = us.id
                      WHERE u.role_id = 3 AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.username LIKE ?)
                      ORDER BY u.first_name, u.last_name
                      LIMIT ? OFFSET ?";
            
            $stmt = $mysqli->prepare($query);
            $searchParam = "%$search%";
            $stmt->bind_param("sssii", $searchParam, $searchParam, $searchParam, $limit, $offset);
        } else {
            $query = "SELECT u.id, u.username, u.first_name, u.last_name, u.email, u.department, u.created_at, 
                             us.status_name as status
                      FROM users u
                      JOIN user_statuses us ON u.status_id = us.id
                      WHERE u.role_id = 3
                      ORDER BY u.first_name, u.last_name
                      LIMIT ? OFFSET ?";
            
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("ii", $limit, $offset);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $employees = [];
        
        while ($row = $result->fetch_assoc()) {
            $employees[] = $row;
        }
        $stmt->close();
        
        sendJsonResponse([
            'success' => true,
            'employees' => $employees
        ]);
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error fetching employees: ' . $e->getMessage()], 500);
    }
}

function getEmployeeTasks($mysqli, $user) {
    try {
        $employeeId = (int)($_GET['employee_id'] ?? 0);
        $status = $_GET['status'] ?? '';
        
        if ($employeeId <= 0) {
            sendJsonResponse(['success' => false, 'message' => 'Employee ID is required'], 400);
            return;
        }
        
        // Verify employee exists and is under supervision
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE id = ? AND role_id = 3");
        $stmt->bind_param("i", $employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Employee not found'], 404);
            return;
        }
        $stmt->close();
        
        if (!empty($status)) {
            $query = "SELECT t.id, t.title, t.description, t.status, t.priority, t.created_at, t.due_date, t.completed_date,
                             kc.category_name, kc.category_key
                      FROM tasks t
                      JOIN kpi_categories kc ON t.kpi_category_id = kc.id
                      WHERE t.assigned_to_user_id = ? AND t.status = ?
                      ORDER BY t.created_at DESC";
            
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("is", $employeeId, $status);
        } else {
            $query = "SELECT t.id, t.title, t.description, t.status, t.priority, t.created_at, t.due_date, t.completed_date,
                             kc.category_name, kc.category_key
                      FROM tasks t
                      JOIN kpi_categories kc ON t.kpi_category_id = kc.id
                      WHERE t.assigned_to_user_id = ?
                      ORDER BY t.created_at DESC";
            
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("i", $employeeId);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $tasks = [];
        
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
        $stmt->close();
        
        sendJsonResponse([
            'success' => true,
            'tasks' => $tasks
        ]);
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error fetching employee tasks: ' . $e->getMessage()], 500);
    }
}

function getPendingReviews($mysqli, $user) {
    try {
        $stmt = $mysqli->prepare("SELECT t.id, t.title, t.description, t.completed_date, t.priority,
                                         u.first_name, u.last_name, u.username,
                                         kc.category_name, kc.category_key
                                  FROM tasks t
                                  JOIN users u ON t.assigned_to_user_id = u.id
                                  JOIN kpi_categories kc ON t.kpi_category_id = kc.id
                                  JOIN task_assignments ta ON t.id = ta.task_id
                                  WHERE ta.user_id = ? AND ta.role_at_assignment = 'supervisor' 
                                  AND t.status = 'completed'
                                  ORDER BY t.completed_date ASC");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        $tasks = [];
        
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }
        $stmt->close();
        
        sendJsonResponse([
            'success' => true,
            'pending_reviews' => $tasks
        ]);
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error fetching pending reviews: ' . $e->getMessage()], 500);
    }
}

function getCompetencyEvaluations($mysqli, $user) {
    try {
        $month = $_GET['month'] ?? date('Y-m');
        
        $stmt = $mysqli->prepare("SELECT ce.id, ce.frugality, ce.productivity, ce.creativity, ce.responsibility, ce.teamwork,
                                         ce.created_at,
                                         u.first_name, u.last_name, u.username
                                  FROM competency_evaluations ce
                                  JOIN users u ON ce.user_id = u.id
                                  WHERE ce.evaluation_month = ?
                                  ORDER BY ce.created_at DESC");
        $stmt->bind_param("s", $month);
        $stmt->execute();
        $result = $stmt->get_result();
        $evaluations = [];
        
        while ($row = $result->fetch_assoc()) {
            $evaluations[] = $row;
        }
        $stmt->close();
        
        sendJsonResponse([
            'success' => true,
            'evaluations' => $evaluations
        ]);
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error fetching competency evaluations: ' . $e->getMessage()], 500);
    }
}

function assignTask($mysqli, $user) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $employeeId = (int)($data['employee_id'] ?? 0);
        $title = validateString($data['title'] ?? '');
        $description = validateString($data['description'] ?? '');
        $categoryId = (int)($data['category_id'] ?? 0);
        $priority = validateString($data['priority'] ?? 'medium');
        $dueDate = validateDate($data['due_date'] ?? '') ? $data['due_date'] : null;
        
        if (!$title || !$description || $employeeId <= 0 || $categoryId <= 0) {
            sendJsonResponse(['success' => false, 'message' => 'Required fields missing'], 400);
            return;
        }
        
        if (!in_array($priority, ['low', 'medium', 'high'])) {
            $priority = 'medium';
        }
        
        // Verify employee exists
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE id = ? AND role_id = 3");
        $stmt->bind_param("i", $employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Employee not found'], 404);
            return;
        }
        $stmt->close();
        
        // Verify category exists
        $stmt = $mysqli->prepare("SELECT id FROM kpi_categories WHERE id = ?");
        $stmt->bind_param("i", $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Category not found'], 404);
            return;
        }
        $stmt->close();
        
        // Insert task
        $stmt = $mysqli->prepare("INSERT INTO tasks (title, description, kpi_category_id, assigned_by_user_id, assigned_to_user_id, priority, due_date, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'assigned', NOW(), NOW())");
        $stmt->bind_param("ssiiiss", $title, $description, $categoryId, $user['id'], $employeeId, $priority, $dueDate);
        
        if ($stmt->execute()) {
            $taskId = $stmt->insert_id;
            $stmt->close();
            
            // Create task assignments
            $stmt = $mysqli->prepare("INSERT INTO task_assignments (task_id, user_id, role_at_assignment) VALUES (?, ?, 'supervisor'), (?, ?, 'employee')");
            $stmt->bind_param("iiii", $taskId, $user['id'], $taskId, $employeeId);
            $stmt->execute();
            $stmt->close();
            
            sendJsonResponse([
                'success' => true,
                'message' => 'Task assigned successfully',
                'task_id' => $taskId
            ]);
        } else {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Failed to assign task'], 500);
        }
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error assigning task: ' . $e->getMessage()], 500);
    }
}

function reviewTask($mysqli, $user) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $taskId = (int)($data['task_id'] ?? 0);
        $rating = (int)($data['rating'] ?? 0);
        $comments = validateString($data['comments'] ?? '');
        
        if ($taskId <= 0 || $rating < 1 || $rating > 10) {
            sendJsonResponse(['success' => false, 'message' => 'Task ID and valid rating (1-10) are required'], 400);
            return;
        }
        
        // Verify task exists and is assigned to this supervisor
        $stmt = $mysqli->prepare("SELECT t.id FROM tasks t JOIN task_assignments ta ON t.id = ta.task_id WHERE t.id = ? AND ta.user_id = ? AND ta.role_at_assignment = 'supervisor' AND t.status = 'completed'");
        $stmt->bind_param("ii", $taskId, $user['id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Task not found or not eligible for review'], 404);
            return;
        }
        $stmt->close();
        
        // Insert review
        $stmt = $mysqli->prepare("INSERT INTO task_reviews (task_id, reviewer_user_id, rating_out_of_10, comments, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("iiis", $taskId, $user['id'], $rating, $comments);
        
        if ($stmt->execute()) {
            $stmt->close();
            
            // Update task status to reviewed
            $stmt = $mysqli->prepare("UPDATE tasks SET status = 'reviewed', updated_at = NOW() WHERE id = ?");
            $stmt->bind_param("i", $taskId);
            $stmt->execute();
            $stmt->close();
            
            sendJsonResponse([
                'success' => true,
                'message' => 'Task reviewed successfully'
            ]);
        } else {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Failed to review task'], 500);
        }
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error reviewing task: ' . $e->getMessage()], 500);
    }
}

function submitEvaluation($mysqli, $user) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $employeeId = (int)($data['employee_id'] ?? 0);
        $month = validateString($data['month'] ?? date('Y-m'));
        $frugality = (int)($data['frugality'] ?? 0);
        $productivity = (int)($data['productivity'] ?? 0);
        $creativity = (int)($data['creativity'] ?? 0);
        $responsibility = (int)($data['responsibility'] ?? 0);
        $teamwork = (int)($data['teamwork'] ?? 0);
        
        if ($employeeId <= 0 || !$month || 
            $frugality < 1 || $frugality > 5 ||
            $productivity < 1 || $productivity > 5 ||
            $creativity < 1 || $creativity > 5 ||
            $responsibility < 1 || $responsibility > 5 ||
            $teamwork < 1 || $teamwork > 5) {
            sendJsonResponse(['success' => false, 'message' => 'All fields are required with valid values'], 400);
            return;
        }
        
        // Verify employee exists
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE id = ? AND role_id = 3");
        $stmt->bind_param("i", $employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Employee not found'], 404);
            return;
        }
        $stmt->close();
        
        // Check if already evaluated this month
        $stmt = $mysqli->prepare("SELECT id FROM competency_evaluations WHERE user_id = ? AND evaluation_month = ?");
        $stmt->bind_param("is", $employeeId, $month);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Employee already evaluated this month'], 400);
            return;
        }
        $stmt->close();
        
        // Insert evaluation
        $stmt = $mysqli->prepare("INSERT INTO competency_evaluations (user_id, evaluation_month, frugality, productivity, creativity, responsibility, teamwork, evaluated_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("isiiiiii", $employeeId, $month, $frugality, $productivity, $creativity, $responsibility, $teamwork, $user['id']);
        
        if ($stmt->execute()) {
            $stmt->close();
            sendJsonResponse([
                'success' => true,
                'message' => 'Evaluation submitted successfully'
            ]);
        } else {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Failed to submit evaluation'], 500);
        }
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error submitting evaluation: ' . $e->getMessage()], 500);
    }
}

function updateEmployeeStatus($mysqli, $user) {
    try {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $employeeId = (int)($data['employee_id'] ?? 0);
        $statusId = (int)($data['status_id'] ?? 0);
        
        if ($employeeId <= 0 || $statusId <= 0) {
            sendJsonResponse(['success' => false, 'message' => 'Employee ID and Status ID are required'], 400);
            return;
        }
        
        // Verify employee exists
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE id = ? AND role_id = 3");
        $stmt->bind_param("i", $employeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Employee not found'], 404);
            return;
        }
        $stmt->close();
        
        // Verify status exists
        $stmt = $mysqli->prepare("SELECT id FROM user_statuses WHERE id = ?");
        $stmt->bind_param("i", $statusId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Status not found'], 404);
            return;
        }
        $stmt->close();
        
        // Update employee status
        $stmt = $mysqli->prepare("UPDATE users SET status_id = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param("ii", $statusId, $employeeId);
        
        if ($stmt->execute()) {
            $stmt->close();
            sendJsonResponse([
                'success' => true,
                'message' => 'Employee status updated successfully'
            ]);
        } else {
            $stmt->close();
            sendJsonResponse(['success' => false, 'message' => 'Failed to update employee status'], 500);
        }
        
    } catch (Exception $e) {
        sendJsonResponse(['success' => false, 'message' => 'Error updating employee status: ' . $e->getMessage()], 500);
    }
}
?>