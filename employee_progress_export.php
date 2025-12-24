<?php
require_once "connection.php";
require_once "session_check.php";

$format = $_GET['format'] ?? 'excel';
$fromDate = $_GET['from_date'] ?? '';
$toDate = $_GET['to_date'] ?? '';
$validate = $_GET['validate'] ?? '';

// Check if user is logged in and get user data
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];

Database::setupConnection();
$conn = Database::$connection;

// Date validation
if ($validate) {
    header('Content-Type: application/json');
    
    // Check if dates are within valid range (last 12 months)
    $currentDate = date('Y-m-d');
    $oneYearAgo = date('Y-m-d', strtotime('-1 year'));
    
    $isValid = true;
    if ($fromDate && ($fromDate < $oneYearAgo || $fromDate > $currentDate)) {
        $isValid = false;
    }
    if ($toDate && ($toDate < $oneYearAgo || $toDate > $currentDate)) {
        $isValid = false;
    }
    
    echo json_encode(['valid' => $isValid]);
    exit;
}

// Get real employee data from database
$user_full_name = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
$employee_id = $user['id'];
$department = 'General'; // You might want to add department field to users table

// Get KPI completion percentages
$kpiProgress = [];

// For each KPI category, calculate completion percentage
$kpiQuery = "SELECT id, category_key, category_name FROM kpi_categories ORDER BY id";
$kpiResult = $conn->query($kpiQuery);

$totalCompleted = 0;
$totalTasks = 0;

while ($kpi = $kpiResult->fetch_assoc()) {
    $kpiId = $kpi['id'];
    
    // Count total tasks for this KPI assigned to the user
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tasks WHERE assigned_to_user_id = ? AND kpi_category_id = ?");
    $stmt->bind_param("ii", $user_id, $kpiId);
    $stmt->execute();
    $totalResult = $stmt->get_result();
    $kpiTotalTasks = $totalResult->fetch_assoc()['total'];
    
    // Count completed tasks for this KPI
    $stmt = $conn->prepare("SELECT COUNT(*) as completed FROM tasks WHERE assigned_to_user_id = ? AND kpi_category_id = ? AND status = 'completed'");
    $stmt->bind_param("ii", $user_id, $kpiId);
    $stmt->execute();
    $completedResult = $stmt->get_result();
    $kpiCompletedTasks = $completedResult->fetch_assoc()['completed'];
    
    // Calculate percentage
    $percentage = $kpiTotalTasks > 0 ? round(($kpiCompletedTasks / $kpiTotalTasks) * 100) : 0;
    
    // Get actual counts for display
    $kpiProgress[] = [
        'key' => $kpi['category_key'],
        'name' => $kpi['category_name'],
        'percentage' => $percentage,
        'completed' => $kpiCompletedTasks,
        'total' => $kpiTotalTasks
    ];
    
    $totalCompleted += $kpiCompletedTasks;
    $totalTasks += $kpiTotalTasks;
}

// Calculate overall progress
$overallProgress = $totalTasks > 0 ? round(($totalCompleted / $totalTasks) * 100) : 0;

// Simple rating calculation (you might want to improve this)
$avgRating = $overallProgress / 10; // Convert percentage to 10-point scale

$employeeData = [
    'name' => $user_full_name,
    'employee_id' => $employee_id,
    'department' => $department,
    'month' => $fromDate && $toDate ? "$fromDate to $toDate" : date('F Y'),
    'overall_progress' => $overallProgress,
    'avg_rating' => $avgRating,
    'total_tasks' => $totalTasks,
    'completed_tasks' => $totalCompleted,
    'pending_tasks' => $totalTasks - $totalCompleted,
    'monthly_data' => $kpiProgress
];

