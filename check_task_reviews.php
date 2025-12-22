<?php
require_once 'config.php';
require_once 'connection.php';

Database::setupConnection();

$result = Database::$connection->query('DESCRIBE task_reviews');
if ($result) {
    echo "Task Reviews table exists\n";
    echo "Fields:\n";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "Task Reviews table does not exist\n";
}
?>