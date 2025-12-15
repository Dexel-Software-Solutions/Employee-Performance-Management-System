<?php
require_once __DIR__ . '/connection.php';

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(401);
    exit('Unauthorized');
}

$type = $_GET['type'] ?? 'users';

Database::setupConnection();
$mysqli = Database::$connection;

if ($type === 'users') {
    $result = $mysqli->query("
        SELECT u.username, u.first_name, u.last_name, u.email, u.nic, u.ministry, u.department, 
               u.whatsapp_number, r.role_name, s.status_name, u.created_at
        FROM users u
        JOIN roles r ON u.role_id = r.id
        JOIN user_statuses s ON u.status_id = s.id
        ORDER BY u.created_at DESC
    ");
    
    $filename = 'user_activity_report_' . date('Y-m-d_H-i-s') . '.csv';
    
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Username', 'First Name', 'Last Name', 'Email', 'NIC', 'Ministry', 'Department', 'WhatsApp', 'Role', 'Status', 'Created At']);
    
    while ($row = $result->fetch_assoc()) {
        fputcsv($output, $row);
    }
    
    fclose($output);
    exit;
}

if ($type === 'backup') {
    $backup_dir = __DIR__ . '/backups';
    if (!is_dir($backup_dir)) {
        mkdir($backup_dir, 0755, true);
    }
    
    $filename = 'database_backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backup_dir . '/' . $filename;
    
    // Get actual tables from database
    $result = $mysqli->query("SHOW TABLES");
    $tables = [];
    while ($row = $result->fetch_array()) {
        $tables[] = $row[0];
    }
    
    $sql_content = "-- Database Backup Created: " . date('Y-m-d H:i:s') . "\n\n";
    
    foreach ($tables as $table) {
        $result = $mysqli->query("SHOW CREATE TABLE `$table`");
        if ($result && $row = $result->fetch_array()) {
            $sql_content .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql_content .= $row[1] . ";\n\n";
        }
        
        $result = $mysqli->query("SELECT * FROM `$table`");
        if ($result && $result->num_rows > 0) {
            $sql_content .= "INSERT INTO `$table` VALUES\n";
            $rows = [];
            while ($data_row = $result->fetch_array(MYSQLI_NUM)) {
                $escaped_row = array_map(function($value) use ($mysqli) {
                    return $value === null ? 'NULL' : "'" . $mysqli->real_escape_string($value) . "'";
                }, $data_row);
                $rows[] = '(' . implode(',', $escaped_row) . ')';
            }
            $sql_content .= implode(",\n", $rows) . ";\n\n";
        }
    }
    
    file_put_contents($filepath, $sql_content);
    
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filepath));
    
    readfile($filepath);
    unlink($filepath);
    exit;
}
?>