<?php
require_once 'connection.php';

Database::setupConnection();

// Create competency evaluations table
$createCompetencyTable = "CREATE TABLE IF NOT EXISTS competency_evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    evaluation_month VARCHAR(7) NOT NULL,
    frugality INT NOT NULL CHECK (frugality BETWEEN 1 AND 5),
    productivity INT NOT NULL CHECK (productivity BETWEEN 1 AND 5),
    creativity INT NOT NULL CHECK (creativity BETWEEN 1 AND 5),
    responsibility INT NOT NULL CHECK (responsibility BETWEEN 1 AND 5),
    teamwork INT NOT NULL CHECK (teamwork BETWEEN 1 AND 5),
    evaluated_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_month (user_id, evaluation_month),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (evaluated_by) REFERENCES users(id)
)";

Database::iud($createCompetencyTable);

// Add deadline column to tasks table if not exists
$addDeadlineColumn = "ALTER TABLE tasks ADD COLUMN IF NOT EXISTS deadline DATE";
Database::iud($addDeadlineColumn);

// Add reviewed_at column to tasks table if not exists
$addReviewedAtColumn = "ALTER TABLE tasks ADD COLUMN IF NOT EXISTS reviewed_at TIMESTAMP NULL";
Database::iud($addReviewedAtColumn);

echo "Database tables setup completed successfully!";
?>