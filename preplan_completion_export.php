<?php
require "connection.php";
require "session_check.php";

// Check if user is logged in and get user data
$user = checkUserSession(3); // Field Officer role required
$user_id = $user['id'];

Database::setupConnection();
$conn = Database::$connection;

// Get format from request
$format = $_GET['format'] ?? 'pdf';

// Get KPI completion percentages
$kpiProgress = [];

// For each KPI category, calculate completion percentage
$kpiQuery = "SELECT id, category_key, category_name FROM kpi_categories ORDER BY id";
$kpiResult = $conn->query($kpiQuery);

while ($kpi = $kpiResult->fetch_assoc()) {
    $kpiId = $kpi['id'];
    
    // Count total approved tasks for this KPI
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tasks WHERE assigned_by_user_id = ? AND kpi_category_id = ? AND status = 'approved'");
    $stmt->bind_param("ii", $user_id, $kpiId);
    $stmt->execute();
    $totalResult = $stmt->get_result();
    $totalTasks = $totalResult->fetch_assoc()['total'];
    
    // Count tasks with evidence submitted
    $stmt = $conn->prepare("SELECT COUNT(*) as completed FROM tasks t LEFT JOIN task_evidence te ON t.id = te.task_id WHERE t.assigned_by_user_id = ? AND t.kpi_category_id = ? AND t.status = 'approved' AND te.id IS NOT NULL");
    $stmt->bind_param("ii", $user_id, $kpiId);
    $stmt->execute();
    $completedResult = $stmt->get_result();
    $completedTasks = $completedResult->fetch_assoc()['completed'];
    
    // Calculate percentage
    $percentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
    
    // Get actual counts for display
    $kpiProgress[] = [
        'key' => $kpi['category_key'],
        'name' => $kpi['category_name'],
        'percentage' => $percentage,
        'completed' => $completedTasks,
        'total' => $totalTasks
    ];
}

// Calculate overall progress
$totalCompleted = array_sum(array_column($kpiProgress, 'completed'));
$totalTasks = array_sum(array_column($kpiProgress, 'total'));
$overallProgress = $totalTasks > 0 ? round(($totalCompleted / $totalTasks) * 100) : 0;

// Get current month for display
$currentMonth = date('F Y');

// Get user information
$userName = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
$userEmail = htmlspecialchars($user['email']);

