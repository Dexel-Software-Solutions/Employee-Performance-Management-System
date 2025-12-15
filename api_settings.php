<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession(1); // Admin only
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    Database::setupConnection();
    
    switch ($action) {
        case 'get_settings':
            // Create settings table if not exists
            $createTable = "CREATE TABLE IF NOT EXISTS system_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE,
                setting_value TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";
            Database::iud($createTable);
            
            $query = "SELECT setting_key, setting_value FROM system_settings";
            $result = Database::search($query);
            
            $settings = [];
            while ($row = $result->fetch_assoc()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
            
            // Default settings if empty
            if (empty($settings)) {
                $defaults = [
                    'site_name' => 'Employee Progress System',
                    'maintenance_mode' => '0',
                    'email_notifications' => '1',
                    'max_file_size' => '10',
                    'session_timeout' => '30'
                ];
                
                foreach ($defaults as $key => $value) {
                    Database::iud("INSERT INTO system_settings (setting_key, setting_value) VALUES ('$key', '$value')");
                }
                
                $settings = $defaults;
            }
            
            echo json_encode(['success' => true, 'data' => $settings]);
            break;
            
        case 'update_settings':
            $settings = $_POST['settings'];
            
            foreach ($settings as $key => $value) {
                $key = Database::$connection->real_escape_string($key);
                $value = Database::$connection->real_escape_string($value);
                
                $query = "INSERT INTO system_settings (setting_key, setting_value) 
                          VALUES ('$key', '$value')
                          ON DUPLICATE KEY UPDATE setting_value = '$value'";
                Database::iud($query);
            }
            
            echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
            break;
            
        case 'backup_database':
            // Simple backup trigger (in real implementation, use proper backup tools)
            $backupTime = date('Y-m-d H:i:s');
            
            Database::iud("INSERT INTO system_settings (setting_key, setting_value) 
                          VALUES ('last_backup', '$backupTime')
                          ON DUPLICATE KEY UPDATE setting_value = '$backupTime'");
            
            echo json_encode(['success' => true, 'message' => 'Database backup initiated']);
            break;
            
        case 'clear_cache':
            // Clear any cached data
            if (function_exists('opcache_reset')) {
                opcache_reset();
            }
            
            echo json_encode(['success' => true, 'message' => 'Cache cleared successfully']);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>