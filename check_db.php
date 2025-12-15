<?php
require 'connection.php';

Database::setupConnection();
$conn = Database::$connection;

echo "Connected successfully\n";

// Show tables
$result = $conn->query("SHOW TABLES");
echo "Tables in database:\n";
while ($row = $result->fetch_row()) {
    echo "- " . $row[0] . "\n";
}

// Check if kpi_categories table exists
$result = $conn->query("SHOW TABLES LIKE 'kpi_categories'");
if ($result->num_rows > 0) {
    echo "\nkpi_categories table exists\n";
    
    // Show structure
    $result = $conn->query("DESCRIBE kpi_categories");
    echo "Structure:\n";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
    
    // Show data
    $result = $conn->query("SELECT * FROM kpi_categories");
    echo "Data:\n";
    while ($row = $result->fetch_assoc()) {
        print_r($row);
    }
} else {
    echo "\nkpi_categories table does not exist\n";
}

$conn->close();
?>