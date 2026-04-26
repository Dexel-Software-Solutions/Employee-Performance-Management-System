<?php
/**
 * Debug script to test pre-plan creation
 * Run this to see detailed error messages
 */

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Pre-Plan Creation Debug Tool</h2>";
echo "<hr>";

// Test 1: Check if files exist
echo "<h3>Test 1: File Existence Check</h3>";
$files = [
    'employee-create-task.php',
    'employee-create-preplan-process.php',
    'connection.php',
    'session_check.php',
    'input_validation.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        echo "✅ {$file} exists<br>";
    } else {
        echo "❌ {$file} NOT FOUND<br>";
    }
}

echo "<hr>";

// Test 2: Check database connection
echo "<h3>Test 2: Database Connection</h3>";
try {
    require_once 'connection.php';
    Database::setupConnection();
    $conn = Database::$connection;
    
    if ($conn) {
        echo "✅ Database connected successfully<br>";
        echo "Database: " . $conn->host_info . "<br>";
    } else {
        echo "❌ Database connection failed<br>";
    }
} catch (Exception $e) {
    echo "❌ Database error: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test 3: Check tasks table structure
echo "<h3>Test 3: Tasks Table Structure</h3>";
try {
    $result = $conn->query("SHOW COLUMNS FROM tasks");
    if ($result) {
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Default</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Check if task_date column exists
        $result2 = $conn->query("SHOW COLUMNS FROM tasks LIKE 'task_date'");
        if ($result2 && $result2->num_rows > 0) {
            echo "<br>✅ task_date column exists<br>";
        } else {
            echo "<br>❌ task_date column DOES NOT EXIST - This is required!<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Error checking table: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test 4: Check kpi_categories table
echo "<h3>Test 4: KPI Categories</h3>";
try {
    $result = $conn->query("SELECT * FROM kpi_categories");
    if ($result && $result->num_rows > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Category Key</th><th>Category Name</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category_key']) . "</td>";
            echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<br>✅ Found " . $result->num_rows . " KPI categories<br>";
    } else {
        echo "❌ No KPI categories found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";

// Test 5: Check logged in user
echo "<h3>Test 5: User Session</h3>";
try {
    require_once 'session_check.php';
    $user = checkUserSession(3);
    echo "✅ User logged in: " . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "<br>";
    echo "User ID: " . htmlspecialchars($user['id']) . "<br>";
    echo "Role ID: " . htmlspecialchars($user['role_id']) . "<br>";
} catch (Exception $e) {
    echo "❌ Session error: " . $e->getMessage() . "<br>";
    echo "Please login as an Employee first<br>";
}

echo "<hr>";

// Test 6: Test insert query
echo "<h3>Test 6: Test Database Insert</h3>";
try {
    $testTitle = "Test Task - " . date('Y-m-d H:i:s');
    $testDesc = "This is a test task";
    $testUserId = isset($user['id']) ? $user['id'] : 1;
    $testSupervisorId = 1;
    $testKpiId = 1;
    $testDate = date('Y-m-d', strtotime('+1 month'));
    
    $query = "INSERT INTO tasks (title, description, kpi_category_id, assigned_by_user_id, assigned_to_user_id, priority, task_date, status, created_at, updated_at) 
              VALUES ('$testTitle', '$testDesc', $testKpiId, $testUserId, $testSupervisorId, 'medium', '$testDate', 'pending_approval', NOW(), NOW())";
    
    echo "SQL: " . htmlspecialchars($query) . "<br><br>";
    
    if ($conn->query($query)) {
        $insertId = $conn->insert_id;
        echo "✅ Test task inserted successfully! ID: $insertId<br>";
        
        // Clean up - delete the test task
        $conn->query("DELETE FROM tasks WHERE id = $insertId");
        echo "✅ Test task cleaned up<br>";
    } else {
        echo "❌ Insert failed: " . $conn->error . "<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If all tests pass, try creating a pre-plan again</li>";
echo "<li>Open browser console (F12) and check for JavaScript errors</li>";
echo "<li>Check the Network tab in browser DevTools to see the AJAX request/response</li>";
echo "<li>Look at the response from employee-create-preplan-process.php</li>";
echo "</ol>";

echo "<hr>";
echo "<p><a href='employee-create-task.php'>← Back to Create Pre Plan</a></p>";
?>
