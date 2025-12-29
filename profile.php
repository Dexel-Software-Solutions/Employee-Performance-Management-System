<?php
require_once 'session_check.php';

// Check user session and get user data
$user = checkUserSession();

// Define role names
$roleNames = [1 => 'System Administrator', 2 => 'Supervisor', 3 => 'Field Officer'];
$roleName = $roleNames[$user['role_id']] ?? 'Unknown';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - <?php echo htmlspecialchars($roleName); ?></title>
    <link href="reso/css/bootstrap.min.css" rel="stylesheet">
    <link href="reso/css/fontawesome.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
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
        .activity-item {
            border-left: 3px solid #667eea;
            padding-left: 1rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="#" class="logo">
                    <i class="fas fa-<?php echo $user['role_id'] == 1 ? 'cogs' : ($user['role_id'] == 2 ? 'user-tie' : 'user-circle'); ?> me-2"></i>
                    <span><?php echo $user['role_id'] == 1 ? 'Admin' : ($user['role_id'] == 2 ? 'Supervisor' : 'Field Officer'); ?> Panel</span>
                </a>
            </div>
            <ul class="sidebar-nav">
                <li><a href="<?php echo $user['role_id'] == 1 ? 'admin' : ($user['role_id'] == 2 ? 'supervisor' : 'employee'); ?>-dashboard.php">
                    <i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
                <li><a href="profile.php" class="active">
                    <i class="fas fa-user"></i><span>My Profile</span></a></li>
                <li><a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span></a></li>
            </ul>
        </nav>

        <div class="main-content">
            <div class="dashboard-content">
            <nav class="top-nav">
                <div class="nav-left">
                    <h4>My Profile</h4>
                </div>
                <div class="nav-right">
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                            <p class="user-role"><?php echo htmlspecialchars($roleName); ?></p>
                        </div>
                        <div class="profile-dropdown">
                            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="content">
                <!-- Profile Header with Image -->
                <div class="profile-header">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-center">
                            <img src="profile_photo_display.php?user_id=<?php echo $user['id']; ?>" 
                                 alt="Profile" class="profile-image" id="profileImage" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'] . '+' . $user['last_name']); ?>&size=120&background=random';">
                            <div class="mt-2">
                                <button type="button" class="btn btn-sm btn-outline-light" id="changePhotoBtn">
                                    <i class="fas fa-camera"></i> Change Photo
                                </button>
                                <input type="file" id="profilePhotoInput" accept="image/*" class="d-none">
                            </div>
                        </div>
                        <div class="col-md-10">
                            <h2><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h2>
                            <p><i class="fas fa-envelope me-2"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                            <p><i class="fas fa-user-tag me-2"></i> <?php echo htmlspecialchars($roleName); ?></p>
                            <p><i class="fas fa-id-badge me-2"></i> User ID: #<?php echo $user['id']; ?></p>
                        </div>
                    </div>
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
                                            <label class="form-label">Role</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($roleName); ?>" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Member Since</label>
                                            <input type="text" class="form-control" value="<?php echo date('F j, Y'); ?>" readonly>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Update Profile
                                        </button>
                                        <a href="<?php echo $user['role_id'] == 1 ? 'admin' : ($user['role_id'] == 2 ? 'supervisor' : 'employee'); ?>-dashboard.php" class="btn btn-secondary">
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

    <!-- Support Button -->
    <button class="support-btn" title="Contact Support">
        <i class="fas fa-headset"></i>
    </button>
    
    <!-- Footer -->
    <footer class="dashboard-footer">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col text-center py-3">
                    <p class="mb-0">&copy; 2025 AG System. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Profile update handler
        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                firstName: document.getElementById('firstName').value.trim(),
                lastName: document.getElementById('lastName').value.trim(),
                email: document.getElementById('email').value.trim()
            };

            // Validation
            if (!formData.firstName || !formData.lastName || !formData.email) {
                Swal.fire('Error', 'All fields are required', 'error');
                return;
            }

            if (!isValidEmail(formData.email)) {
                Swal.fire('Error', 'Please enter a valid email address', 'error');
                return;
            }

            try {
                const response = await fetch('profile_update.php', {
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
        
        // Set up profile photo upload handlers
        document.getElementById('changePhotoBtn').addEventListener('click', function() {
            document.getElementById('profilePhotoInput').click();
        });
        
        document.getElementById('profilePhotoInput').addEventListener('change', function(event) {
            if (event.target.files && event.target.files[0]) {
                uploadProfilePhoto(event.target.files[0]);
            }
        });
        
        // Profile photo upload handler
        function uploadProfilePhoto(file) {
            if (!file) return;
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                Swal.fire('Error', 'Only JPG, PNG, and GIF files are allowed.', 'error');
                return;
            }
            
            // Validate file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                Swal.fire('Error', 'File size exceeds 5MB limit.', 'error');
                return;
            }
            
            const formData = new FormData();
            formData.append('profile_photo', file);
            
            // Debug: Log upload attempt
            console.log('Attempting to upload profile photo');
            fetch('profile_photo_upload.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                // Check if response is JSON
                const contentType = response.headers.get('content-type');
                if (contentType && contentType.includes('application/json')) {
                    return response.json();
                } else {
                    // If not JSON, read as text
                    return response.text().then(text => {
                        // Try to parse the text as JSON
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            // If it can't be parsed, check if it contains error indicators
                            if (text.includes('<!DOCTYPE') || text.includes('<html') || text.trim().startsWith('<')) {
                                return { success: false, message: 'Upload failed - server configuration error' };
                            }
                            return { success: false, message: 'Upload failed - invalid response format' };
                        }
                    });
                }
            })
            .then(result => {
                console.log('Upload result:', result);
                if (result.success) {
                    Swal.fire('Success', result.message, 'success');
                    // Update the profile image
                    // Force refresh the profile image with cache busting
                    var imgElement = document.getElementById('profileImage');
                    var newSrc = 'profile_photo_display.php?user_id=<?php echo $user['id']; ?>&t=' + new Date().getTime();
                    
                    // Update the image source with cache busting
                    imgElement.src = newSrc;
                    
                    // Force a reload of the image to ensure it refreshes
                    imgElement.onload = function() {
                        // Image loaded successfully
                        console.log('Profile image updated successfully');
                    };
                    imgElement.onerror = function() {
                        // If the new image fails to load, fall back to default
                        imgElement.src = 'https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'] . '+' . $user['last_name']); ?>&size=120&background=random&t=' + new Date().getTime();
                    };
                    
                    // Additional refresh for other profile images on the page
                    setTimeout(function() {
                        var allProfileImages = document.querySelectorAll('img[src*="profile_photo_display.php"]');
                        allProfileImages.forEach(function(img) {
                            var currentSrc = img.src;
                            if (currentSrc.includes('user_id=<?php echo $user['id']; ?>')) {
                                img.src = currentSrc.split('&t=')[0] + '&t=' + new Date().getTime();
                            }
                        });
                    }, 1000);
                } else {
                    Swal.fire('Error', result.message, 'error');
                }
            })
            .catch(error => {
                console.error('Upload error:', error);
                Swal.fire('Error', 'Failed to upload profile photo: ' + error.message, 'error');
            });
        }
    </script>
</body>
</html>