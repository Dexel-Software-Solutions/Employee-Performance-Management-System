<?php
require_once 'session_check.php';
require_once 'connection.php';

$user = checkUserSession(2); // Supervisor role only

Database::setupConnection();
$mysqli = Database::$connection;

$type = $_GET['type'] ?? 'progress';
$format = $_GET['format'] ?? 'excel';
$fromDate = $_GET['from_date'] ?? '';
$toDate = $_GET['to_date'] ?? '';

if ($type === 'progress') {
    // Employee Progress Report - Historical data
    $data = [];
    $headers = ['Employee Name', 'Department', 'Month', 'Overall Progress %', 'KPI 1 Progress', 'KPI 2 Progress', 'KPI 3 Progress', 'KPI 4 Progress', 'KPI 5 Progress', 'Tasks Completed', 'Tasks Total'];
    
    // Check if competency_evaluations table exists
    $tableCheck = $mysqli->query("SHOW TABLES LIKE 'competency_evaluations'");
    
    if ($tableCheck && $tableCheck->num_rows > 0) {
        $query = "
            SELECT 
                u.id,
                CONCAT(u.first_name, ' ', u.last_name) as employee_name,
                u.department,
                DATE_FORMAT(ce.created_at, '%Y-%m') as month,
                CEIL(
                    (COALESCE(ce.frugality, 0) + 
                    COALESCE(ce.productivity, 0) + 
                    COALESCE(ce.creativity, 0) + 
                    COALESCE(ce.responsibility, 0) + 
                    COALESCE(ce.teamwork, 0)) / 5 * 20
                ) as overall_progress,
                CEIL(COALESCE(ce.frugality, 0) * 20) as frugality_progress,
                CEIL(COALESCE(ce.productivity, 0) * 20) as productivity_progress,
                CEIL(COALESCE(ce.creativity, 0) * 20) as creativity_progress,
                CEIL(COALESCE(ce.responsibility, 0) * 20) as responsibility_progress,
                CEIL(COALESCE(ce.teamwork, 0) * 20) as teamwork_progress,
                (SELECT COUNT(*) FROM tasks t WHERE t.assigned_by_user_id = u.id AND t.status = 'completed' AND DATE_FORMAT(t.created_at, '%Y-%m') = DATE_FORMAT(ce.created_at, '%Y-%m')) as tasks_completed,
                (SELECT COUNT(*) FROM tasks t WHERE t.assigned_by_user_id = u.id AND DATE_FORMAT(t.created_at, '%Y-%m') = DATE_FORMAT(ce.created_at, '%Y-%m')) as tasks_total
            FROM users u
            LEFT JOIN competency_evaluations ce ON ce.user_id = u.id
            WHERE u.role_id = 3
        ";
    } else {
        // Fallback query without competency evaluations
        $query = "
            SELECT 
                u.id,
                CONCAT(u.first_name, ' ', u.last_name) as employee_name,
                u.department,
                DATE_FORMAT(t.created_at, '%Y-%m') as month,
                0 as overall_progress,
                0 as frugality_progress,
                0 as productivity_progress,
                0 as creativity_progress,
                0 as responsibility_progress,
                0 as teamwork_progress,
                (SELECT COUNT(*) FROM tasks t2 WHERE t2.assigned_by_user_id = u.id AND t2.status = 'completed' AND DATE_FORMAT(t2.created_at, '%Y-%m') = DATE_FORMAT(t.created_at, '%Y-%m')) as tasks_completed,
                (SELECT COUNT(*) FROM tasks t2 WHERE t2.assigned_by_user_id = u.id AND DATE_FORMAT(t2.created_at, '%Y-%m') = DATE_FORMAT(t.created_at, '%Y-%m')) as tasks_total
            FROM users u
            LEFT JOIN tasks t ON t.assigned_by_user_id = u.id
            WHERE u.role_id = 3
            GROUP BY u.id, u.first_name, u.last_name, u.department, DATE_FORMAT(t.created_at, '%Y-%m')
        ";
    }
    
    $params = [];
    $types = '';
    
    if ($tableCheck && $tableCheck->num_rows > 0) {
        // For competency evaluations query
        if (!empty($fromDate)) {
            $query .= " AND DATE(ce.created_at) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        
        if (!empty($toDate)) {
            $query .= " AND DATE(ce.created_at) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }
        
        $query .= " ORDER BY u.first_name, u.last_name, ce.created_at DESC";
    } else {
        // For fallback query
        if (!empty($fromDate)) {
            $query .= " AND DATE(t.created_at) >= ?";
            $params[] = $fromDate;
            $types .= 's';
        }
        
        if (!empty($toDate)) {
            $query .= " AND DATE(t.created_at) <= ?";
            $params[] = $toDate;
            $types .= 's';
        }
        
        $query .= " ORDER BY u.first_name, u.last_name, t.created_at DESC";
    }
    
    $stmt = $mysqli->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            $row['employee_name'],
            $row['department'],
            $row['month'],
            $row['overall_progress'] . '%',
            $row['frugality_progress'] . '%',
            $row['productivity_progress'] . '%',
            $row['creativity_progress'] . '%',
            $row['responsibility_progress'] . '%',
            $row['teamwork_progress'] . '%',
            $row['tasks_completed'],
            $row['tasks_total']
        ];
    }
    $stmt->close();
    
    if ($format === 'excel') {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="employee_progress_report_' . date('Y-m-d') . '.xls"');
        
        echo "<table border='1'><tr>";
        foreach ($headers as $header) {
            echo "<th>$header</th>";
        }
        echo "</tr>";
        
        foreach ($data as $row) {
            echo "<tr>";
            foreach ($row as $cell) {
                echo "<td>" . htmlspecialchars($cell) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
        
    } elseif ($format === 'csv') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="employee_progress_report_' . date('Y-m-d') . '.csv"');
        
        echo implode(',', $headers) . "\n";
        foreach ($data as $row) {
            echo implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }
        
    } elseif ($format === 'pdf') {
        // Create HTML content for PDF
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Employee Progress Report</title>
            <style>
                body { font-family: Arial, sans-serif; }
                table { border-collapse: collapse; width: 100%; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
            </style>
        </head>
        <body>
            <h2>Employee Progress Report</h2>
            <table>
                <tr>';
        foreach ($headers as $header) {
            $html .= '<th>' . $header . '</th>';
        }
        $html .= '</tr>';
        
        foreach ($data as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $html .= '<td>' . htmlspecialchars($cell) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table>
        </body>
        </html>';
        
        // Output HTML that can be saved as PDF from browser
        header('Content-Type: text/html');
        header('Content-Disposition: attachment; filename="employee_progress_report_' . date('Y-m-d') . '.html"');
        echo $html;
    }
}
?>