<?php
require_once 'session_check.php';
require_once 'connection.php';
require_once 'best_employee_popup.php';

header('Content-Type: application/json');

try {
    // Allow any authenticated user
    $user = checkUserSession();
    $user_id = $user['id'];
    
    $action = $_GET['action'] ?? '';
    
    Database::setupConnection();
    
    switch ($action) {
        case 'check_best_employee_popup':
            // Check if we should show the best field officer popup
            $showPopup = shouldShowBestEmployeePopup($user_id);
            $bestEmployee = null;
            
            if ($showPopup) {
                // Get the best field officer of the current month
                $bestEmployee = getBestEmployeeOfMonth();
            }
            
            echo json_encode([
                'success' => true,
                'showPopup' => $showPopup && $bestEmployee,
                'bestEmployee' => $bestEmployee
            ]);
            break;
            
        case 'mark_best_employee_popup_shown':
            // Mark the popup as shown for this user
            markBestEmployeePopupAsShown();
            
            echo json_encode([
                'success' => true,
                'message' => 'Popup marked as shown'
            ]);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>