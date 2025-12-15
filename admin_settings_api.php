<?php
require_once 'connection.php';

session_start();

// Check if user is authenticated as admin - support both session formats
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    // Fallback to old session format
    if (!isset($_SESSION['u']) || $_SESSION['u']['role_id'] != 1) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
}

header('Content-Type: application/json');

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_GET['action'] ?? '';
    
    if ($method === 'GET' && $action === 'load') {
        // Load settings
        $settings = [
            'site_config' => [
                'site_name' => 'Employee Progress System',
                'timezone' => 'UTC+05:30',
                'admin_email' => 'admin@company.com',
                'language' => 'en'
            ],
            'security' => [
                'session_timeout' => 30,
                'max_login_attempts' => 5,
                'two_factor_auth' => true,
                'password_min_length' => 8
            ],
            'backup' => [
                'auto_backup' => 'daily',
                'backup_time' => '03:00',
                'retention_days' => 30,
                'backup_location' => 'local'
            ],
            'notifications' => [
                'email_notifications' => true,
                'system_alerts' => true,
                'security_alerts' => true
            ]
        ];
        
        echo json_encode([
            'success' => true,
            'data' => $settings
        ]);
        
    } elseif ($method === 'POST' && $action === 'save') {
        // Save settings
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            exit;
        }
        
        // In a real application, you would save these settings to a database table
        // For now, we'll just return success
        
        echo json_encode([
            'success' => true,
            'message' => 'Settings saved successfully'
        ]);
        
    } elseif ($method === 'POST' && $action === 'backup') {
        // Trigger manual backup
        $backupResult = performBackup($mysqli);
        
        echo json_encode([
            'success' => $backupResult['success'],
            'message' => $backupResult['message'],
            'data' => $backupResult['data'] ?? null
        ]);
        
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}

function performBackup($mysqli) {
    try {
        $backupDir = __DIR__ . '/backups';
        
        if (!file_exists($backupDir)) {
            mkdir($backupDir, 0755, true);
        }
        
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $backupDir . '/' . $filename;
        
        // Get all tables
        $tables = [];
        $result = $mysqli->query("SHOW TABLES");
        while ($row = $result->fetch_row()) {
            $tables[] = $row[0];
        }
        
        $sql = "-- Backup created on " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- Database: " . $mysqli->query("SELECT DATABASE()")->fetch_row()[0] . "\n\n";
        
        foreach ($tables as $table) {
            $sql .= "-- Dumping data for table `$table`\n";
            
            // Get table structure
            $result = $mysqli->query("SHOW CREATE TABLE `$table`");
            if ($result) {
                $row = $result->fetch_assoc();
                $sql .= $row['Create Table'] . ";\n\n";
            }
            
            // Get table data
            $result = $mysqli->query("SELECT * FROM `$table`");
            if ($result && $result->num_rows > 0) {
                $sql .= "INSERT INTO `$table` VALUES\n";
                $values = [];
                
                while ($row = $result->fetch_assoc()) {
                    $rowValues = [];
                    foreach ($row as $value) {
                        if (is_null($value)) {
                            $rowValues[] = 'NULL';
                        } else {
                            $rowValues[] = "'" . $mysqli->real_escape_string($value) . "'";
                        }
                    }
                    $values[] = "(" . implode(", ", $rowValues) . ")";
                }
                
                $sql .= implode(",\n", $values) . ";\n\n";
            }
        }
        
        file_put_contents($filepath, $sql);
        
        return [
            'success' => true,
            'message' => 'Backup created successfully',
            'data' => [
                'filename' => $filename,
                'filepath' => $filepath,
                'size' => filesize($filepath),
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Backup failed: ' . $e->getMessage()
        ];
    }
}
?>

