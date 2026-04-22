<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
require "session_check.php";
require "connection.php";
require_once "input_validation.php";

try {
    // Check if user is logged in
    $user = checkUserSession(3); // Employee role required
    $user_id = $user['id'];
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Authentication error: " . $e->getMessage()]);
    exit;
}

try {
    // Get JSON input
    $data = json_decode(file_get_contents("php://input"), true);

    // Validate input data
    if (!$data) {
        throw new Exception("Invalid JSON data");
    }
    
    // Check if tasks array exists
    if (!isset($data['tasks']) || !is_array($data['tasks'])) {
        throw new Exception("Tasks data is missing or invalid");
    }
    
    $tasks = $data['tasks'];
    
    // Validate that we have the required number of tasks for each KPI category
    $requiredKpiTaskCounts = [
        'A' => 1,  // Minimum 1 task
        'B' => 1,  // Minimum 1 task
        'C' => 1,  // Minimum 1 task
        'D' => 1,  // Minimum 1 task
        'E' => 1   // Minimum 1 task
    ];
    
    // Count tasks for each KPI category
    $kpiTaskCounts = [
        'A' => 0,
        'B' => 0,
        'C' => 0,
        'D' => 0,
        'E' => 0
    ];
    
    foreach ($tasks as $task) {
        // Define validation rules for each task
        $validationRules = [
            'taskName' => ['type' => 'string', 'required' => true, 'max_length' => 255, 'label' => 'Task name'],
            'taskDescription' => ['type' => 'text', 'required' => true, 'max_length' => 5000, 'label' => 'Task description'],
            'assigned_by_user_id' => ['type' => 'integer', 'required' => true, 'min' => 1, 'label' => 'Assigned by user'],
            'priority' => ['type' => 'string', 'required' => true, 'max_length' => 20, 'label' => 'Priority'],
            'taskDate' => ['type' => 'date', 'required' => true, 'format' => 'Y-m-d', 'label' => 'Task date'],
            'kpiCategory' => ['type' => 'string', 'required' => true, 'max_length' => 1, 'label' => 'KPI category'],
            'location' => ['type' => 'string', 'required' => true, 'max_length' => 100, 'label' => 'Location'],
            'venue' => ['type' => 'string', 'required' => true, 'max_length' => 255, 'label' => 'Venue'],
            'startTime' => ['type' => 'string', 'required' => true, 'label' => 'Start time'],
            'endTime' => ['type' => 'string', 'required' => true, 'label' => 'End time']
        ];
        
        // Validate form data
        $validationResult = validateFormData($task, $validationRules);
        
        if (!$validationResult['valid']) {
            throw new Exception("Validation error in task: " . implode(', ', $validationResult['errors']));
        }
        
        // Count tasks for each KPI category
        $validatedData = $validationResult['data'];
        $kpiCategory = $validatedData["kpiCategory"];
        if (isset($kpiTaskCounts[$kpiCategory])) {
            $kpiTaskCounts[$kpiCategory]++;
        }
    }
    
    // Check if all required KPI categories have the correct number of tasks
    $errors = [];
    foreach ($requiredKpiTaskCounts as $kpi => $requiredCount) {
        if ($kpiTaskCounts[$kpi] < $requiredCount) {
            $errors[] = "KPI {$kpi}: Need {$requiredCount} tasks, but only {$kpiTaskCounts[$kpi]} provided";
        }
    }
    
    if (!empty($errors)) {
        throw new Exception("Pre-plan validation failed:\n" . implode("\n", $errors));
    }
    
    // Setup DB connection
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // Insert all tasks
        foreach ($tasks as $task) {
            // Extract sanitized data
            $validationRules = [
                'taskName' => ['type' => 'string', 'required' => true, 'max_length' => 255, 'label' => 'Task name'],
                'taskDescription' => ['type' => 'text', 'required' => true, 'max_length' => 5000, 'label' => 'Task description'],
                'priority' => ['type' => 'string', 'required' => true, 'max_length' => 20, 'label' => 'Priority'],
                'taskDate' => ['type' => 'date', 'required' => true, 'format' => 'Y-m-d', 'label' => 'Task date'],
                'kpiCategory' => ['type' => 'string', 'required' => true, 'max_length' => 1, 'label' => 'KPI category'],
                'location' => ['type' => 'string', 'required' => true, 'max_length' => 100, 'label' => 'Location'],
                'venue' => ['type' => 'string', 'required' => true, 'max_length' => 255, 'label' => 'Venue'],
                'startTime' => ['type' => 'string', 'required' => true, 'label' => 'Start time'],
                'endTime' => ['type' => 'string', 'required' => true, 'label' => 'End time']
            ];
            
            $validationResult = validateFormData($task, $validationRules);
            $validatedData = $validationResult['data'];
            
            $title = $validatedData["taskName"];
            $description = $validatedData["taskDescription"];
            $assigned_by_user_id = $user_id; // Use session user ID
            
            // Validate that the assigned_by_user_id exists
            $stmtValidate = $conn->prepare("SELECT id FROM users WHERE id = ?");
            $stmtValidate->bind_param("i", $assigned_by_user_id);
            $stmtValidate->execute();
            $resultValidate = $stmtValidate->get_result();
            if ($resultValidate->num_rows == 0) {
                throw new Exception("Invalid user ID: " . $assigned_by_user_id . ". User does not exist.");
            }
            $stmtValidate->close();
            $priority = $validatedData["priority"];
            $taskDate = $validatedData["taskDate"];
            $kpiCategory = $validatedData["kpiCategory"];
            $location = $validatedData["location"];
            $venue = $validatedData["venue"];
            $startTime = $validatedData["startTime"];
            $endTime = $validatedData["endTime"];
            
            // Map KPI letters to numeric IDs
            $kpiMap = [
                "A" => 1,
                "B" => 2,
                "C" => 3,
                "D" => 4,
                "E" => 5
            ];
            $kpi_category_id = $kpiMap[$kpiCategory] ?? null;
            
            // Validate required fields
            if (empty($title) || empty($description) || !$kpi_category_id || $assigned_by_user_id <= 0) {
                throw new Exception("Please fill all required fields for task: " . $title);
            }
            
            // Validate that the kpi_category_id exists
            $stmtValidateKpi = $conn->prepare("SELECT id FROM kpi_categories WHERE id = ?");
            $stmtValidateKpi->bind_param("i", $kpi_category_id);
            $stmtValidateKpi->execute();
            $resultValidateKpi = $stmtValidateKpi->get_result();
            if ($resultValidateKpi->num_rows == 0) {
                throw new Exception("Invalid KPI category ID: " . $kpi_category_id . ". Category does not exist.");
            }
            $stmtValidateKpi->close();
            
            // Escape values
            $titleEsc = $conn->real_escape_string($title);
            $descEsc = $conn->real_escape_string($description);
            $priorityEsc = $conn->real_escape_string($priority);
            $taskDateEsc = $taskDate ? "'" . $conn->real_escape_string($taskDate) . "'" : "NULL";
            $locationEsc = $conn->real_escape_string($location);
            $venueEsc = $conn->real_escape_string($venue);
            $startTimeEsc = $conn->real_escape_string($startTime);
            $endTimeEsc = $conn->real_escape_string($endTime);
            
            // Add location, venue, start_time, end_time to description for storage
            $fullDescription = $descEsc . "\n\nLocation: " . $locationEsc . "\nVenue: " . $venueEsc . "\nStart Time: " . $startTimeEsc . "\nEnd Time: " . $endTimeEsc;
            
            // Assign task to the employee's supervisor & set status to pending approval
            // Fetch supervisor ID dynamically
            $stmt = $conn->prepare("SELECT id FROM users WHERE role_id = 2 ORDER BY id ASC LIMIT 1");
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $supervisor_row = $result->fetch_assoc();
                $assigned_to_user_id = $supervisor_row['id'];
            } else {
                // Check if user ID 1 exists as fallback
                $stmt2 = $conn->prepare("SELECT id FROM users WHERE id = 1");
                $stmt2->execute();
                $result2 = $stmt2->get_result();
                if ($result2->num_rows > 0) {
                    $assigned_to_user_id = 1; // Fallback to first user as supervisor
                } else {
                    throw new Exception("No valid supervisor found. Please contact system administrator.");
                }
                $stmt2->close();
            }
            $stmt->close();
            $status = 'pending_approval';
            
            // Insert query
            $query = "
                INSERT INTO tasks 
                (title, description, kpi_category_id, assigned_by_user_id, assigned_to_user_id, priority, task_date, status, created_at, updated_at)
                VALUES 
                ('$titleEsc', '$fullDescription', '$kpi_category_id', '$assigned_by_user_id', '$assigned_to_user_id', '$priorityEsc', $taskDateEsc, '$status', NOW(), NOW())
            ";
            
            $result = Database::iud($query);
            if (!$result || $conn->affected_rows <= 0) {
                throw new Exception("Database insert failed for task: " . $title . " - " . $conn->error);
            }
        }
        
        // Commit transaction
        $conn->commit();
        
        echo json_encode(["success" => true, "message" => "✅ Pre-plan created successfully with all required KPI categories!"]);
        
    } catch (Exception $e) {
        // Rollback transaction
        $conn->rollback();
        throw $e;
    }
    
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "⚠️ Server error: " . $e->getMessage()]);
}
?>