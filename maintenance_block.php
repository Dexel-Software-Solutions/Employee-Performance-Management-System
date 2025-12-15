<?php
require_once __DIR__ . '/connection.php';

function checkMaintenanceForUsers() {
    try {
        Database::setupConnection();
        $mysqli = Database::$connection;
        
        $result = $mysqli->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_mode'");
        if ($result && $row = $result->fetch_assoc()) {
            if ($row['setting_value'] == '1') {
                $result2 = $mysqli->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_message'");
                $message = 'System is under maintenance. Please try again later.';
                if ($result2 && $row2 = $result2->fetch_assoc()) {
                    $message = $row2['setting_value'];
                }
                include __DIR__ . '/maintenance_page.php';
                exit;
            }
        }
    } catch (Exception $e) {
        // Continue if no maintenance settings
    }
}
?>