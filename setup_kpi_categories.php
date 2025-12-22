<?php
require_once 'config.php';
require_once 'connection.php';

Database::setupConnection();
$conn = Database::$connection;

// Clear existing KPI categories
$conn->query("DELETE FROM kpi_categories");

// Insert the correct KPI categories as specified by the user
$kpiCategories = [
    ['id' => 1, 'category_key' => 'A', 'category_name' => 'Frugality on resources use', 'description' => 'Efficient use of resources (17/20)', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
    ['id' => 2, 'category_key' => 'B', 'category_name' => 'Productivity', 'description' => 'Work output and efficiency (14/20)', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
    ['id' => 3, 'category_key' => 'C', 'category_name' => 'Creativity', 'description' => 'Innovation and creative solutions (12/20)', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
    ['id' => 4, 'category_key' => 'D', 'category_name' => 'Responsibility', 'description' => 'Accountability and ownership (14/20)', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
    ['id' => 5, 'category_key' => 'E', 'category_name' => 'Team work', 'description' => 'Collaboration and teamwork (12/20)', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
];

foreach ($kpiCategories as $category) {
    $stmt = $conn->prepare("INSERT INTO kpi_categories (id, category_key, category_name, description, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $category['id'], $category['category_key'], $category['category_name'], $category['description'], $category['created_at'], $category['updated_at']);
    $stmt->execute();
    $stmt->close();
}

echo "KPI categories have been set up successfully!\n";

// Display the categories to verify
$result = $conn->query("SELECT * FROM kpi_categories ORDER BY id");
echo "\nCurrent KPI Categories:\n";
echo "ID\tKey\tName\t\t\tDescription\n";
echo "------------------------------------------------------------------------\n";

while ($row = $result->fetch_assoc()) {
    echo $row['id'] . "\t" . $row['category_key'] . "\t" . $row['category_name'] . "\t\t" . $row['description'] . "\n";
}
?>