<?php
require_once 'connection.php';
Database::setupConnection();
$conn = Database::$connection;

// Test the query that was fixed
$stmt = $conn->prepare("SELECT t.id, t.title, t.deadline as due_date, k.category_key, (SELECT COUNT(*) FROM task_evidence te WHERE te.task_id = t.id) as evidence_count FROM tasks t JOIN kpi_categories k ON t.kpi_category_id = k.id WHERE t.assigned_to_user_id = ? AND t.status = ? ORDER BY t.id ASC");
$employee_id = 3; // Test with employee ID 3
$status = 'approved';
$stmt->bind_param("is", $employee_id, $status);
$stmt->execute();
$result = $stmt->get_result();

echo "Testing query for employee ID: $employee_id, status: $status\n";
echo "==========================================================\n";

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Task ID: " . $row['id'] . "\n";
        echo "Title: " . $row['title'] . "\n";
        echo "Due Date: " . $row['due_date'] . "\n";
        echo "Category: " . $row['category_key'] . "\n";
        echo "Evidence Count: " . $row['evidence_count'] . "\n";
        echo "---\n";
    }
} else {
    echo "No approved tasks found for employee ID: $employee_id\n";
}

$stmt->close();
?>