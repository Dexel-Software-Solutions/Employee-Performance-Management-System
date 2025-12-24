<?php
require_once 'connection.php';

function getBestEmployeeOfMonth($month = null, $year = null) {
    if (!$month) $month = date('m');
    if (!$year) $year = date('Y');
    
    Database::setupConnection();
    $conn = Database::$connection;
    
    // Get the best field officer based on average rating and number of completed tasks
    $stmt = $conn->prepare("
        SELECT 
            u.id,
            u.first_name,
            u.last_name,
            u.username,
            COUNT(tr.id) as total_reviews,
            AVG(tr.rating) as avg_rating,
            COUNT(t.id) as completed_tasks
        FROM users u
        JOIN tasks t ON u.id = t.assigned_by_user_id
        JOIN task_reviews tr ON t.id = tr.task_id
        WHERE u.role_id = 3  -- Field Officer role
        AND MONTH(t.completed_date) = ?
        AND YEAR(t.completed_date) = ?
        AND t.status = 'completed'
        GROUP BY u.id, u.first_name, u.last_name, u.username
        HAVING total_reviews > 0
        ORDER BY avg_rating DESC, completed_tasks DESC, total_reviews DESC
        LIMIT 1
    ");
    
    $stmt->bind_param("ii", $month, $year);
    $stmt->execute();
    $result = $stmt->get_result();
    $bestEmployee = $result->fetch_assoc();
    $stmt->close();
    
    return $bestEmployee;
}

function shouldShowBestEmployeePopup($user_id) {
    // Check if we've already shown the popup for this user this month
    $popupKey = "best_field_officer_shown_" . date('Y-m');
    
    // For simplicity, we'll use a session variable
    // In a production environment, you might want to store this in a database
    if (isset($_SESSION[$popupKey]) && $_SESSION[$popupKey]) {
        return false;
    }
    
    // Check if it's the last day of the month or later
    $today = date('j'); // Day of the month
    $daysInMonth = date('t'); // Total days in the month
    
    // Show popup from the 25th onwards
    if ($today >= 25) {
        return true;
    }
    
    return false;
}

function markBestEmployeePopupAsShown() {
    $popupKey = "best_field_officer_shown_" . date('Y-m');
    $_SESSION[$popupKey] = true;
}
?>