<?php
require 'connection.php';

Database::setupConnection();
$conn = Database::$connection;

echo "KPI Categories:\n";
$result = $conn->query("SELECT * FROM kpi_categories");
while ($row = $result->fetch_assoc()) {
    echo $row['id'] . ". " . $row['category_key'] . " - " . $row['category_name'] . "\n";
}

$conn->close();
?>