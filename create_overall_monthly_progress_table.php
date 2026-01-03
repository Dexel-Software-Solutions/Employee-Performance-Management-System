<?php
require_once 'connection.php';

echo "Creating overall_monthly_progress table and updating kpi_vise_percentage table...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Create overall_monthly_progress table
    $createOverallMonthlyProgressTable = "
        CREATE TABLE IF NOT EXISTS overall_monthly_progress (
            id int NOT NULL AUTO_INCREMENT,
            month_year VARCHAR(7) NOT NULL,
            average_percentage DECIMAL(5,2) NOT NULL,
            employee_count INT NOT NULL,
            total_percentage_sum DECIMAL(10,2) NOT NULL,
            created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_month_year (month_year)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    if ($conn->query($createOverallMonthlyProgressTable)) {
        echo "Successfully created overall_monthly_progress table\n";
    } else {
        echo "Failed to create overall_monthly_progress table: " . $conn->error . "\n";
    }
    
    // Add comment column to kpi_vise_percentage table if it doesn't exist
    $checkColumnQuery = "SHOW COLUMNS FROM kpi_vise_percentage LIKE 'comment'";
    $result = $conn->query($checkColumnQuery);
    
    if ($result->num_rows == 0) {
        $addColumnQuery = "ALTER TABLE kpi_vise_percentage ADD COLUMN comment TEXT";
        if ($conn->query($addColumnQuery)) {
            echo "Successfully added comment column to kpi_vise_percentage table\n";
        } else {
            echo "Failed to add comment column to kpi_vise_percentage table: " . $conn->error . "\n";
        }
    } else {
        echo "Comment column already exists in kpi_vise_percentage table\n";
    }
    
    echo "Database updates completed successfully!\n";
    
} catch (Exception $e) {
    echo "Error updating tables: " . $e->getMessage() . "\n";
}
?>