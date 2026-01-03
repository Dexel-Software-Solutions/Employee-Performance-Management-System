<?php
require_once 'connection.php';

/**
 * Calculate and store overall monthly progress for all employees
 * This script should be run after all employee monthly progress percentages are calculated and stored in monthly_progress_percentage table
 */

function calculateOverallMonthlyProgress($monthYear) {
    try {
        Database::setupConnection();
        $conn = Database::$connection;
        
        // Get all monthly progress percentages for the specified month
        $query = "
            SELECT user_id, percentage 
            FROM monthly_progress_percentage 
            WHERE month_year = ?
        ";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $monthYear);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 0) {
            echo "No monthly progress data found for month: $monthYear\n";
            return false;
        }
        
        $totalPercentageSum = 0;
        $employeeCount = 0;
        
        while ($row = $result->fetch_assoc()) {
            $totalPercentageSum += $row['percentage'];
            $employeeCount++;
        }
        
        // Calculate overall average progress
        $overallAverage = ($employeeCount > 0) ? round($totalPercentageSum / $employeeCount, 2) : 0;
        
        // Insert or update the overall monthly progress in the table
        $insertQuery = "
            INSERT INTO overall_monthly_progress (month_year, average_percentage, employee_count, total_percentage_sum)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                average_percentage = VALUES(average_percentage),
                employee_count = VALUES(employee_count),
                total_percentage_sum = VALUES(total_percentage_sum),
                updated_at = CURRENT_TIMESTAMP
        ";
        
        $insertStmt = $conn->prepare($insertQuery);
        $insertStmt->bind_param('sdds', $monthYear, $overallAverage, $employeeCount, $totalPercentageSum);
        
        if ($insertStmt->execute()) {
            echo "Successfully calculated and stored overall monthly progress for $monthYear:\n";
            echo "- Employee Count: $employeeCount\n";
            echo "- Total Percentage Sum: $totalPercentageSum\n";
            echo "- Overall Average: $overallAverage%\n";
            return true;
        } else {
            echo "Failed to insert overall monthly progress: " . $conn->error . "\n";
            return false;
        }
        
    } catch (Exception $e) {
        echo "Error calculating overall monthly progress: " . $e->getMessage() . "\n";
        return false;
    }
}

// If this script is run directly, calculate for a specific month
if (basename($_SERVER['SCRIPT_NAME']) == basename(__FILE__)) {
    $monthYear = $_GET['month_year'] ?? date('Y-m'); // Default to current month if not provided
    
    echo "Calculating overall monthly progress for: $monthYear\n";
    calculateOverallMonthlyProgress($monthYear);
}

/**
 * Function to get the appropriate comment based on progress percentage
 * @param float $percentage
 * @return string
 */
function getProgressComment($percentage) {
    if ($percentage >= 80 && $percentage <= 100) {
        return "I'm Excellent";
    } elseif ($percentage >= 60 && $percentage < 80) {
        return "I'm Good";
    } elseif ($percentage >= 40 && $percentage < 60) {
        return "I'm Average";
    } elseif ($percentage >= 0 && $percentage < 40) {
        return "I'm Poor";
    } else {
        return "Invalid percentage";
    }
}

/**
 * Calculate individual employee's KPI-wise progress and store it
 * This should be called when tasks are approved and reviewed by supervisor
 */
