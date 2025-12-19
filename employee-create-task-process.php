<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
require "connection.php"; // Your Database class

try {
    // Get JSON input
    $data = json_decode(file_get_contents("php://input"), true);

    // Extract and sanitize inputs
    $title = trim($data["taskName"] ?? "");
    $description = trim($data["taskDescription"] ?? "");
    $assigned_by_user_id = intval($data["assigned_by_user_id"] ?? 0);
    $priority = trim($data["priority"] ?? "Medium");
    $due_date = $data["due_date"] ?? null;
    $kpiCategory = $data["kpiCategory"] ?? "";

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
        echo json_encode(["success" => false, "message" => "Please fill all required fields."]);
        exit;
    }

    // Setup DB connection
    Database::setupConnection();
    $conn = Database::$connection;

    // Escape values
    $titleEsc = $conn->real_escape_string($title);
    $descEsc = $conn->real_escape_string($description);
    $priorityEsc = $conn->real_escape_string($priority);
    $dueDateEsc = $due_date ? "'" . $conn->real_escape_string($due_date) . "'" : "NULL";

    // Assign task to the employee's supervisor & set status to pending approval
    // For now, we'll use a default supervisor ID, but in a real app this should be fetched from a supervisor-employee relationship table
    $assigned_to_user_id = 2; // Default supervisor ID
    $status = 'pending_approval';

    // Insert query
    $query = "
        INSERT INTO tasks 
        (title, description, kpi_category_id, assigned_by_user_id, assigned_to_user_id, priority, deadline, status, created_at, updated_at)
        VALUES 
        ('$titleEsc', '$descEsc', '$kpi_category_id', '$assigned_by_user_id', '$assigned_to_user_id', '$priorityEsc', $dueDateEsc, '$status', NOW(), NOW())
    ";

    if (Database::iud($query)) {
        echo json_encode(["success" => true, "message" => "✅ Task created successfully!"]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "❌ Database insert failed: " . $conn->error
        ]);
    }
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "⚠️ Server error: " . $e->getMessage()]);
}
?>
