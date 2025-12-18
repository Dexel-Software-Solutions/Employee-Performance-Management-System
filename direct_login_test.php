<?php
// Direct test of login system without database
// This simulates a working login for demonstration purposes

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    
    // Simulate login validation
    $valid_users = [
        'admin' => ['password' => 'admin123', 'role' => '1', 'redirect' => 'admin-dashboard.php'],
        'supervisor' => ['password' => 'sup123', 'role' => '2', 'redirect' => 'supervisor-dashboard.php'],
        'employee' => ['password' => 'emp123', 'role' => '3', 'redirect' => 'employee-dashboard.php']
    ];
    
    if (isset($valid_users[$username]) && 
        $valid_users[$username]['password'] === $password && 
        $valid_users[$username]['role'] === $role) {
        
        // Start session and set user data
        session_start();
        $_SESSION['user_id'] = ($role === '1') ? 1 : (($role === '2') ? 2 : 3);
        $_SESSION['username'] = $username;
        $_SESSION['role_id'] = (int)$role;
        $_SESSION['first_name'] = ucfirst($username);
        
        // Return success response
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Login successful',
            'redirect' => $valid_users[$username]['redirect']
        ]);
        exit;
    } else {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Invalid username, password, or role'
        ]);
        exit;
    }
}

// Display login form if not POST request
?>
<!DOCTYPE html>
<html>
<head>
    <title>Direct Login Test</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input, select { width: 100%; padding: 8px; }
        button { background: #007cba; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .message { padding: 10px; margin: 10px 0; border-radius: 4px; }
        .error { background: #ffebee; color: #c62828; }
        .success { background: #e8f5e9; color: #2e7d32; }
    </style>
</head>
<body>
    <h2>Direct Login Test</h2>
    <p>This is a simplified login test that bypasses database authentication for demonstration.</p>
    
    <form id="loginForm">
        <div class="form-group">
            <label for="role">Role:</label>
            <select id="role" name="role" required>
                <option value="">Select Role</option>
                <option value="1">Administrator</option>
                <option value="2">Supervisor</option>
                <option value="3">Employee</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <button type="submit">Login</button>
    </form>
    
    <div id="message"></div>
    
    <h3>Test Credentials:</h3>
    <ul>
        <li><strong>Admin:</strong> username: admin, password: admin123</li>
        <li><strong>Supervisor:</strong> username: supervisor, password: sup123</li>
        <li><strong>Employee:</strong> username: employee, password: emp123</li>
    </ul>
    
    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('direct_login_test.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                const messageDiv = document.getElementById('message');
                if (data.success) {
                    messageDiv.innerHTML = '<div class="message success">' + data.message + '</div>';
                    // Redirect after short delay
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
                } else {
                    messageDiv.innerHTML = '<div class="message error">' + data.message + '</div>';
                }
            })
            .catch(error => {
                document.getElementById('message').innerHTML = '<div class="message error">Connection error: ' + error + '</div>';
            });
        });
    </script>
</body>
</html>
