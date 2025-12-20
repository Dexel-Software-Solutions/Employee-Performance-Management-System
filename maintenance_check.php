<?php
require_once __DIR__ . '/connection.php';

function isMaintenanceMode() {
    try {
        Database::setupConnection();
        $mysqli = Database::$connection;
        
        $settingKey = 'maintenance_mode';
        $stmt = $mysqli->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
        $stmt->bind_param("s", $settingKey);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $row = $result->fetch_assoc()) {
            $stmt->close();
            return $row['setting_value'] == '1';
        }
        $stmt->close();
    } catch (Exception $e) {
        // If table doesn't exist, check file
        $maintenance_file = __DIR__ . '/maintenance.flag';
        return file_exists($maintenance_file);
    }
    return false;
}

function getMaintenanceMessage() {
    try {
        Database::setupConnection();
        $mysqli = Database::$connection;
        
        $settingKey = 'maintenance_message';
        $stmt = $mysqli->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
        $stmt->bind_param("s", $settingKey);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $row = $result->fetch_assoc()) {
            $stmt->close();
            return $row['setting_value'];
        }
        $stmt->close();
    } catch (Exception $e) {
        // Default message
    }
    return 'System is under maintenance. Please try again later.';
}

function checkMaintenance() {
    if (isMaintenanceMode()) {
        $message = getMaintenanceMessage();
        include __DIR__ . '/maintenance_page.php';
        exit;
    }
}
?>