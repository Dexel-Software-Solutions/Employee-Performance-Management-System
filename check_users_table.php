<?php
require_once 'connection.php';
Database::setupConnection();
$conn = Database::$connection;
$result = $conn->query('DESCRIBE users');
echo 'Users table structure:' . PHP_EOL;
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . ' - ' . $row['Type'] . ' - ' . ($row['Null'] === 'YES' ? 'NULL' : 'NOT NULL') . PHP_EOL;
}
?>