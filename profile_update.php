<?php
require_once 'session_init.php';
require_once 'connection.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id'])) {
    echo json_encode(['success' => false, 'message' => 'Session expired']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input || !isset($input['firstName'], $input['lastName'], $input['email'])) {
        throw new Exception('Missing required fields');
    }

    $firstName = trim($input['firstName']);
    $lastName = trim($input['lastName']);
    $email = trim($input['email']);
    $nic = trim($input['nic'] ?? '');
    $ministry = trim($input['ministry'] ?? '');
    $department = trim($input['department'] ?? '');
    $whatsappNumber = trim($input['whatsappNumber'] ?? '');
    $otherNumber = trim($input['otherNumber'] ?? '');
    $userId = $_SESSION['user_id'];

    if (empty($firstName) || empty($lastName) || empty($email)) {
        throw new Exception('First name, last name, and email are required');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    Database::setupConnection();
    
    $stmt = Database::$connection->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, nic = ?, ministry = ?, department = ?, whatsapp_number = ?, other_number = ? WHERE id = ?");
    $stmt->bind_param("ssssssssi", $firstName, $lastName, $email, $nic, $ministry, $department, $whatsappNumber, $otherNumber, $userId);
    
    if ($stmt->execute()) {
        $_SESSION['first_name'] = $firstName;
        $_SESSION['last_name'] = $lastName;
        $_SESSION['email'] = $email;
        
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    } else {
        throw new Exception('Failed to update profile');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>