<?php
require_once 'connection.php';
Database::setupConnection();
$conn = Database::$connection;

// Check if competency_evaluations table exists and has data
$result = $conn->query('SHOW TABLES LIKE "competency_evaluations"');
echo 'competency_evaluations table exists: ' . ($result->num_rows > 0 ? 'Yes' : 'No') . PHP_EOL;

if ($result->num_rows > 0) {
    $result2 = $conn->query('SELECT COUNT(*) as count FROM competency_evaluations');
    $row = $result2->fetch_assoc();
    echo 'Records in competency_evaluations: ' . $row['count'] . PHP_EOL;
}

// Also check monthly_progress_percentage table
$result3 = $conn->query('SHOW TABLES LIKE "monthly_progress_percentage"');
echo 'monthly_progress_percentage table exists: ' . ($result3->num_rows > 0 ? 'Yes' : 'No') . PHP_EOL;

if ($result3->num_rows > 0) {
    $result4 = $conn->query('SELECT COUNT(*) as count FROM monthly_progress_percentage');
    $row2 = $result4->fetch_assoc();
    echo 'Records in monthly_progress_percentage: ' . $row2['count'] . PHP_EOL;
}
?>