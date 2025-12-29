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
    $user_id = $user['id'];
    
    // Get JSON input
    $data = json_decode(file_get_contents("php://input"), true);
    
    // Extract and validate inputs
    $task_id = validateInteger($data["task_id"] ?? 0);
    $title = validateString($data["taskName"] ?? "");
    $description = validateString($data["description"] ?? "", 1, 1000);
    $kpi_category_id = validateInteger($data["kpiCategory"] ?? 0);
    $location = validateString($data["location"] ?? "");
    $venue = validateString($data["venue"] ?? "");
    $task_date = validateDate($data["taskDate"] ?? "");
    $start_time = validateTime($data["startTime"] ?? "");
    $end_time = validateTime($data["endTime"] ?? "");
    
    // Validate required fields
    if (!$task_id || !$title || !$description || !$kpi_category_id || !$location || !$venue || !$task_date || !$start_time || !$end_time) {
        echo json_encode(["success" => false, "message" => "Please fill all required fields."]);
        exit;
    }
    
    // Validate that end time is after start time
    $start_datetime = $task_date . ' ' . $start_time;
    $end_datetime = $task_date . ' ' . $end_time;
    
    if ($start_datetime >= $end_datetime) {
        throw new Exception("End time must be after start time.");
    }
    
    // Setup DB connection
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Check if task belongs to the user using prepared statement
    $stmt = $conn->prepare("SELECT id FROM tasks WHERE id = ? AND assigned_by_user_id = ?");
    $stmt->bind_param("ii", $task_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "Task not found or you don't have permission to edit it."]);
        exit;
    }
    
    // Keep only the original description without additional fields
    $fullDescription = $description;
    
    // Update task using prepared statement
    $stmt = $conn->prepare("UPDATE tasks SET title = ?, description = ?, kpi_category_id = ?, location = ?, venue = ?, task_date = ?, start_time = ?, end_time = ?, updated_at = NOW() WHERE id = ? AND assigned_by_user_id = ?");
    $stmt->bind_param("ssssssssii", $title, $fullDescription, $kpi_category_id, $location, $venue, $task_date, $start_time, $end_time, $task_id, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Task updated successfully!"]);
    } else {
        throw new Exception("Failed to update task: " . $conn->error);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "⚠️ Server error: " . $e->getMessage()]);
}
?>