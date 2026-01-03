<?php
require_once 'connection.php';
Database::setupConnection();
$conn = Database::$connection;

// Check what data exists in monthly_progress_percentage
$currentMonth = date('Y-m');
echo 'Current month: ' . $currentMonth . PHP_EOL;

$result = $conn->query('SELECT COUNT(*) as total FROM monthly_progress_percentage');
$total = $result->fetch_assoc()['total'];
echo 'Total records in monthly_progress_percentage: ' . $total . PHP_EOL;

$result2 = $conn->query("SELECT COUNT(*) as current_month_count FROM monthly_progress_percentage WHERE month_year = '$currentMonth'");
$currentMonthCount = $result2->fetch_assoc()['current_month_count'];
echo 'Records for current month (' . $currentMonth . '): ' . $currentMonthCount . PHP_EOL;

if($currentMonthCount > 0) {
    $result3 = $conn->query("SELECT mpp.*, CONCAT(u.first_name, ' ', u.last_name) as name, u.status_id FROM monthly_progress_percentage mpp JOIN users u ON mpp.user_id = u.id WHERE mpp.month_year = '$currentMonth' LIMIT 5");
    echo PHP_EOL . 'Sample records:' . PHP_EOL;
    while($row = $result3->fetch_assoc()) {
        echo 'ID: ' . $row['id'] . ', User: ' . $row['name'] . ', Status: ' . $row['status_id'] . ', Percentage: ' . $row['percentage'] . ', Month: ' . $row['month_year'] . PHP_EOL;
    }
} else {
    echo PHP_EOL . 'No records for current month. Checking all months:' . PHP_EOL;
    $result4 = $conn->query("SELECT DISTINCT month_year FROM monthly_progress_percentage ORDER BY month_year DESC LIMIT 10");
    while($row = $result4->fetch_assoc()) {
        echo 'Month: ' . $row['month_year'] . PHP_EOL;
    }
}
?>