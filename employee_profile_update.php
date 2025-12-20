<?php
require_once 'session_init.php';
require_once 'connection.php';
require_once 'input_validation.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!$input) {
        throw new Exception('Invalid JSON data');
    }

    // Define validation rules
    $validationRules = [
        'firstName' => ['type' => 'string', 'required' => true, 'max_length' => 50, 'label' => 'First name'],
        'lastName' => ['type' => 'string', 'required' => true, 'max_length' => 50, 'label' => 'Last name'],
        'email' => ['type' => 'email', 'required' => true, 'max_length' => 100, 'label' => 'Email'],
        'nic' => ['type' => 'string', 'required' => false, 'max_length' => 20, 'label' => 'NIC'],
        'ministry' => ['type' => 'string', 'required' => false, 'max_length' => 100, 'label' => 'Ministry'],
        'department' => ['type' => 'string', 'required' => false, 'max_length' => 100, 'label' => 'Department'],
        'whatsappNumber' => ['type' => 'string', 'required' => false, 'max_length' => 20, 'label' => 'WhatsApp number'],
        'otherNumber' => ['type' => 'string', 'required' => false, 'max_length' => 20, 'label' => 'Other number']
    ];

    // Validate form data
    $validationResult = validateFormData($input, $validationRules);
    
    if (!$validationResult['valid']) {
        throw new Exception(implode(', ', $validationResult['errors']));
    }

    // Extract sanitized data
    $data = $validationResult['data'];
    $firstName = $data['firstName'];
    $lastName = $data['lastName'];
    $email = $data['email'];
    $nic = $data['nic'] ?? '';
    $ministry = $data['ministry'] ?? '';
    $department = $data['department'] ?? '';
    $whatsappNumber = $data['whatsappNumber'] ?? '';
    $otherNumber = $data['otherNumber'] ?? '';
    $userId = $_SESSION['user_id'];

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