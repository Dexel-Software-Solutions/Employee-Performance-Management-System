<?php
require_once 'config.php';
require_once 'connection.php';

Database::setupConnection();

$result = Database::$connection->query('DESCRIBE tasks');
echo "Tasks table structure:\n";
echo "Field\t\tType\t\tNull\tKey\tDefault\tExtra\n";
echo "----------------------------------------------------------------\n";

while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . "\t\t" . $row['Type'] . "\t" . $row['Null'] . "\t" . $row['Key'] . "\t" . ($row['Default'] ?? 'NULL') . "\t" . $row['Extra'] . "\n";
}
?>