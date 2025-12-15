<?php
require_once __DIR__ . '/connection.php';

// CSV export: ?type=users|tasks

Database::setupConnection();
$mysqli = Database::$connection;

$type = $_GET['type'] ?? 'users';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $type . '_export_' . date('Ymd_His') . '.csv"');

$out = fopen('php://output', 'w');

if ($type === 'users') {
    fputcsv($out, ['id','username','email','role_id','status_id','created_at']);
    $rs = $mysqli->query("SELECT id,username,email,role_id,status_id,created_at FROM users ORDER BY id");
    while ($row = $rs->fetch_assoc()) { fputcsv($out, $row); }
    fclose($out); exit;
}

if ($type === 'tasks') {
    fputcsv($out, ['id','title','status','priority','due_date','created_at']);
    $rs = $mysqli->query("SELECT id,title,status,priority,due_date,created_at FROM tasks ORDER BY id");
    while ($row = $rs->fetch_assoc()) { fputcsv($out, $row); }
    fclose($out); exit;
}

fputcsv($out, ['error' => 'unknown type']);
fclose($out);
?>


