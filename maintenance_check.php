<?php
require_once __DIR__ . '/connection.php';

function isMaintenanceMode() {
    try {
        Database::setupConnection();
        $mysqli = Database::$connection;
        
        $result = $mysqli->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_mode'");
        if ($result && $row = $result->fetch_assoc()) {
            return $row['setting_value'] == '1';
        }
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
        
        $result = $mysqli->query("SELECT setting_value FROM system_settings WHERE setting_key = 'maintenance_message'");
        if ($result && $row = $result->fetch_assoc()) {
            return $row['setting_value'];
        }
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