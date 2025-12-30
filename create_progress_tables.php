<?php
require_once 'connection.php';

echo "Creating new progress tables...\n";

try {
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Create monthly_progress_percentage table
    $createMonthlyProgressTable = "
        CREATE TABLE IF NOT EXISTS monthly_progress_percentage (
            id int NOT NULL AUTO_INCREMENT,
            user_id int NOT NULL,
            month_year VARCHAR(7) NOT NULL,
            percentage DECIMAL(5,2) NOT NULL,
            comment TEXT,
            created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_user_month (user_id, month_year),
            KEY user_id (user_id),
            CONSTRAINT monthly_progress_percentage_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    if ($conn->query($createMonthlyProgressTable)) {
        echo "Successfully created monthly_progress_percentage table\n";
    } else {
        echo "Failed to create monthly_progress_percentage table: " . $conn->error . "\n";
    }
    
    // Create kpi_vise_percentage table
    $createKpiPercentageTable = "
        CREATE TABLE IF NOT EXISTS kpi_vise_percentage (
            id int NOT NULL AUTO_INCREMENT,
            user_id int NOT NULL,
            month_year VARCHAR(7) NOT NULL,
            kpi_category_id int NOT NULL,
            percentage DECIMAL(5,2) NOT NULL,
            created_at timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY unique_user_kpi_month (user_id, kpi_category_id, month_year),
            KEY user_id (user_id),
            KEY kpi_category_id (kpi_category_id),
            CONSTRAINT kpi_vise_percentage_ibfk_1 FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
            CONSTRAINT kpi_vise_percentage_ibfk_2 FOREIGN KEY (kpi_category_id) REFERENCES kpi_categories (id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ";
    
    if ($conn->query($createKpiPercentageTable)) {
        echo "Successfully created kpi_vise_percentage table\n";
    } else {
        echo "Failed to create kpi_vise_percentage table: " . $conn->error . "\n";
    }
    
    echo "All progress tables created successfully!\n";
    
} catch (Exception $e) {
    echo "Error creating tables: " . $e->getMessage() . "\n";
}
?>