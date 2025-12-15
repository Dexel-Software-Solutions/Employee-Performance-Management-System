<?php
require_once __DIR__ . '/connection.php';

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Admin access required']);
    exit;
}

$action = $_GET['action'] ?? '';

Database::setupConnection();
$mysqli = Database::$connection;

// Create settings table if not exists
$mysqli->query("CREATE TABLE IF NOT EXISTS system_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

if ($action === 'enable') {
    $message = $_POST['message'] ?? 'System is under maintenance. Please try again later.';
    
    $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES ('maintenance_mode', '1') ON DUPLICATE KEY UPDATE setting_value = '1'");
    $stmt->execute();
    
    $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES ('maintenance_message', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
    $stmt->bind_param('ss', $message, $message);
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Maintenance mode enabled']);
}

if ($action === 'disable') {
    $stmt = $mysqli->prepare("INSERT INTO system_settings (setting_key, setting_value) VALUES ('maintenance_mode', '0') ON DUPLICATE KEY UPDATE setting_value = '0'");
    $stmt->execute();
    
    echo json_encode(['success' => true, 'message' => 'Maintenance mode disabled']);
}

if ($action === 'status') {
    $result = $mysqli->query("SELECT setting_key, setting_value FROM system_settings WHERE setting_key IN ('maintenance_mode', 'maintenance_message')");
    
    $settings = [];
    while ($row = $result->fetch_assoc()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    
    echo json_encode([
        'success' => true,
        'maintenance_mode' => ($settings['maintenance_mode'] ?? '0') == '1',
        'maintenance_message' => $settings['maintenance_message'] ?? 'System is under maintenance. Please try again later.'
    ]);
}
?>