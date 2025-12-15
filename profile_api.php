<?php
require_once 'connection.php';
header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$userId = $_POST['user_id'] ?? $_GET['user_id'] ?? '';

try {
    Database::setupConnection();
    $mysqli = Database::$connection;
    
    switch($action) {
        case 'get_profile':
            $query = "SELECT id, first_name, last_name, email, phone, department, address, bio 
                     FROM users WHERE id = ?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                echo json_encode(['success' => true, 'profile' => $row]);
            } else {
                // Return sample profile if not found
                echo json_encode([
                    'success' => true, 
                    'profile' => [
                        'id' => $userId,
                        'first_name' => 'John',
                        'last_name' => 'Doe',
                        'email' => 'john@company.com',
                        'phone' => '+1234567890',
                        'department' => 'IT Department',
                        'address' => '123 Main St, City',
                        'bio' => 'Dedicated professional with experience in the field.'
                    ]
                ]);
            }
            break;
            
        case 'update_profile':
            $firstName = $_POST['first_name'] ?? '';
            $lastName = $_POST['last_name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $department = $_POST['department'] ?? '';
            $address = $_POST['address'] ?? '';
            $bio = $_POST['bio'] ?? '';
            
            $query = "UPDATE users SET 
                     first_name = ?, last_name = ?, email = ?, 
                     phone = ?, department = ?, address = ?, bio = ?
                     WHERE id = ?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("sssssssi", $firstName, $lastName, $email, $phone, $department, $address, $bio, $userId);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update profile']);
            }
            break;
            
        case 'change_password':
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            
            // Get current password
            $query = "SELECT password FROM users WHERE id = ?";
            $stmt = $mysqli->prepare($query);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                $storedPassword = $row['password'];
                
                // Check current password (handle both plain and hashed)
                $passwordValid = false;
                if (strpos($storedPassword, 'PLAIN:') === 0) {
                    $passwordValid = (substr($storedPassword, 6) === $currentPassword);
                } else {
                    $passwordValid = password_verify($currentPassword, $storedPassword);
                }
                
                if ($passwordValid) {
                    // Update with new password (hashed)
                    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                    $updateQuery = "UPDATE users SET password = ? WHERE id = ?";
                    $updateStmt = $mysqli->prepare($updateQuery);
                    $updateStmt->bind_param("si", $hashedPassword, $userId);
                    
                    if ($updateStmt->execute()) {
                        echo json_encode(['success' => true, 'message' => 'Password changed successfully']);
                    } else {
                        echo json_encode(['success' => false, 'message' => 'Failed to update password']);
                    }
                } else {
                    echo json_encode(['success' => false, 'message' => 'Current password is incorrect']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'User not found']);
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>