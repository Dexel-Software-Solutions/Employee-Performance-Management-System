<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
require "connection.php";
require "session_check.php";
require "input_validation.php";

try {
    // Check if user is logged in
    $user = checkUserSession(3); // Employee role required
    $assigned_by_user_id = $user['id'];
    
    // Get JSON input
    $data = json_decode(file_get_contents("php://input"), true);
    
    // Extract tasks and user info
    $tasks = $data["tasks"] ?? [];
    $status = $data["status"] ?? "pending_approval";
    
    // Validate required fields
    if (empty($tasks) || $assigned_by_user_id <= 0) {
        echo json_encode(["success" => false, "message" => "No tasks provided or invalid user."]);
        exit;
    }
    
    // Setup DB connection
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Begin transaction
    $conn->begin_transaction();
    
    try {
        // Insert all tasks
        foreach ($tasks as $task) {
            // Extract and sanitize inputs
            $title = validateString($task["taskName"] ?? "");
            $description = validateString($task["description"] ?? "", 1, 1000);
            $kpi_category_id = validateInteger($task["kpiCategory"] ?? 0);
            $location = validateString($task["location"] ?? "");
            $venue = validateString($task["venue"] ?? "");
            $task_date = validateDate($task["taskDate"] ?? "");
            $start_time = validateTime($task["startTime"] ?? "");
            $end_time = validateTime($task["endTime"] ?? "");
            
            // Validate required fields for each task
            if (!$title || !$description || !$kpi_category_id || !$location || !$venue || !$task_date || !$start_time || !$end_time) {
                throw new Exception("Please fill all required fields for all tasks.");
            }
            
            // Validate that end time is after start time
            $start_datetime = $task_date . ' ' . $start_time;
            $end_datetime = $task_date . ' ' . $end_time;
            
            if ($start_datetime >= $end_datetime) {
                throw new Exception("End time must be after start time for all tasks.");
            }
            
            // Escape values using prepared statements
            $titleEsc = $title;
            $descEsc = $description;
            $locationEsc = $location;
            $venueEsc = $venue;
            $taskDateEsc = $task_date;
            $startTimeEsc = $start_time;
            $endTimeEsc = $end_time;
            $statusEsc = validateString($status);
            
            // Combine location and venue with description
            $fullDescription = "Location: {$locationEsc}\nVenue: {$venueEsc}\n\n{$descEsc}";
            
            // Default assigned user & status
            $assigned_to_user_id = 1; // Admin user
            
            // Insert query using prepared statement
            $stmt = $conn->prepare("INSERT INTO tasks (title, description, kpi_category_id, assigned_by_user_id, assigned_to_user_id, priority, due_date, status, start_date, end_date, completed_date, created_at, updated_at) VALUES (?, ?, ?, ?, ?, 'Medium', ?, ?, ?, ?, NULL, NOW(), NOW())");
            $stmt->bind_param("ssiiisssss", $titleEsc, $fullDescription, $kpi_category_id, $assigned_by_user_id, $assigned_to_user_id, $taskDateEsc, $statusEsc, $start_datetime, $end_datetime);
            
            if (!$stmt->execute()) {
                throw new Exception("Failed to insert task: " . $conn->error);
            }
        }
        
        // Commit transaction
        $conn->commit();
        
        // Generate PDF filename
        $month = date('F');
        $pdf_filename = "Pre-plan_{$month}.pdf";
        $pdf_url = "preplan_download.php?file=" . urlencode($pdf_filename);
        
        echo json_encode([
            "success" => true, 
            "message" => "✅ Pre Plan created successfully!",
            "pdf_url" => $pdf_url
        ]);
    } catch (Exception $e) {
        // Rollback transaction
        $conn->rollback();
        throw $e;
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "⚠️ Server error: " . $e->getMessage()]);
}
?>