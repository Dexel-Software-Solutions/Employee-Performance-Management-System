<?php
// require_once 'session_init.php';
// require_once __DIR__ . '/maintenance_block.php';
// checkMaintenanceForUsers();

// Check if user is already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['role_id'])) {
    $role_id = (int)$_SESSION['role_id'];
    switch($role_id) {
        case 1: header("Location: admin-dashboard.php"); break;
        case 2: header("Location: supervisor-dashboard.php"); break;
        case 3: header("Location: employee-dashboard.php"); break;
        default: session_destroy(); break;
    }
    exit;
}

// Get remembered credentials
$remembered_username = $_COOKIE['remembered_username'] ?? '';
$remembered_role = $_COOKIE['remembered_role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Progress System - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh}
        .login-card{max-width:400px;background:white;border-radius:15px;box-shadow:0 15px 35px rgba(0,0,0,0.1)}
        .login-bg{background:url('https://images.unsplash.com/photo-1542744173-05336fcc7ad4?w=1400') center/cover}
        .verification-input{letter-spacing:0.5rem;text-align:center;font-size:1.5rem}
    </style>
</head>
<body>
    <div class="container-fluid vh-100">
        <div class="row h-100">
            <div class="col-lg-6 d-flex align-items-center justify-content-center">
                <div class="login-card p-4">
                    <div class="text-center mb-4">
                        <i class="fas fa-users-cog fa-3x text-primary mb-3"></i>
                        <h2 class="fw-bold text-primary">Employee Progress System</h2>
                        <p class="text-muted">Sign in to your account</p>
                    </div>

                    <!-- Login Form -->
                    <form onsubmit="return loginForm();">
                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-select" id="roleSelect" required>
                                <option value="">Select your role</option>
                                <option value="1" <?php echo $remembered_role == '1' ? 'selected' : ''; ?>>System Administrator</option>
                                <option value="2" <?php echo $remembered_role == '2' ? 'selected' : ''; ?>>Supervisor</option>
                                <option value="3" <?php echo $remembered_role == '3' ? 'selected' : ''; ?>>Employee</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="username" value="<?php echo htmlspecialchars($remembered_username); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                    <i class="fas fa-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="rememberMe" <?php echo $remembered_username ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100" id="loginbtn">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </button>
                    </form>

                    <!-- Verification Form -->
                    <!-- <div id="verificationForm" class="d-none">
                        <div class="text-center mb-4">
                            <i class="fas fa-envelope-open fa-3x text-success mb-3"></i>
                            <h4>Enter Verification Code</h4>
                            <p class="text-muted">We've sent a 6-digit code to your email</p>
                        </div>
                        <form id="verifyForm">
                            <div class="mb-3">
                                <input type="text" class="form-control verification-input" id="verificationCode" 
                                       placeholder="000000" maxlength="6" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-check me-2"></i>Verify & Continue
                            </button>
                            <button type="button" class="btn btn-link w-100" onclick="backToLogin()">
                                Back to Login
                            </button>
                        </form>
                    </div> -->

                </div>
            </div>

            <div class="col-lg-6 login-bg d-none d-lg-flex align-items-center justify-content-center">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bold mb-4">Welcome Back!</h1>
                    <p class="lead">Track progress, achieve goals, and grow together</p>
                    <div class="mt-5">
                        <div class="mb-4"><i class="fas fa-chart-line fa-2x"></i><h5>Progress Tracking</h5></div>
                        <div class="mb-4"><i class="fas fa-tasks fa-2x"></i><h5>Task Management</h5></div>
                        <div class="mb-4"><i class="fas fa-star fa-2x"></i><h5>Performance Rating</h5></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let currentUser = null;

        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (password.type === 'password') {
                password.type = 'text';
                icon.className = 'fas fa-eye-slash';
            } else {
                password.type = 'password';
                icon.className = 'fas fa-eye';
            }
        }

        // function backToLogin() {
        //     document.getElementById('loginForm').classList.remove('d-none');
        //     document.getElementById('verificationForm').classList.add('d-none');
        // }

        
        // document.getElementById('loginForm').addEventListener('submit', async function(e) {
        //     e.preventDefault();
            
        //     const role = document.getElementById('roleSelect').value;
        //     const username = document.getElementById('username').value;
        //     const password = document.getElementById('password').value;
        //     const rememberMe = document.getElementById('rememberMe').checked;

        //     if (!role || !username || !password) {
        //         Swal.fire('Error', 'Please fill in all fields', 'error');
        //         return;
        //     }

        //     try {
        //         const response = await fetch('auth_login.php', {
        //             method: 'POST',
        //             headers: { 'Content-Type': 'application/json' },
        //             body: JSON.stringify({ role, username, password, rememberMe })
        //         });

        //         const result = await response.json();

        //         if (result.success) {
        //             currentUser = result.user;
        //             document.getElementById('loginForm').classList.add('d-none');
        //             document.getElementById('verificationForm').classList.remove('d-none');
        //             Swal.fire('Success', 'Verification code sent to your email', 'success');
        //         } else {
        //             Swal.fire('Error', result.message, 'error');
        //         }
        //     } catch (error) {
        //         Swal.fire('Error', 'Connection failed. Please try again.', 'error');
        //     }
        // });

        // document.getElementById('verifyForm').addEventListener('submit', async function(e) {
        //     e.preventDefault();
            
        //     const code = document.getElementById('verificationCode').value;

        //     if (code.length !== 6) {
        //         Swal.fire('Error', 'Please enter a 6-digit code', 'error');
        //         return;
        //     }

        //     try {
        //         const response = await fetch('auth_verify.php', {
        //             method: 'POST',
        //             headers: { 'Content-Type': 'application/json' },
        //             body: JSON.stringify({ code, user_id: currentUser.id })
        //         });

        //         const result = await response.json();

        //         if (result.success) {
        //             Swal.fire('Success', 'Login successful!', 'success').then(() => {
        //                 window.location.href = result.redirect;
        //             });
        //         } else {
        //             Swal.fire('Error', result.message, 'error');
        //         }
        //     } catch (error) {
        //         Swal.fire('Error', 'Verification failed. Please try again.', 'error');
        //     }
        // });

        /////////////////

        function loginForm() {

    // Default login data (hard-coded)
    const defaultUsers = [
        {
            username: "admin",
            password: "admin123",
            role: "1",
            redirect: "admin-dashboard.php"
        },
        {
            username: "supervisor",
            password: "sup123",
            role: "2",
            redirect: "supervisor-dashboard.php"
        },

        {
            username: "employee",
            password: "emp123",
            role: "3",
            redirect: "employee-dashboard.php"
        }
    ];

    // Get form values
    const username = document.getElementById("username").value.trim();
    const password = document.getElementById("password").value.trim();
    const role = document.getElementById("roleSelect").value;

    // Check credentials
    for (let i = 0; i < defaultUsers.length; i++) {

        if (
            username === defaultUsers[i].username &&
            password === defaultUsers[i].password &&
            role === defaultUsers[i].role
        ) {
            // Redirect if matched
            window.location.href = defaultUsers[i].redirect;
            return false;
        }
    }

    // If no match
    alert("Invalid username, password, or role!");
    return false;
}

    </script>

</body>
</html>