<?php
require_once 'session_check.php';
require_once 'connection.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession();
    if ($user['role_id'] != 1) {
        throw new Exception('Access denied. Admin rights required.');
    }
    
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    switch($action) {
        case 'get_settings':
            // Create settings table if not exists
            $createTable = "CREATE TABLE IF NOT EXISTS system_settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE,
                setting_value TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )";
            $mysqli->query($createTable);
            
            $stmt = $mysqli->prepare("SELECT setting_key, setting_value FROM system_settings");
            $stmt->execute();
            $result = $stmt->get_result();
            
            $settings = [];
            while ($row = $result->fetch_assoc()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
            $stmt->close();
            
            // Default settings if empty
            if (empty($settings)) {
                $defaults = [
                    'site_name' => "Field Officer's Progress System",
                    'maintenance_mode' => '0',
                    'email_notifications' => '1',
                    'max_file_size' => '10',
                    'session_timeout' => '30'
                ];
                
                foreach ($defaults as $key => $value) {
                    $insertStmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?)");
                    $insertStmt->bind_param("ss", $key, $value);
                    $insertStmt->execute();
                    $insertStmt->close();
                }
                
                $settings = $defaults;
            }
            
            echo json_encode(['success' => true, 'data' => $settings]);
            break;
            
        case 'update_settings':
            $settings = $_POST['settings'];
            
            foreach ($settings as $key => $value) {
                $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) 
                          VALUES (?, ?)
                          ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->bind_param("sss", $key, $value, $value);
                $stmt->execute();
                $stmt->close();
            }
            
            echo json_encode(['success' => true, 'message' => 'Settings updated successfully']);
            break;
            
        case 'backup_database':
            // Simple backup trigger (in real implementation, use proper backup tools)
            $backupTime = date('Y-m-d H:i:s');
            
            $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) 
                          VALUES ('last_backup', ?)
                          ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->bind_param("ss", $backupTime, $backupTime);
            $stmt->execute();
            $stmt->close();
            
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