<?php
// Test script to verify the supervisor review features
require_once 'connection.php';

echo "Testing Supervisor Review Features\n";
echo "================================\n\n";

Database::setupConnection();
$conn = Database::$connection;

// Test 1: Check if task_reviews table exists
echo "1. Checking task_reviews table structure:\n";
$tableExists = $conn->query("SHOW TABLES LIKE 'task_reviews'");
if ($tableExists->num_rows > 0) {
    echo "   ✓ task_reviews table exists\n";
    
    // Show columns
    $columns = $conn->query("DESCRIBE task_reviews");
    echo "   Columns in task_reviews table:\n";
    while ($column = $columns->fetch_assoc()) {
        echo "     - " . $column['Field'] . " (" . $column['Type'] . ")" . ($column['Null'] === 'NO' ? ' NOT NULL' : '') . "\n";
    }
} else {
    echo "   ✗ task_reviews table does not exist\n";
}

echo "\n2. Checking for sample tasks with evidence:\n";
// Get tasks with evidence
$tasksWithEvidence = $conn->query("
    SELECT t.id, t.title, t.status, u.first_name, u.last_name, COUNT(te.id) as evidence_count
    FROM tasks t
    JOIN users u ON t.assigned_to_user_id = u.id
    LEFT JOIN task_evidence te ON t.id = te.task_id
    WHERE t.status = 'approved'
    GROUP BY t.id
    ORDER BY t.id
    LIMIT 5
");

if ($tasksWithEvidence->num_rows > 0) {
    echo "   Sample approved tasks with evidence:\n";
    while ($task = $tasksWithEvidence->fetch_assoc()) {
        echo "     - Task ID: {$task['id']}, Title: {$task['title']}, Evidence Count: {$task['evidence_count']}, Employee: {$task['first_name']} {$task['last_name']}\n";
    }
} else {
    echo "   No approved tasks with evidence found\n";
}

echo "\n3. Checking task_evidence table structure:\n";
$evidenceTable = $conn->query("SHOW TABLES LIKE 'task_evidence'");
if ($evidenceTable->num_rows > 0) {
    echo "   ✓ task_evidence table exists\n";
    
    // Show columns
    $columns = $conn->query("DESCRIBE task_evidence");
    echo "   Columns in task_evidence table:\n";
    while ($column = $columns->fetch_assoc()) {
        echo "     - " . $column['Field'] . " (" . $column['Type'] . ")" . ($column['Null'] === 'NO' ? ' NOT NULL' : '') . "\n";
    }
} else {
    echo "   ✗ task_evidence table does not exist\n";
}

echo "\n4. Checking user structure:\n";
$usersTable = $conn->query("SHOW TABLES LIKE 'users'");
if ($usersTable->num_rows > 0) {
    echo "   ✓ users table exists\n";
    
    // Check if profile_photo column exists
    $columns = $conn->query("DESCRIBE users");
    $hasProfilePhoto = false;
    while ($column = $columns->fetch_assoc()) {
        if ($column['Field'] == 'profile_photo') {
            $hasProfilePhoto = true;
            echo "     - profile_photo column exists (type: {$column['Type']})\n";
        }
    }
    if (!$hasProfilePhoto) {
        echo "     - profile_photo column does NOT exist\n";
    }
} else {
    echo "   ✗ users table does not exist\n";
}

echo "\n5. Test URLs for supervisor review:\n";
echo "   - Review page: supervisor-review-task.php?task_id=[TASK_ID]\n";
echo "   - Evidence download: download_evidence.php?evidence_id=[EVIDENCE_ID]\n";
echo "   - Rating API: reviews_api.php (POST with task_id, rating, comments, reviewer_user_id)\n";

echo "\nTest completed!\n";
?>