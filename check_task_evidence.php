<?php
require_once 'config.php';
require_once 'connection.php';

Database::setupConnection();

$result = Database::$connection->query('SHOW TABLES LIKE "task_evidence"');
if ($result->num_rows > 0) {
    echo "Task Evidence table exists\n";
    $result = Database::$connection->query('DESCRIBE task_evidence');
    echo "Fields: ";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . ' ';
    }
    echo "\n";
} else {
    echo "Task Evidence table does not exist\n";
}
?>