<?php
require_once 'session_init.php';
require_once 'connection.php';

// Debug: Log session data
error_log('Profile photo display session data: ' . print_r($_SESSION, true));

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Access denied - no user ID';
    exit;
}

// Check if role_id is set
if (!isset($_SESSION['role_id'])) {
    error_log('Role ID not set in session');
    // Set a default role for testing
    $_SESSION['role_id'] = 3; // Default to employee role
}

// Get user ID from query parameter
$targetUserId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$currentUserId = (int)$_SESSION['user_id'];

// Users can view their own profile photo or admins can view any profile photo
$canView = ($targetUserId === $currentUserId) || ($_SESSION['role_id'] === 1);

if (!$canView) {
    header('HTTP/1.0 403 Forbidden');
    echo 'Access denied - cannot view';
    exit;
}

if ($targetUserId <= 0) {
    header('HTTP/1.0 400 Bad Request');
    echo 'Invalid user ID';
    exit;
}

try {
    // Get the encrypted filename from database
    Database::setupConnection();
    $stmt = Database::$connection->prepare("SELECT profile_picture FROM users WHERE id = ?");
    $stmt->bind_param("i", $targetUserId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $encryptedFilename = $row['profile_picture'];
        
        if (empty($encryptedFilename)) {
            // No profile picture set, return default avatar
            header('Content-Type: image/svg+xml');
            echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="40" r="20" fill="#ccc"/><circle cx="50" cy="80" r="30" fill="#ccc"/></svg>';
            exit;
        }
        
        $filePath = 'storage/profiles/' . $encryptedFilename;
        
        if (!file_exists($filePath)) {
            // File not found, return default avatar
            header('Content-Type: image/svg+xml');
            echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="40" r="20" fill="#ccc"/><circle cx="50" cy="80" r="30" fill="#ccc"/></svg>';
            exit;
        }
        
        // Read and decrypt the file
        $fileContent = file_get_contents($filePath);
        if ($fileContent === false) {
            throw new Exception('Failed to read file: ' . $filePath);
        }
        
        // Debug: Check file size
        $fileSize = strlen($fileContent);
        if ($fileSize === 0) {
            throw new Exception('File is empty: ' . $filePath);
        }
        
        // Split IV and encrypted content
        $parts = explode("\n", $fileContent, 2);
        if (count($parts) !== 2) {
            throw new Exception('Invalid file format');
        }
        
        $iv = base64_decode($parts[0]);
        $encryptedContent = $parts[1];
        
        // Decrypt the content
        $decryptionKey = hash('sha256', 'profile_encryption_key_' . $targetUserId . date('Y-m-d'), true);
        $decryptedContent = openssl_decrypt($encryptedContent, 'aes-256-cbc', $decryptionKey, 0, $iv);
        
        // Debug: Check if decryption was successful
        if ($decryptedContent === false) {
            error_log('Decryption failed for user ID: ' . $targetUserId . ' with key date: ' . date('Y-m-d'));
        }
        
        if ($decryptedContent === false) {
            // Try with yesterday's key (in case of timezone differences)
            $decryptionKey = hash('sha256', 'profile_encryption_key_' . $targetUserId . date('Y-m-d', strtotime('-1 day')), true);
            $decryptedContent = openssl_decrypt($encryptedContent, 'aes-256-cbc', $decryptionKey, 0, $iv);
            
            if ($decryptedContent === false) {
                throw new Exception('Failed to decrypt file');
            }
        }
        
        // Determine content type based on file signature with more robust detection
        $contentType = 'image/jpeg'; // Default to JPEG
        
        // Check file signatures
        if (substr($decryptedContent, 0, 8) === "\x89PNG\r\n\x1a\n") {
            $contentType = 'image/png';
        } elseif (substr($decryptedContent, 0, 3) === "GIF") {
            $contentType = 'image/gif';
        } elseif (substr($decryptedContent, 0, 2) === "\xff\xd8") {
            $contentType = 'image/jpeg';
        }
        
        // Output the decrypted image
        header('Content-Type: ' . $contentType);
        header('Cache-Control: private, max-age=3600');
        echo $decryptedContent;
        
    } else {
        header('HTTP/1.0 404 Not Found');
        echo 'User not found';
    }
    
} catch (Exception $e) {
    // Log error for debugging (in a real application, you'd want to log this properly)
    error_log('Profile photo display error: ' . $e->getMessage());
    
    // Return default avatar on error
    header('Content-Type: image/svg+xml');
    echo '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="40" r="20" fill="#ccc"/><circle cx="50" cy="80" r="30" fill="#ccc"/></svg>';
}
?>