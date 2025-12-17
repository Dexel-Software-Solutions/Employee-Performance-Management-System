<?php
require_once 'session_check.php';

// if (isset($_GET['debug'])) {
//     echo "<pre>Session: ";
//     print_r($_SESSION);
//     echo "</pre>";
// }

// $user = checkUserSession();

// $roleNames = [1 => 'System Administrator', 2 => 'Supervisor', 3 => 'Employee'];
// $roleName = $roleNames[$user['role_id']];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo $roleName; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="#" class="logo">
                    <i class="fas fa-<?php echo $user['role_id'] == 1 ? 'cogs' : ($user['role_id'] == 2 ? 'user-tie' : 'user-circle'); ?> me-2"></i>
                    <span><?php echo $user['role_id'] == 1 ? 'Admin' : ($user['role_id'] == 2 ? 'Supervisor' : 'Employee'); ?> Panel</span>
                </a>
            </div>
            <ul class="sidebar-nav">
                <li><a href="<?php echo $user['role_id'] == 1 ? 'admin' : ($user['role_id'] == 2 ? 'supervisor' : 'employee'); ?>-dashboard.php">
                    <i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="profile.php" class="active">
                    <i class="fas fa-user"></i><span>My Profile</span></a></li>
            </ul>
        </nav>

        <div class="main-content">
            <nav class="top-nav">
                <div class="nav-left">
                    <h4>My Profile</h4>
                </div>
                <div class="nav-right">
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                            <p class="user-role"><?php echo $roleName; ?></p>
                        </div>
                        <div class="profile-dropdown">
                            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="content">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <div class="card-header d-flex align-items-center">
                                <i class="fas fa-user-edit fa-2x text-primary me-3"></i>
                                <div>
                                    <h4 class="mb-0">Profile Information</h4>
                                    <small class="text-muted"><?php echo $roleName; ?> Account</small>
                                </div>
                            </div>
                            
                            <div class="card-body">
                                <form id="profileForm">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">First Name</label>
                                            <input type="text" class="form-control" id="firstName" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" class="form-control" id="lastName" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Username</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Role</label>
                                            <input type="text" class="form-control" value="<?php echo $roleName; ?>" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">User ID</label>
                                            <input type="text" class="form-control" value="#<?php echo $user['id']; ?>" readonly>
                                        </div>
                                    </div>

                                    <hr>
                                    <h5>Change Password</h5>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Current Password</label>
                                            <input type="password" class="form-control" id="currentPassword">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">New Password</label>
                                            <input type="password" class="form-control" id="newPassword">
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Update Profile
                                        </button>
                                        <button type="button" class="btn btn-success" onclick="changePassword()">
                                            <i class="fas fa-key me-2"></i>Change Password
                                        </button>
                                        <a href="<?php echo $user['role_id'] == 1 ? 'admin' : ($user['role_id'] == 2 ? 'supervisor' : 'employee'); ?>-dashboard.php" class="btn btn-secondary">
                                            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                firstName: document.getElementById('firstName').value,
                lastName: document.getElementById('lastName').value,
                email: document.getElementById('email').value
            };

            try {
                const response = await fetch('profile_update.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(formData)
                });

                const result = await response.json();
                
                if (result.success) {
                    Swal.fire('Success', 'Profile updated successfully!', 'success');
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Failed to update profile', 'error');
            }
        });

        async function changePassword() {
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;

            if (!currentPassword || !newPassword) {
                Swal.fire('Error', 'Please fill in both password fields', 'error');
                return;
            }

            try {
                const response = await fetch('password_change.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({currentPassword, newPassword})
                });

                const result = await response.json();
                
                if (result.success) {
                    Swal.fire('Success', 'Password changed successfully!', 'success');
                    document.getElementById('currentPassword').value = '';
                    document.getElementById('newPassword').value = '';
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Failed to change password', 'error');
            }
        }
    </script>
</body>
</html>