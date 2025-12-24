<?php
require_once 'connection.php';

session_start();

// Check if user is authenticated as supervisor
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    http_response_code(401);
    die('Unauthorized - Supervisor access required');
}

$type = $_GET['type'] ?? '';
$format = $_GET['format'] ?? 'excel';
$fromDate = $_GET['from_date'] ?? '';
$toDate = $_GET['to_date'] ?? '';

Database::setupConnection();
$mysqli = Database::$connection;

if ($type === 'employees') {
    // Employee Details Report - Query from database with date filter
    $data = [];
    $headers = ['Name', 'Email', 'Department', 'Role', 'Status', 'Created'];
    
    $query = "
        SELECT 
            CONCAT(u.first_name, ' ', u.last_name) as name,
            u.email,
            u.department,
            r.role_name as role,
            CASE 
                WHEN u.status_id = 1 THEN 'Active'
                WHEN u.status_id = 2 THEN 'Inactive'
                ELSE 'Pending'
            END as status,
            DATE(u.created_at) as created
        FROM users u
        JOIN roles r ON u.role_id = r.id
        WHERE u.role_id = 3
    ";
    
    $params = [];
    $types = '';
    
    if (!empty($fromDate)) {
        $query .= " AND DATE(u.created_at) >= ?";
        $params[] = $fromDate;
        $types .= 's';
    }
    
    if (!empty($toDate)) {
        $query .= " AND DATE(u.created_at) <= ?";
        $params[] = $toDate;
        $types .= 's';
    }
    
    $query .= " ORDER BY u.created_at DESC";
    
    $stmt = $mysqli->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            $row['name'],
            $row['email'],
            $row['department'],
            $row['role'],
            $row['status'],
            $row['created']
        ];
    }
    $stmt->close();
    
    if ($format === 'excel') {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="employee_report_' . date('Y-m-d') . '.xls"');
        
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
        header('Content-Disposition: attachment; filename="employee_report_' . date('Y-m-d') . '.csv"');
        
        echo implode(',', $headers) . "\n";
        foreach ($data as $row) {
            echo implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }
        
    } elseif ($format === 'pdf') {
        header('Content-Type: text/html');
        header('Content-Disposition: attachment; filename="employee_report_' . date('Y-m-d') . '.html"');
        
        echo "<h2>Employee Report</h2><table border='1'><tr>";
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
    }
    
} elseif ($type === 'progress') {
    // Field Officer Progress Report - Query from database with date filter
    $data = [];
    $headers = ['Field Officer Name', 'Department', 'Total Tasks', 'Completed', 'Pending', 'Average Rating', 'Progress %'];
    
    $query = "
        SELECT 
            CONCAT(u.first_name, ' ', u.last_name) as employee_name,
            u.department,
            COUNT(DISTINCT ta.task_id) as total_tasks,
            SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN t.status IN ('draft', 'assigned', 'in_progress', 'submitted') THEN 1 ELSE 0 END) as pending,
            AVG(tr.rating_out_of_10) as avg_rating
        FROM users u
        JOIN task_assignments ta ON ta.user_id = u.id
        JOIN tasks t ON t.id = ta.task_id
        LEFT JOIN task_reviews tr ON tr.task_id = t.id
        WHERE u.role_id = 3
    ";
    
    $params = [];
    $types = '';
    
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
    
    $query .= " GROUP BY u.id, u.first_name, u.last_name, u.department";
    
    $stmt = $mysqli->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $total = (int)$row['total_tasks'];
        $completed = (int)$row['completed'];
        $progress = $total > 0 ? round(($completed / $total) * 100, 1) : 0;
        $avgRating = $row['avg_rating'] ? round($row['avg_rating'], 1) : 0;
        
        $data[] = [
            $row['employee_name'],
            $row['department'],
            $total,
            $completed,
            (int)$row['pending'],
            $avgRating,
            $progress . '%'
        ];
    }
    $stmt->close();
    
    if ($format === 'excel') {
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="progress_report_' . date('Y-m-d') . '.xls"');
        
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
        header('Content-Disposition: attachment; filename="progress_report_' . date('Y-m-d') . '.csv"');
        
        echo implode(',', $headers) . "\n";
        foreach ($data as $row) {
            echo implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }
        
    } elseif ($format === 'pdf') {
        header('Content-Type: text/html');
        header('Content-Disposition: attachment; filename="progress_report_' . date('Y-m-d') . '.html"');
        
        echo "<h2>Progress Report</h2><table border='1'><tr>";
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
    }
    
} else {
    http_response_code(400);
    echo "Invalid report type";
    exit;
}
?>