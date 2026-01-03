<?php
require_once 'connection.php';
Database::setupConnection();
$conn = Database::$connection;
$result = $conn->query('SELECT DISTINCT status_id FROM users');
echo 'Status IDs in users table:' . PHP_EOL;
while($row = $result->fetch_assoc()) {
    echo $row['status_id'] . PHP_EOL;
}

// Also check status_id values with their counts
echo PHP_EOL . 'Status ID counts:' . PHP_EOL;
$result2 = $conn->query('SELECT status_id, COUNT(*) as count FROM users GROUP BY status_id');
while($row = $result2->fetch_assoc()) {
    echo 'Status ID: ' . $row['status_id'] . ' - Count: ' . $row['count'] . PHP_EOL;
}
?>