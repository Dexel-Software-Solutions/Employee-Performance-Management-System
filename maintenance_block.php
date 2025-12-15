<?php
require_once __DIR__ . '/connection.php';

function checkMaintenanceForUsers() {
    try {
        Database::setupConnection();
        $mysqli = Database::$connection;
        
        $stmt = $mysqli->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
        $settingKey = 'maintenance_mode';
        $stmt->bind_param("s", $settingKey);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $row = $result->fetch_assoc()) {
            if ($row['setting_value'] == '1') {
                $settingKey2 = 'maintenance_message';
                $stmt2 = $mysqli->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
                $stmt2->bind_param("s", $settingKey2);
                $stmt2->execute();
                $result2 = $stmt2->get_result();
                $message = 'System is under maintenance. Please try again later.';
                if ($result2 && $row2 = $result2->fetch_assoc()) {
                    $message = $row2['setting_value'];
                }
                $stmt2->close();
                include __DIR__ . '/maintenance_page.php';
                exit;
            }
        }
        $stmt->close();
    } catch (Exception $e) {
        // Continue if no maintenance settings
    }
}
?>