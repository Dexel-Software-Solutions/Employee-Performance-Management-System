<?php
require_once 'connection.php';

Database::setupConnection();

// Check if the users table exists and get its structure
$tableExists = Database::$connection->query("SHOW TABLES LIKE 'users'");

if ($tableExists->num_rows == 0) {
    echo "Users table does not exist\n";
} else {
    echo "Users table exists. Columns:\n";
    $result = Database::$connection->query('DESCRIBE users');
    while ($row = $result->fetch_assoc()) {
        echo "- " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
}
?>