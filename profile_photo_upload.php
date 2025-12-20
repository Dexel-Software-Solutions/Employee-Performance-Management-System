<?php
require_once 'session_init.php';
require_once 'connection.php';

header('Content-Type: application/json');

// Debug: Log incoming request
error_log('Profile photo upload request received. Session data: ' . print_r($_SESSION, true));
error_log('Files data: ' . print_r($_FILES, true));

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id'])) {
    error_log('Session expired or invalid');
    echo json_encode(['success' => false, 'message' => 'Session expired']);
    exit;
}

try {
    // Check if file was uploaded
    error_log('Checking file upload status');
    if (!isset($_FILES['profile_photo'])) {
        error_log('No profile_photo in FILES array');
        throw new Exception('No file uploaded');
    }
    
    error_log('File error status: ' . $_FILES['profile_photo']['error']);
    if ($_FILES['profile_photo']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Upload error occurred: ' . $_FILES['profile_photo']['error']);
    }

    $file = $_FILES['profile_photo'];
    $userId = $_SESSION['user_id'];
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Invalid file type. Only JPG, PNG, and GIF files are allowed.');
    }
    
    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('File size exceeds 5MB limit.');
    }
    
    // Create profiles directory if it doesn't exist
    $profilesDir = 'storage/profiles';
    if (!is_dir($profilesDir)) {
        mkdir($profilesDir, 0755, true);
    }
    
    // Generate encrypted filename
    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $encryptedFilename = hash('sha256', $userId . time() . uniqid()) . '.enc';
    $filePath = $profilesDir . '/' . $encryptedFilename;
    
    // Read the uploaded file
    $fileContent = file_get_contents($file['tmp_name']);
    
    // Encrypt the file content
    $encryptionKey = hash('sha256', 'profile_encryption_key_' . $userId . date('Y-m-d'), true);
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
    $encryptedContent = openssl_encrypt($fileContent, 'aes-256-cbc', $encryptionKey, 0, $iv);
    
    if ($encryptedContent === false) {
        throw new Exception('Failed to encrypt file');
    }
    
    // Save IV and encrypted content
    $finalContent = base64_encode($iv) . "\n" . $encryptedContent;
    if (file_put_contents($filePath, $finalContent) === false) {
        throw new Exception('Failed to save encrypted file to: ' . $filePath);
    }
    
    // Debug: Check if file was saved correctly
    if (!file_exists($filePath)) {
        throw new Exception('File was not saved correctly: ' . $filePath);
    }
    
    $savedFileSize = filesize($filePath);
    if ($savedFileSize === 0) {
        throw new Exception('Saved file is empty: ' . $filePath);
    }
    
    // Update database with the encrypted filename
    Database::setupConnection();
    $stmt = Database::$connection->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
    $stmt->bind_param("si", $encryptedFilename, $userId);
    
    // Debug: Log the filename being saved
    error_log('Saving profile picture filename: ' . $encryptedFilename . ' for user ID: ' . $userId);
    
    if ($stmt->execute()) {
        $_SESSION['profile_picture'] = $encryptedFilename;
        echo json_encode([
            'success' => true, 
            'message' => 'Profile photo uploaded successfully',
            'filename' => $encryptedFilename
        ]);
    } else {
        // Clean up the file if database update fails
        unlink($filePath);
        throw new Exception('Failed to update database');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>