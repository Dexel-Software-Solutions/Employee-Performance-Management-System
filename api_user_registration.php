<?php
require_once 'session_check.php';
require_once 'connection.php';
require_once 'input_validation.php';

header('Content-Type: application/json');

try {
    $user = checkUserSession(1); // Admin only
    $action = $_POST['action'] ?? $_GET['action'] ?? '';
    
    Database::setupConnection();
    $conn = Database::$connection;
    
    switch ($action) {
        case 'create_user':
            // Define validation rules
            $validationRules = [
                'first_name' => ['type' => 'string', 'required' => true, 'max_length' => 50, 'label' => 'First name'],
                'last_name' => ['type' => 'string', 'required' => true, 'max_length' => 50, 'label' => 'Last name'],
                'email' => ['type' => 'email', 'required' => true, 'max_length' => 100, 'label' => 'Email'],
                'username' => ['type' => 'username', 'required' => true, 'max_length' => 50, 'label' => 'Username'],
                'password' => ['type' => 'string', 'required' => true, 'max_length' => 255, 'label' => 'Password'],
                'role_id' => ['type' => 'integer', 'required' => true, 'min' => 1, 'max' => 3, 'label' => 'Role']
            ];
            
            // Validate form data
            $validationResult = validateFormData($_POST, $validationRules);
            
            if (!$validationResult['valid']) {
                throw new Exception(implode(', ', $validationResult['errors']));
            }
            
            // Extract sanitized data
            $data = $validationResult['data'];
            $firstName = $data['first_name'];
            $lastName = $data['last_name'];
            $email = $data['email'];
            $username = $data['username'];
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $roleId = $data['role_id'];
            
            // Check if username or email exists using prepared statement
            $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $checkResult = $stmt->get_result();
            
            if ($checkResult->num_rows > 0) {
                throw new Exception('Username or email already exists');
            }
            
            // Insert new user using prepared statement
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, username, password_hash, role_id, status_id, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, NOW())");
            $stmt->bind_param("sssssi", $firstName, $lastName, $email, $username, $password, $roleId);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'User created successfully']);
            } else {
                throw new Exception('Failed to create user');
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>