function calculateKpiWiseProgress($userId, $monthYear) {
    try {
        Database::setupConnection();
        $conn = Database::$connection;
        
        // Get all KPI categories
        $kpiQuery = "SELECT id, name FROM kpi_categories";
        $kpiResult = $conn->query($kpiQuery);
        
        if (!$kpiResult || $kpiResult->num_rows == 0) {
            echo "No KPI categories found.\n";
            return false;
        }
        
        $kpiProgresses = [];
        
        while ($kpiRow = $kpiResult->fetch_assoc()) {
            $kpiId = $kpiRow['id'];
            $kpiName = $kpiRow['name'];
            
            // Get all tasks for this user and KPI category for the specified month
            $taskQuery = "
                SELECT t.id, t.status
                FROM tasks t
                LEFT JOIN task_reviews tr ON t.id = tr.task_id
                WHERE t.assigned_to_user_id = ? 
                AND t.kpi_category_id = ?
                AND DATE_FORMAT(t.created_at, '%Y-%m') = ?
            ";
            
            $taskStmt = $conn->prepare($taskQuery);
            $taskStmt->bind_param('iis', $userId, $kpiId, $monthYear);
            $taskStmt->execute();
            $taskResult = $taskStmt->get_result();
            
            $totalTasks = 0;
            $completedTasks = 0;
            
            while ($taskRow = $taskResult->fetch_assoc()) {
                $totalTasks++;
                
                // Check if the task is completed and has been reviewed by supervisor
                if ($taskRow['status'] == 'completed') {
                    // Check if the task has been reviewed by a supervisor
                    $reviewCheckQuery = "
                        SELECT COUNT(*) as review_count
                        FROM task_reviews tr
                        JOIN users u ON tr.reviewer_user_id = u.id
                        WHERE tr.task_id = ? AND u.role_id = 2
                    ";
                    
                    $reviewStmt = $conn->prepare($reviewCheckQuery);
                    $reviewStmt->bind_param('i', $taskRow['id']);
                    $reviewStmt->execute();
                    $reviewResult = $reviewStmt->get_result();
                    $reviewCount = $reviewResult->fetch_assoc()['review_count'];
                    
                    if ($reviewCount > 0) {
                        $completedTasks++;
                    }
                }
            }
            
            // Calculate percentage for this KPI
            $percentage = ($totalTasks > 0) ? round(($completedTasks / $totalTasks) * 100, 2) : 0;
            
            // Store KPI-wise progress
            $insertKpiQuery = "
                INSERT INTO kpi_vise_percentage (user_id, month_year, kpi_category_id, percentage, comment)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                    percentage = VALUES(percentage),
                    comment = VALUES(comment),
                    updated_at = CURRENT_TIMESTAMP
            ";
            
            $comment = getProgressComment($percentage);
            $insertKpiStmt = $conn->prepare($insertKpiQuery);
            $insertKpiStmt->bind_param('isids', $userId, $monthYear, $kpiId, $percentage, $comment);
            
            if ($insertKpiStmt->execute()) {
                $kpiProgresses[] = [
                    'kpi_id' => $kpiId,
                    'kpi_name' => $kpiName,
                    'percentage' => $percentage,
                    'comment' => $comment
                ];
                echo "Stored KPI progress for $kpiName: $percentage% (Comment: $comment)\n";
            } else {
                echo "Failed to store KPI progress for $kpiName: " . $conn->error . "\n";
            }
        }
        
        return $kpiProgresses;
    } catch (Exception $e) {
        echo "Error calculating KPI-wise progress: " . $e->getMessage() . "\n";
        return false;
    }
}

/**
 * Calculate individual employee's monthly progress based on KPI percentages
 * This should be called after KPI-wise progress is calculated
 */
function calculateMonthlyProgress($userId, $monthYear) {
    try {
        Database::setupConnection();
        $conn = Database::$connection;
        
        // Get all KPI percentages for this user for the specified month
        $kpiQuery = "
            SELECT percentage
            FROM kpi_vise_percentage
            WHERE user_id = ? AND month_year = ?
        ";
        
        $kpiStmt = $conn->prepare($kpiQuery);
        $kpiStmt->bind_param('is', $userId, $monthYear);
        $kpiStmt->execute();
        $kpiResult = $kpiStmt->get_result();
        
        if ($kpiResult->num_rows == 0) {
            echo "No KPI progress data found for user $userId in month $monthYear\n";
            return false;
        }
        
        $totalPercentage = 0;
        $kpiCount = 0;
        
        while ($row = $kpiResult->fetch_assoc()) {
            $totalPercentage += $row['percentage'];
            $kpiCount++;
        }
        
        // Calculate monthly progress: sum of KPI percentages / (number of KPIs * 100) * 100
        $monthlyProgress = ($kpiCount > 0) ? round($totalPercentage / $kpiCount, 2) : 0;
        
        // Store monthly progress
        $insertMonthlyQuery = "
            INSERT INTO monthly_progress_percentage (user_id, month_year, percentage, comment)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                percentage = VALUES(percentage),
                comment = VALUES(comment),
                updated_at = CURRENT_TIMESTAMP
        ";
        
        $comment = getProgressComment($monthlyProgress);
        $insertMonthlyStmt = $conn->prepare($insertMonthlyQuery);
        $insertMonthlyStmt->bind_param('isds', $userId, $monthYear, $monthlyProgress, $comment);
        
        if ($insertMonthlyStmt->execute()) {
            echo "Stored monthly progress for user $userId in month $monthYear: $monthlyProgress% (Comment: $comment)\n";
            return $monthlyProgress;
        } else {
            echo "Failed to store monthly progress: " . $conn->error . "\n";
            return false;
        }
        
    } catch (Exception $e) {
        echo "Error calculating monthly progress: " . $e->getMessage() . "\n";
        return false;
    }
}

?>