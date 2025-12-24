<?php
require_once 'PHPMailer.php';
require_once 'SMTP.php';
require_once 'Exception.php';
require_once 'connection.php';

function sendVerificationEmail($toEmail, $verificationCode, $firstName)
{
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $toEmail = str_replace('mailto:', '', trim($toEmail));

        // Enable verbose debug output only in development
        if (defined('APP_ENV') && APP_ENV === 'development') {
            $mail->SMTPDebug = 2; // Enable verbose debug output
        } else {
            $mail->SMTPDebug = 0; // Disable debug output
        }
        
        $mail->isSMTP();
        
        // Get SMTP settings from database
        Database::setupConnection();
        $mysqli = Database::$connection;
        $mysqli->select_db('employee_progress_system');
        
        // Fetch SMTP settings from database
        $settings = [];
        $stmt = $mysqli->prepare("SELECT setting_key, setting_value FROM system_settings WHERE setting_key LIKE 'smtp_%'");
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $settings[str_replace('smtp_', '', $row['setting_key'])] = $row['setting_value'];
        }
        $stmt->close();
        
        // Use database settings or fallback to defaults
        $configs = [
            // Primary configuration from database
            [
                'host' => $settings['host'] ?? 'smtp.gmail.com',
                'port' => $settings['port'] ?? 587,
                'secure' => $settings['secure'] ?? 'tls',
                'username' => $settings['username'] ?? 'demiyandissanayake@gmail.com',
                'password' => $settings['password'] ?? 'frmwtfppjsrvkere'
            ],
            // Alternative configuration from database
            [
                'host' => $settings['host'] ?? 'smtp.gmail.com',
                'port' => ($settings['secure'] ?? 'tls') === 'ssl' ? 465 : 587,
                'secure' => ($settings['secure'] ?? 'tls') === 'tls' ? 'ssl' : 'tls',
                'username' => $settings['username'] ?? 'demiyandissanayake@gmail.com',
                'password' => $settings['password'] ?? 'frmwtfppjsrvkere'
            ]
        ];
        
        $success = false;
        $lastError = '';
        
        foreach ($configs as $config) {
            try {
                $mail->Host = $config['host'];
                $mail->Port = $config['port'];
                $mail->SMTPSecure = $config['secure'];
                $mail->SMTPAuth = true;
                $mail->Username = $config['username'];
                $mail->Password = $config['password'];
                
                $mail->setFrom($settings['from_email'] ?? $config['username'], $settings['from_name'] ?? 'Field Officer System');
                $mail->addAddress($toEmail);
                
                $mail->isHTML(true);
                $mail->Subject = 'Verification Code';
                $mail->Body = "<h2>Hello {$firstName}</h2><p>Your verification code is: <strong>{$verificationCode}</strong></p><p>This code will expire in 15 minutes.</p>";
                $mail->AltBody = "Hello {$firstName}\n\nYour verification code is: {$verificationCode}\n\nThis code will expire in 15 minutes.";
                
                if ($mail->send()) {
                    $success = true;
                    break;
                }
            } catch (Exception $e) {
                $lastError = $e->getMessage();
                // Try next configuration
                continue;
            }
        }
        
        if (!$success) {
            // Log the error for debugging
            error_log("Failed to send email to {$toEmail}: " . $lastError);
            return false;
        }
        
        return true;
    } catch (Exception $e) {
        error_log("Email sending failed completely: " . $e->getMessage());
        return false;
    }
}

// Fallback function for development environments
function sendVerificationEmailFallback($toEmail, $verificationCode, $firstName)
{
    // In development, just log the code instead of sending email
    if (defined('APP_ENV') && APP_ENV === 'development') {
        error_log("DEV MODE: Verification code for {$toEmail} ({$firstName}): {$verificationCode}");
        // Also output to screen for easier debugging
        echo "<!-- DEV MODE: Verification code for {$toEmail} ({$firstName}): {$verificationCode} -->\n";
        return true;
    }
    
    // Try the main function
    return sendVerificationEmail($toEmail, $verificationCode, $firstName);
}
