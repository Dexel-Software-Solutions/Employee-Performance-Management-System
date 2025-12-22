<?php
require_once 'config.php';
require_once 'connection.php';

Database::setupConnection();

$result = Database::$connection->query('SHOW TABLES');
echo "Database tables:\n";

while ($row = $result->fetch_row()) {
    echo $row[0] . "\n";
}
?>