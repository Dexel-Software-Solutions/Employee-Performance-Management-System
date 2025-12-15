<?php
$format = $_GET['format'] ?? 'excel';
$fromDate = $_GET['from_date'] ?? '';
$toDate = $_GET['to_date'] ?? '';
$validate = $_GET['validate'] ?? '';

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

// Sample employee progress data
$employeeData = [
    'name' => 'Sarah Johnson',
    'employee_id' => 'EMP001',
    'department' => 'IT Department',
    'month' => $fromDate && $toDate ? "$fromDate to $toDate" : date('F Y'),
    'overall_progress' => 75,
    'avg_rating' => 8.5,
    'total_tasks' => 15,
    'completed_tasks' => 12,
    'pending_tasks' => 3,
    'monthly_data' => [
        ['month' => 'June', 'progress' => 70],
        ['month' => 'July', 'progress' => 50],
        ['month' => 'August', 'progress' => 90],
        ['month' => 'September', 'progress' => 40],
        ['month' => 'October', 'progress' => 60],
        ['month' => 'November', 'progress' => 80]
    ]
];

if ($format === 'excel') {
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="employee_progress_' . date('Y-m-d') . '.xls"');
    header('Pragma: no-cache');
    header('Expires: 0');
    
    echo "\xEF\xBB\xBF"; // UTF-8 BOM
    echo "<html><body>";
    echo "<table border='1'>";
    echo "<tr><th colspan='2'>Employee Progress Report</th></tr>";
    echo "<tr><td>Name</td><td>" . htmlspecialchars($employeeData['name']) . "</td></tr>";
    echo "<tr><td>Employee ID</td><td>" . htmlspecialchars($employeeData['employee_id']) . "</td></tr>";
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
    echo "Employee ID,{$employeeData['employee_id']}\n";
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
    header('Content-Type: text/html');
    header('Content-Disposition: attachment; filename="employee_progress_' . date('Y-m-d') . '.html"');
    
    echo "<h2>Employee Progress Report</h2>";
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th colspan='2' style='background-color: #f0f0f0;'>Employee Information</th></tr>";
    echo "<tr><td><strong>Name</strong></td><td>{$employeeData['name']}</td></tr>";
    echo "<tr><td><strong>Employee ID</strong></td><td>{$employeeData['employee_id']}</td></tr>";
    echo "<tr><td><strong>Department</strong></td><td>{$employeeData['department']}</td></tr>";
    echo "<tr><td><strong>Month</strong></td><td>{$employeeData['month']}</td></tr>";
    echo "<tr><td><strong>Overall Progress</strong></td><td>{$employeeData['overall_progress']}%</td></tr>";
    echo "<tr><td><strong>Average Rating</strong></td><td>{$employeeData['avg_rating']}/10</td></tr>";
    echo "<tr><td><strong>Total Tasks</strong></td><td>{$employeeData['total_tasks']}</td></tr>";
    echo "<tr><td><strong>Completed Tasks</strong></td><td>{$employeeData['completed_tasks']}</td></tr>";
    echo "<tr><td><strong>Pending Tasks</strong></td><td>{$employeeData['pending_tasks']}</td></tr>";
    echo "<tr><th colspan='2' style='background-color: #f0f0f0;'>Monthly Progress</th></tr>";
    foreach ($employeeData['monthly_data'] as $month) {
        echo "<tr><td><strong>{$month['month']}</strong></td><td>{$month['progress']}%</td></tr>";
    }
    echo "</table>";
}
?>