<?php
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/session_check.php';

// Only admins can control maintenance
$user = checkUserSession(1); // Admin only

header('Content-Type: application/json');

Database::setupConnection();
$mysqli = Database::$connection;

// Create settings table if not exists
$mysqli->query("CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'enable') {
    $message = $_POST['message'] ?? 'System is under maintenance. Please try again later.';
    
    // Enable maintenance mode
    $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("sss", $modeKey, $modeValue, $modeValue);
    $modeKey = 'maintenance_mode';
    $modeValue = '1';
    $stmt->execute();
    $stmt->close();
    
    // Set maintenance message
    $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("sss", $msgKey, $message, $message);
    $msgKey = 'maintenance_message';
    $stmt->execute();
    $stmt->close();
    
    echo json_encode(['success' => true, 'message' => 'Maintenance mode enabled']);
}

if ($action === 'disable') {
    // Disable maintenance mode
    $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param("sss", $modeKey, $modeValue, $modeValue);
    $modeKey = 'maintenance_mode';
    $modeValue = '0';
    $stmt->execute();
    $stmt->close();
    
    echo json_encode(['success' => true, 'message' => 'Maintenance mode disabled']);
}

if ($action === 'status') {
    $stmt = $mysqli->prepare("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN (?, ?)");
    $stmt->bind_param("ss", $modeKey, $msgKey);
    $modeKey = 'maintenance_mode';
    $msgKey = 'maintenance_message';
    $stmt->execute();
    $result = $stmt->get_result();
    
    $settings = [];
    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'maintenance_mode' => ($settings['maintenance_mode'] ?? '0') == '1',
        'maintenance_message' => $settings['maintenance_message'] ?? 'System is under maintenance. Please try again later.'
    ]);
}
?>