if ($format === 'pdf') {
    // Set headers for PDF download
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="Pre_Plan_Completion_Progress_' . date('Y-m-d') . '.pdf"');
    
    // For simplicity, we'll generate HTML that can be converted to PDF
    // In a real application, you would use a library like TCPDF or mPDF
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Pre Plan Completion Progress</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            h1, h2 { color: #333; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
            .progress-bar { 
                height: 20px; 
                background-color: #f0f0f0; 
                border-radius: 10px; 
                overflow: hidden; 
            }
            .progress-fill { 
                height: 100%; 
                background-color: #4CAF50; 
                text-align: center; 
                line-height: 20px; 
                color: white; 
                font-size: 12px;
            }
            .footer { margin-top: 30px; font-size: 12px; color: #666; }
        </style>
    </head>
    <body>
        <h1>Pre Plan Completion Progress Report</h1>
        <p><strong>Field Officer:</strong> $userName</p>
        <p><strong>Email:</strong> $userEmail</p>
        <p><strong>Month:</strong> $currentMonth</p>
        <p><strong>Overall Progress:</strong> $overallProgress%</p>
        
        <h2>KPI Completion Progress</h2>
        <table>
            <thead>
                <tr>
                    <th>KPI</th>
                    <th>Description</th>
                    <th>Progress</th>
                    <th>Percentage</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>";
            
    foreach ($kpiProgress as $kpi) {
        $status = '';
        if ($kpi['percentage'] >= 80) {
            $status = 'Excellent';
            $barColor = '#4CAF50';
        } elseif ($kpi['percentage'] >= 60) {
            $status = 'Good';
            $barColor = '#2196F3';
        } elseif ($kpi['percentage'] >= 40) {
            $status = 'Fair';
            $barColor = '#FF9800';
        } else {
            $status = 'Poor';
            $barColor = '#F44336';
        }
        
        echo "<tr>
                <td>{$kpi['key']}</td>
                <td>{$kpi['name']}</td>
                <td>{$kpi['completed']}/{$kpi['total']}</td>
                <td>
                    <div class='progress-bar'>
                        <div class='progress-fill' style='width: {$kpi['percentage']}%; background-color: $barColor;'>
                            {$kpi['percentage']}%
                        </div>
                    </div>
                </td>
                <td>$status</td>
            </tr>";
    }
    
    echo "</tbody>
        </table>
        
        <div class='footer'>
            <p>Generated on " . date('Y-m-d H:i:s') . "</p>
            <p>This report shows your Pre Plan completion progress for the month of $currentMonth</p>
        </div>
    </body>
    </html>";
    
} elseif ($format === 'excel') {
    // Excel export
    header('Content-Type: application/vnd.ms-excel');
    header('Content-Disposition: attachment; filename="Pre_Plan_Completion_Progress_' . date('Y-m-d') . '.xls"');
    
    echo "<table border='1'>
            <tr>
                <th colspan='5'>Pre Plan Completion Progress Report</th>
            </tr>
            <tr>
                <td><strong>Field Officer:</strong></td>
                <td colspan='4'>$userName</td>
            </tr>
            <tr>
                <td><strong>Email:</strong></td>
                <td colspan='4'>$userEmail</td>
            </tr>
            <tr>
                <td><strong>Month:</strong></td>
                <td colspan='4'>$currentMonth</td>
            </tr>
            <tr>
                <td><strong>Overall Progress:</strong></td>
                <td colspan='4'>$overallProgress%</td>
            </tr>
            <tr>
                <th>KPI</th>
                <th>Description</th>
                <th>Progress</th>
                <th>Percentage</th>
                <th>Status</th>
            </tr>";
            
    foreach ($kpiProgress as $kpi) {
        $status = '';
        if ($kpi['percentage'] >= 80) {
            $status = 'Excellent';
        } elseif ($kpi['percentage'] >= 60) {
            $status = 'Good';
        } elseif ($kpi['percentage'] >= 40) {
            $status = 'Fair';
        } else {
            $status = 'Poor';
        }
        
        echo "<tr>
                <td>{$kpi['key']}</td>
                <td>{$kpi['name']}</td>
                <td>{$kpi['completed']}/{$kpi['total']}</td>
                <td>{$kpi['percentage']}%</td>
                <td>$status</td>
            </tr>";
    }
    
    echo "</table>";
    
} else {
    // CSV export
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Pre_Plan_Completion_Progress_' . date('Y-m-d') . '.csv"');
    
    $output = fopen('php://output', 'w');
    
    fputcsv($output, ['Pre Plan Completion Progress Report']);
    fputcsv($output, ['Field Officer', $userName]);
    fputcsv($output, ['Email', $userEmail]);
    fputcsv($output, ['Month', $currentMonth]);
    fputcsv($output, ['Overall Progress', $overallProgress . '%']);
    fputcsv($output, []);
    fputcsv($output, ['KPI', 'Description', 'Progress', 'Percentage', 'Status']);
    
    foreach ($kpiProgress as $kpi) {
        $status = '';
        if ($kpi['percentage'] >= 80) {
            $status = 'Excellent';
        } elseif ($kpi['percentage'] >= 60) {
            $status = 'Good';
        } elseif ($kpi['percentage'] >= 40) {
            $status = 'Fair';
        } else {
            $status = 'Poor';
        }
        
        fputcsv($output, [
            $kpi['key'],
            $kpi['name'],
            $kpi['completed'] . '/' . $kpi['total'],
            $kpi['percentage'] . '%',
            $status
        ]);
    }
    
    fclose($output);
}
?>