if ($format === 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="employee_progress_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo "\xEF\xBB\xBF"; // UTF-8 BOM
    echo "<html><body>";
    echo "<table border='1'>";
    echo "<tr><th colspan='2'>Field Officer Progress Report</th></tr>";
    echo "<tr><td>Name</td><td>" . htmlspecialchars($employeeData['name']) . "</td></tr>";
    echo "<tr><td>Field Officer ID</td><td>" . htmlspecialchars($employeeData['employee_id']) . "</td></tr>";
    echo "<tr><td>Department</td><td>" . htmlspecialchars($employeeData['department']) . "</td></tr>";
    echo "<tr><td>Month</td><td>" . htmlspecialchars($employeeData['month']) . "</td></tr>";
    echo "<tr><td>Overall Progress</td><td>{$employeeData['overall_progress']}%</td></tr>";
    echo "<tr><td>Average Rating</td><td>{$employeeData['avg_rating']}/10</td></tr>";
    echo "<tr><td>Total Tasks</td><td>{$employeeData['total_tasks']}</td></tr>";
    echo "<tr><td>Completed Tasks</td><td>{$employeeData['completed_tasks']}</td></tr>";
    echo "<tr><td>Pending Tasks</td><td>{$employeeData['pending_tasks']}</td></tr>";
    echo "<tr><th colspan='2'>Monthly Progress</th></tr>";
    foreach ($employeeData['monthly_data'] as $month) {
        echo "<tr><td>" . htmlspecialchars($month['month']) . "</td><td>{$month['progress']}%</td></tr>";
    }
    echo "</table>";
    echo "</body></html>";
    
} elseif ($format === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="employee_progress_' . date('Y-m-d') . '.csv"');
    
    echo "Field,Value\n";
    echo "Name,{$employeeData['name']}\n";
    echo "Field Officer ID,{$employeeData['employee_id']}\n";
    echo "Department,{$employeeData['department']}\n";
    echo "Month,{$employeeData['month']}\n";
    echo "Overall Progress,{$employeeData['overall_progress']}%\n";
    echo "Average Rating,{$employeeData['avg_rating']}/10\n";
    echo "Total Tasks,{$employeeData['total_tasks']}\n";
    echo "Completed Tasks,{$employeeData['completed_tasks']}\n";
    echo "Pending Tasks,{$employeeData['pending_tasks']}\n";
    echo "\nMonthly Progress\n";
    foreach ($employeeData['monthly_data'] as $month) {
        echo "{$month['month']},{$month['progress']}%\n";
    }
    
} elseif ($format === 'pdf') {
    // For now, redirect to a printable HTML version that can be saved as PDF
    // This avoids PDF generation issues and provides a clean printable report
    header('Location: employee_progress_export.php?format=print');
    exit;
} elseif ($format === 'print') {
    // Printable HTML version
    header('Content-Type: text/html; charset=UTF-8');
    
    echo "<!DOCTYPE html>";
    echo "<html>";
    echo "<head>";
    echo "<title>Field Officer Progress Report</title>";
    echo "<meta charset='UTF-8'>";
    echo "<style>";
    echo "body { font-family: Arial, sans-serif; margin: 20px; max-width: 800px; margin: 0 auto; padding: 20px; }";
    echo "h2 { text-align: center; color: #333; }";
    echo "table { border-collapse: collapse; width: 100%; margin: 20px 0; }";
    echo "th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }";
    echo "th { background-color: #f2f2f2; font-weight: bold; }";
    echo "tr:nth-child(even) { background-color: #f9f9f9; }";
    echo "@media print { body { margin: 0; padding: 10px; } }";
    echo "</style>";
    echo "</head>";
    echo "<body onload='window.print()'>";
    echo "<h2>Field Officer Progress Report</h2>";
    echo "<table>";
    echo "<tr><th colspan='2'>Employee Information</th></tr>";
    echo "<tr><td><strong>Name</strong></td><td>" . htmlspecialchars($employeeData['name']) . "</td></tr>";
    echo "<tr><td><strong>Field Officer ID</strong></td><td>" . htmlspecialchars($employeeData['employee_id']) . "</td></tr>";
    echo "<tr><td><strong>Department</strong></td><td>" . htmlspecialchars($employeeData['department']) . "</td></tr>";
    echo "<tr><td><strong>Month</strong></td><td>" . htmlspecialchars($employeeData['month']) . "</td></tr>";
    echo "<tr><td><strong>Overall Progress</strong></td><td>" . $employeeData['overall_progress'] . "%</td></tr>";
    echo "<tr><td><strong>Average Rating</strong></td><td>" . $employeeData['avg_rating'] . "/10</td></tr>";
    echo "<tr><td><strong>Total Tasks</strong></td><td>" . $employeeData['total_tasks'] . "</td></tr>";
    echo "<tr><td><strong>Completed Tasks</strong></td><td>" . $employeeData['completed_tasks'] . "</td></tr>";
    echo "<tr><td><strong>Pending Tasks</strong></td><td>" . $employeeData['pending_tasks'] . "</td></tr>";
    echo "</table>";
    echo "<table>";
    echo "<tr><th>KPI Category</th><th>Progress</th></tr>";
    foreach ($employeeData['monthly_data'] as $kpi) {
        echo "<tr><td><strong>" . htmlspecialchars($kpi['name']) . "</strong></td><td>" . $kpi['percentage'] . "% (" . $kpi['completed'] . "/" . $kpi['total'] . " tasks)</td></tr>";
    }
    echo "</table>";
    echo "<script>";
    echo "setTimeout(function() { window.close(); }, 5000);";
    echo "</script>";
    echo "</body>";
    echo "</html>";
    exit;
}
?>