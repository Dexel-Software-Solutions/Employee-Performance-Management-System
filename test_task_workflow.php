<?php
/**
 * Test script to verify the task approval workflow
 */

require_once 'connection.php';

echo "Testing task approval workflow...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Test 1: Check if task_reviews table exists
    $result = $conn->query("SHOW TABLES LIKE 'task_reviews'");
    if ($result && $result->num_rows > 0) {
        echo "✓ task_reviews table exists\n";
    } else {
        echo "✗ task_reviews table does not exist\n";
    }
    
    // Test 2: Check tasks table structure
    $result = $conn->query("DESCRIBE tasks");
    if ($result) {
        $hasAssignedBy = false;
        $hasCreatedBy = false;
        
        while ($row = $result->fetch_assoc()) {
            if ($row['Field'] == 'assigned_by_user_id') {
                $hasAssignedBy = true;
            }
            if ($row['Field'] == 'created_by_user_id') {
                $hasCreatedBy = true;
            }
        }
        
        if ($hasAssignedBy && !$hasCreatedBy) {
            echo "✓ tasks table has correct structure (assigned_by_user_id)\n";
        } else if ($hasCreatedBy) {
            echo "✗ tasks table still has old structure (created_by_user_id)\n";
        } else {
            echo "? tasks table structure unclear\n";
        }
    }
    
    // Test 3: Check if we can insert a task with the correct structure
    $stmt = $conn->prepare("INSERT INTO tasks (title, description, kpi_category_id, assigned_by_user_id, assigned_to_user_id, priority, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())");
    
    if ($stmt) {
        echo "✓ Prepared statement for task insertion works\n";
        $stmt->close();
    } else {
        echo "✗ Prepared statement for task insertion failed: " . $conn->error . "\n";
    }
    
    echo "Task workflow test completed!\n";
    
} catch (Exception $e) {
    echo "Error testing task workflow: " . $e->getMessage() . "\n";
}

?>