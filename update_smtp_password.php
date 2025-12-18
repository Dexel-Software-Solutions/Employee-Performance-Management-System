<?php
// Script to update SMTP password with App Password
require_once 'config.php';
require_once 'connection.php';

echo "SMTP Password Update Tool\n";
echo str_repeat("=", 25) . "\n\n";

// Check if running from command line with argument
if (isset($argv[1])) {
    $newPassword = $argv[1];
} else {
    echo "Usage: php update_smtp_password.php <new_app_password>\n";
    echo "Example: php update_smtp_password.php 'abcd efgh ijkl mnop'\n\n";
    
    echo "To generate a Gmail App Password:\n";
    echo "1. Go to your Google Account settings\n";
    echo "2. Enable 2-Factor Authentication\n";
    echo "3. Navigate to Security > App passwords\n";
    echo "4. Generate a new App password for 'Mail'\n";
    echo "5. Copy the 16-character password and use it here\n\n";
    
    exit(1);
}

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    $mysqli->select_db('employee_progress_system');
    
    // Update the SMTP password
    $stmt = $mysqli->prepare("UPDATE system_settings SET setting_value = ? WHERE setting_key = 'smtp_password'");
    $stmt->bind_param("s", $newPassword);
    
    if ($stmt->execute()) {
        echo "✅ SMTP password updated successfully!\n";
        echo "New password: " . substr($newPassword, 0, 4) . str_repeat('*', max(0, strlen($newPassword) - 8)) . substr($newPassword, -4) . "\n\n";
        
        echo "To test the new settings:\n";
        echo "1. Change APP_ENV to 'production' in config.php\n";
        echo "2. Try logging in through the web interface\n";
        echo "3. Check if verification emails are sent correctly\n\n";
        
        echo "To revert to development mode:\n";
        echo "1. Change APP_ENV back to 'development' in config.php\n";
        echo "2. Emails will be logged instead of sent\n";
    } else {
        echo "❌ Failed to update SMTP password: " . $stmt->error . "\n";
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>