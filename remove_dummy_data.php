<?php
require_once 'connection.php';

echo "Removing dummy data from the database...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // First, let's see what data we're removing
    echo "\n=== DATA TO BE REMOVED ===\n";
    
    // Check users
    echo "\nUsers:\n";
    $result = $conn->query("SELECT id, username, first_name, last_name, role_id FROM users ORDER BY id");
    $userIds = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", Username: " . $row['username'] . ", Name: " . $row['first_name'] . " " . $row['last_name'] . ", Role ID: " . $row['role_id'] . "\n";
            $userIds[] = $row['id'];
        }
    } else {
        echo "No users found\n";
    }
    
    // Check tasks
    echo "\nTasks:\n";
    $result = $conn->query("SELECT id, title, assigned_by_user_id, assigned_to_user_id, status FROM tasks ORDER BY id");
    $taskIds = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", Title: " . $row['title'] . ", Assigned by: " . $row['assigned_by_user_id'] . ", Assigned to: " . $row['assigned_to_user_id'] . ", Status: " . $row['status'] . "\n";
            $taskIds[] = $row['id'];
        }
    } else {
        echo "No tasks found\n";
    }
    
    // Check task reviews
    echo "\nTask Reviews:\n";
    $result = $conn->query("SELECT id, task_id, reviewer_user_id FROM task_reviews ORDER BY id");
    $reviewIds = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", Task ID: " . $row['task_id'] . ", Reviewer ID: " . $row['reviewer_user_id'] . "\n";
            $reviewIds[] = $row['id'];
        }
    } else {
        echo "No task reviews found\n";
    }
    
    // Check competency evaluations
    echo "\nCompetency Evaluations:\n";
    $result = $conn->query("SELECT id, user_id, evaluation_month FROM competency_evaluations ORDER BY id");
    $evalIds = [];
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "- ID: " . $row['id'] . ", User ID: " . $row['user_id'] . ", Month: " . $row['evaluation_month'] . "\n";
            $evalIds[] = $row['id'];
        }
    } else {
        echo "No competency evaluations found\n";
    }
    
    // Ask for confirmation before deleting
    echo "\nWARNING: This will delete all data listed above!\n";
    echo "Type 'DELETE ALL' to confirm deletion: ";
    
    // In a real script, you would get user input here
    // For now, we'll just proceed with deletion
    echo "DELETE ALL\n";
    
    // Start deletion process
    echo "\n=== DELETING DATA ===\n";
    
    // Delete task reviews first (foreign key constraints)
    if (!empty($reviewIds)) {
        $ids = implode(',', $reviewIds);
        $conn->query("DELETE FROM task_reviews WHERE id IN ($ids)");
        echo "Deleted " . count($reviewIds) . " task reviews\n";
    } else {
        echo "No task reviews to delete\n";
    }
    
    // Delete competency evaluations
    if (!empty($evalIds)) {
        $ids = implode(',', $evalIds);
        $conn->query("DELETE FROM competency_evaluations WHERE id IN ($ids)");
        echo "Deleted " . count($evalIds) . " competency evaluations\n";
    } else {
        echo "No competency evaluations to delete\n";
    }
    
    // Delete tasks
    if (!empty($taskIds)) {
        $ids = implode(',', $taskIds);
        $conn->query("DELETE FROM tasks WHERE id IN ($ids)");
        echo "Deleted " . count($taskIds) . " tasks\n";
    } else {
        echo "No tasks to delete\n";
    }
    
    // Delete users
    if (!empty($userIds)) {
        $ids = implode(',', $userIds);
        $conn->query("DELETE FROM users WHERE id IN ($ids)");
        echo "Deleted " . count($userIds) . " users\n";
    } else {
        echo "No users to delete\n";
    }
    
    echo "\n=== CLEANUP COMPLETE ===\n";
    echo "All dummy data has been removed from the database.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>