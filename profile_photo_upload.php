<?php
// Set error reporting to log errors but not display them to prevent JSON corruption
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Start output buffering to catch any unexpected output
ob_start();

// Safely include required files
if (!@require_once 'session_init.php') {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Failed to initialize session.']);
    ob_end_flush();
    exit;
}

if (!@require_once 'connection.php') {
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Failed to establish database connection.']);
    ob_end_flush();
    exit;
}

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Clean output buffer before sending JSON response
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    ob_end_flush();
    exit;
}

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_photo']['tmp_name'];
        $fileName = $_FILES['profile_photo']['name'];
        $fileSize = $_FILES['profile_photo']['size'];
        $fileType = $_FILES['profile_photo']['type'];
        
        // Validate file type
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!in_array($fileType, $allowedTypes)) {
            // Clean output buffer before sending JSON response
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Error: Only JPEG, PNG, and GIF files are allowed.']);
            ob_end_flush();
            exit;
        }
        
        // Validate file size (max 5MB)
        if ($fileSize > 5000000) {
            // Clean output buffer before sending JSON response
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Error: File size exceeds 5MB limit.']);
            ob_end_flush();
            exit;
        }
        
        // Define upload directory
        $uploadDir = 'storage/profile_photos/';
        
        // Ensure upload directory exists
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                // Clean output buffer before sending JSON response
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Failed to create upload directory.']);
                ob_end_flush();
                exit;
            }
        }
        
        // Get file extension
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $newFileName = $userId . '_' . time() . '.' . $fileExtension;
        $uploadPath = $uploadDir . $newFileName;
        
        // Ensure the destination directory is writable
        if (!is_writable($uploadDir)) {
            // Clean output buffer before sending JSON response
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Upload directory is not writable.']);
            ob_end_flush();
            exit;
        }
        
        // Move uploaded file to destination
        if (move_uploaded_file($fileTmpPath, $uploadPath)) {
            try {
                // Update user's profile photo in database
                Database::setupConnection();
                $mysqli = Database::$connection;
                
                if (!$mysqli) {
                    throw new Exception('Database connection failed');
                }
                
                // First, get current profile photo to delete old file if exists
                $stmt = $mysqli->prepare("SELECT profile_picture FROM users WHERE id = ?");
                if (!$stmt) {
                    throw new Exception('Prepare statement failed');
                }
                $stmt->bind_param('i', $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                $user = $result->fetch_assoc();
                
                if ($user && $user['profile_picture'] && file_exists($user['profile_picture'])) {
                    unlink($user['profile_picture']); // Delete old photo
                }
                
                $stmt->close();
                
                // Update database with new photo path
                $stmt = $mysqli->prepare("UPDATE users SET profile_picture = ? WHERE id = ?");
                if (!$stmt) {
                    throw new Exception('Prepare statement failed');
                }
                $stmt->bind_param('si', $uploadPath, $userId);
                $stmt->execute();
                $stmt->close();
                
                // Clean output buffer before sending JSON response
                ob_clean();
                echo json_encode(['success' => true, 'message' => 'Profile photo uploaded successfully!']);
                ob_end_flush();
                exit;
            } catch (Exception $e) {
                // Clean output buffer before sending JSON response
                ob_clean();
                echo json_encode(['success' => false, 'message' => 'Database error occurred during upload: ' . $e->getMessage()]);
                ob_end_flush();
                exit;
            }
        } else {
            // Clean output buffer before sending JSON response
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Error uploading file.']);
            ob_end_flush();
            exit;
        }
    } else {
        // Clean output buffer before sending JSON response
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error.']);
        ob_end_flush();
        exit;
    }
} else {
    // Clean output buffer before sending JSON response
    ob_clean();
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    ob_end_flush();
    exit;
}
?>