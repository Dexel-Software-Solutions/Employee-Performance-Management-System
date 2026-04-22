<?php
header("Content-Type: application/json");
require "connection.php";

try {
    // Check if we're getting a specific task by ID
    if (isset($_GET['task_id']) && $_GET['task_id'] > 0) {
        $taskId = intval($_GET['task_id']);
        
        Database::setupConnection();
        $conn = Database::$connection;
        
        // Fetch specific task details
        $sql = "SELECT t.id, t.title, t.description, t.objectives, t.expected_outcomes, t.task_date, t.deadline as due_date, t.priority, t.status, t.created_at, t.updated_at, COALESCE(k.category_key, 'N/A') as category_key, t.location, t.venue, t.start_time, t.end_time FROM tasks t LEFT JOIN kpi_categories k ON t.kpi_category_id = k.id WHERE t.id = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Prepare failed: " . $conn->error);
            echo json_encode([
                "success" => false,
                "message" => "Database error occurred"
            ]);
            exit;
        }
        $stmt->bind_param("i", $taskId);
        $executed = $stmt->execute();
        if (!$executed) {
            error_log("Execute failed: " . $stmt->error);
            echo json_encode([
                "success" => false,
                "message" => "Database execution error"
            ]);
            exit;
        }
        $result = $stmt->get_result();
        
        if (!$result) {
            error_log("Result failed: " . $conn->error);
            echo json_encode([
                "success" => false,
                "message" => "Database result error"
            ]);
            exit;
        }
        
        if ($result->num_rows > 0) {
            $task = $result->fetch_assoc();
            
            echo json_encode([
                "success" => true,
                "task" => $task
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Task not found"
            ]);
        }
        $stmt->close();
    } else {
        // Original functionality for fetching tasks by employee ID
        $employee_id = isset($_GET['employee_id']) ? intval($_GET['employee_id']) : 0;
        $status = isset($_GET['status']) ? $_GET['status'] : 'pending_approval';
        
        if ($employee_id <= 0) {
            echo json_encode(["success" => false, "message" => "Invalid employee ID"]);
            exit;
        }
        
        Database::setupConnection();
        $conn = Database::$connection;
        
        // Validate status
        $allowedStatuses = ['pending_approval', 'approved', 'completed'];
        if (!in_array($status, $allowedStatuses)) {
            $status = 'pending_approval';
        }
        
        // Fetch tasks for the employee with the specified status using prepared statement
        $stmt = $conn->prepare("SELECT t.id, t.title, t.task_date, t.deadline as due_date, k.category_key, (SELECT COUNT(*) FROM task_evidence te WHERE te.task_id = t.id) as evidence_count FROM tasks t JOIN kpi_categories k ON t.kpi_category_id = k.id WHERE t.assigned_by_user_id = ? AND t.status = ? ORDER BY t.id ASC");
        $stmt->bind_param("is", $employee_id, $status);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $tasks = [];
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $tasks[] = [
                    'id' => $row['id'],
                    'title' => $row['title'],
                    'task_date' => $row['task_date'],
                    'due_date' => $row['due_date'],
                    'category_key' => $row['category_key'],
                    'evidence_count' => $row['evidence_count']
                ];
            }
        }
        
        echo json_encode([
            "success" => true,
            "tasks" => $tasks
        ]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Server error: " . $e->getMessage()]);
}
?>