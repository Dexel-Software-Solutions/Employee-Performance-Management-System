<?php
require_once 'session_check.php';
require_once 'connection.php';

// Get user data from session
$user = checkUserSession(3); // Employee role only

// Get additional user details from database
Database::setupConnection();
$stmt = Database::$connection->prepare("SELECT nic, ministry, department, whatsapp_number, other_number FROM users WHERE id = ?");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$additionalInfo = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/styles.css" rel="stylesheet">
    <style>
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            margin-bottom: 2rem;
            padding: 2rem;
        }
        .profile-image {
            width: 120px;
            height: 120px;
            border: 4px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            object-fit: cover;
        }
        .stat-card {
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="#" class="logo">
                    <i class="fas fa-user-circle me-2"></i>
                    <span>Employee Portal</span>
                </a>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <ul class="sidebar-nav">
                <li><a href="employee-dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="employee-tasks.php">
                    <i class="fas fa-tasks"></i>
                    <span>My Tasks</span>
                </a></li>
                <li><a href="employee-progress.php">
                    <i class="fas fa-chart-line"></i>
                    <span>My Progress</span>
                </a></li>
                <li><a href="employee-profile.php" class="active">
                    <i class="fas fa-user"></i>
                    <span>My Profile</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <nav class="top-nav">
                <div class="nav-left">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="employee-dashboard.php" class="btn btn-link text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>
                <div class="nav-right">
                    <span class="nav-time" id="currentTime"></span>
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                            <p class="user-role">Employee</p>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'] . '+' . $user['last_name']); ?>&size=100&background=random" 
                             alt="Profile" class="profile-img" id="profileToggle">
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="employee-profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Content -->
            <div class="content">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <!-- Profile Header with Image -->
                        <div class="profile-header">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'] . '+' . $user['last_name']); ?>&size=120&background=random" 
                                         alt="Profile" class="profile-image">
                                </div>
                                <div class="col-md-10">
                                    <h2><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
                                    <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                                    <p><strong>Role:</strong> Employee</p>
                                    <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                                    <p><i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mb-3">
                            <a href="employee-dashboard.php" class="btn btn-outline-primary profile-back-button">
                                <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                            </a>
                        </div>

                        <div class="row">
                            <!-- Profile Information Card -->
                            <div class="col-lg-8">
                                <div class="dashboard-card mb-4">
                                    <div class="card-header d-flex align-items-center">
                                        <i class="fas fa-user-edit fa-2x text-primary me-3"></i>
                                        <div>
                                            <h4 class="mb-0">Profile Information</h4>
                                            <small class="text-muted">Update your personal details</small>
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
                                                    <small class="text-muted">Cannot be changed</small>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">NIC</label>
                                                    <input type="text" class="form-control" id="nic" value="<?php echo htmlspecialchars($additionalInfo['nic'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Role</label>
                                                    <input type="text" class="form-control" value="Employee" readonly>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Ministry</label>
                                                    <input type="text" class="form-control" id="ministry" value="<?php echo htmlspecialchars($additionalInfo['ministry'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Department</label>
                                                    <input type="text" class="form-control" id="department" value="<?php echo htmlspecialchars($additionalInfo['department'] ?? ''); ?>">
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">WhatsApp Number</label>
                                                    <input type="tel" class="form-control" id="whatsappNumber" value="<?php echo htmlspecialchars($additionalInfo['whatsapp_number'] ?? ''); ?>">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Other Number</label>
                                                    <input type="tel" class="form-control" id="otherNumber" value="<?php echo htmlspecialchars($additionalInfo['other_number'] ?? ''); ?>">
                                                </div>
                                            </div>

                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save me-2"></i>Update Profile
                                                </button>
                                                <a href="employee-dashboard.php" class="btn btn-secondary">
                                                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                                                </a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Password Change Card -->
                            <div class="col-lg-4">
                                <div class="dashboard-card stat-card mb-4">
                                    <div class="card-header">
                                        <h5><i class="fas fa-key text-warning me-2"></i>Security</h5>
                                    </div>
                                    <div class="card-body">
                                        <form id="passwordForm">
                                            <div class="mb-3">
                                                <label class="form-label">Current Password</label>
                                                <input type="password" class="form-control" id="currentPassword" placeholder="Enter current password">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">New Password</label>
                                                <input type="password" class="form-control" id="newPassword" placeholder="Enter new password">
                                                <small class="text-muted">Minimum 6 characters</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Confirm Password</label>
                                                <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm new password">
                                            </div>
                                            <button type="submit" class="btn btn-warning w-100">
                                                <i class="fas fa-sync me-2"></i>Change Password
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <!-- Account Stats -->
                                <div class="dashboard-card stat-card">
                                    <div class="card-header">
                                        <h5><i class="fas fa-chart-bar text-info me-2"></i>Account Stats</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span>Last Login</span>
                                            <span class="badge bg-primary">Today</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span>Account Status</span>
                                            <span class="badge bg-success">Active</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>Profile Completeness</span>
                                            <span class="badge bg-info">95%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Support Button -->
    <button class="support-btn" title="Contact Support">
        <i class="fas fa-headset"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="script.js"></script>
    
    <script>
        // Profile update handler
        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                firstName: document.getElementById('firstName').value.trim(),
                lastName: document.getElementById('lastName').value.trim(),
                email: document.getElementById('email').value.trim(),
                nic: document.getElementById('nic').value.trim(),
                ministry: document.getElementById('ministry').value.trim(),
                department: document.getElementById('department').value.trim(),
                whatsappNumber: document.getElementById('whatsappNumber').value.trim(),
                otherNumber: document.getElementById('otherNumber').value.trim()
            };

            // Validation
            if (!formData.firstName || !formData.lastName || !formData.email) {
                Swal.fire('Error', 'First name, last name, and email are required', 'error');
                return;
            }

            if (!isValidEmail(formData.email)) {
                Swal.fire('Error', 'Please enter a valid email address', 'error');
                return;
            }

            try {
                const response = await fetch('employee_profile_update.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify(formData)
                });

                const result = await response.json();
                
                if (result.success) {
                    Swal.fire('Success', 'Profile updated successfully!', 'success').then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Failed to update profile: ' + error.message, 'error');
            }
        });

        // Password change handler
        document.getElementById('passwordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const currentPassword = document.getElementById('currentPassword').value;
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Validation
            if (!currentPassword || !newPassword || !confirmPassword) {
                Swal.fire('Error', 'Please fill in all password fields', 'error');
                return;
            }

            if (newPassword.length < 6) {
                Swal.fire('Error', 'New password must be at least 6 characters', 'error');
                return;
            }

            if (newPassword !== confirmPassword) {
                Swal.fire('Error', 'New passwords do not match', 'error');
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
                    document.getElementById('passwordForm').reset();
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            } catch (error) {
                Swal.fire('Error', 'Failed to change password: ' + error.message, 'error');
            }
        });

        // Email validation helper
        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    </script>
    
    <?php include 'footer.php'; ?>
</body>
</html>