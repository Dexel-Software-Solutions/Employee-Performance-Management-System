<?php
require_once 'connection.php';

// Get user ID from query parameter
$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if ($userId <= 0) {
    // Serve default avatar if no user ID provided
    header('Location: https://ui-avatars.com/api/?name=Unknown+User&size=120&background=random');
    exit;
}

// Fetch user's profile photo from database
Database::setupConnection();
$mysqli = Database::$connection;

$stmt = $mysqli->prepare("SELECT profile_picture FROM users WHERE id = ?");
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    $profilePhotoPath = $row['profile_picture'];
    
    if ($profilePhotoPath && file_exists($profilePhotoPath)) {
        // Get the file extension to set the correct content type
        $fileExtension = strtolower(pathinfo($profilePhotoPath, PATHINFO_EXTENSION));
        
        switch ($fileExtension) {
            case 'jpg':
            case 'jpeg':
                header('Content-Type: image/jpeg');
                break;
            case 'png':
                header('Content-Type: image/png');
                break;
            case 'gif':
                header('Content-Type: image/gif');
                break;
            default:
                // If unknown extension, try to detect content type
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = finfo_file($finfo, $profilePhotoPath);
                finfo_close($finfo);
                header('Content-Type: ' . $mimeType);
                break;
        }
        
        // Output the image file
        readfile($profilePhotoPath);
    } else {
        // Serve default avatar if no profile photo exists
        $defaultName = 'User';
        if (isset($_GET['name'])) {
            $defaultName = $_GET['name'];
        } else {
            // Try to get user's name from database to use in default avatar
            $stmt2 = $mysqli->prepare("SELECT CONCAT(first_name, '+', last_name) as full_name FROM users WHERE id = ?");
            $stmt2->bind_param('i', $userId);
            $stmt2->execute();
            $result2 = $stmt2->get_result();
            if ($result2 && $row2 = $result2->fetch_assoc()) {
                $defaultName = str_replace(' ', '+', $row2['full_name']);
            }
            $stmt2->close();
        }
        
        header('Location: https://ui-avatars.com/api/?name=' . urlencode($defaultName) . '&size=120&background=random');
    }
} else {
    // Serve default avatar if user not found
    header('Location: https://ui-avatars.com/api/?name=Unknown+User&size=120&background=random');
}

$stmt->close();
?>