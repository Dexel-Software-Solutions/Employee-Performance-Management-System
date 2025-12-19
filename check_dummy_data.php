<?php
require_once 'connection.php';

echo "Checking for dummy data in the database...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Check users
    echo "\n=== USERS ===\n";
    $result = $conn->query("SELECT id, username, first_name, last_name, role_id FROM users ORDER BY id");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . ", Username: " . $row['username'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . ", Role ID: " . $row['role_id'] . "\n";
        }
    } else {
        echo "No users found\n";
    }
    
    // Check tasks
    echo "\n=== TASKS ===\n";
    $result = $conn->query("SELECT id, title, assigned_by_user_id, assigned_to_user_id, status FROM tasks ORDER BY id");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . ", Title: " . $row['title'] . ", Assigned by: " . $row['assigned_by_user_id'] . ", Assigned to: " . $row['assigned_to_user_id'] . ", Status: " . $row['status'] . "\n";
        }
    } else {
        echo "No tasks found\n";
    }
    
    // Check task evidence (if table exists)
    echo "\n=== TASK EVIDENCE ===\n";
    $result = $conn->query("SHOW TABLES LIKE 'task_evidence'");
    if ($result && $result->num_rows > 0) {
        $result = $conn->query("SELECT id, task_id, file_name FROM task_evidence ORDER BY id");
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "ID: " . $row['id'] . ", Task ID: " . $row['task_id'] . ", File: " . $row['file_name'] . "\n";
            }
        } else {
            echo "No task evidence found\n";
        }
    } else {
        echo "task_evidence table does not exist\n";
    }
    
    // Check competency evaluations
    echo "\n=== COMPETENCY EVALUATIONS ===\n";
    $result = $conn->query("SELECT id, user_id, evaluation_month FROM competency_evaluations ORDER BY id");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . ", User ID: " . $row['user_id'] . ", Month: " . $row['evaluation_month'] . "\n";
        }
    } else {
        echo "No competency evaluations found\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>