<?php
require_once 'session_check.php';
require_once 'connection.php';

// Check user session and get user data (Admin role only)
$user = checkUserSession(1);

// Fetch full user data from database
Database::setupConnection();
$stmt = Database::$connection->prepare("SELECT u.*, r.role_name, s.status_name FROM users u JOIN roles r ON u.role_id = r.id JOIN user_statuses s ON u.status_id = s.id WHERE u.id = ?");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - System Administrator</title>

    <link href="reso/css/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="reso/css/fontawesome/css/all.min.css" rel="stylesheet">

    <link href="styles.css" rel="stylesheet">
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="#" class="logo">
                    <i class="fas fa-cogs me-2"></i>
                    <span>Admin Panel</span>
                </a>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <ul class="sidebar-nav">
                <li><a href="admin-dashboard.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a></li>
                <li><a href="admin-registration.php">
                        <i class="fas fa-user-plus"></i>
                        <span>Registration</span>
                    </a></li>
                <li><a href="admin-reports.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a></li>
                <li><a href="admin-settings.php">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <div class="dashboard-content">
            <!-- Top Navigation -->
            <nav class="top-nav">

                <div class="nav-left container-fluid" style=" display:flex; align-items: center;">

                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="admin-dashboard.php" class="btn btn-link text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                    </a>
                </div>

                <div class="nav-right">
                    <!-- <span class="nav-time" id="currentTime"></span> -->
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($userData['first_name']); ?></p>
                            <p class="user-role"><?php echo htmlspecialchars($userData['role_name'] ?? 'System Administrator'); ?></p>
                        </div>
                        <img src="<?php echo !empty($userData['profile_picture']) ? 'profile_photo_display.php?user_id=' . $userData['id'] : 'https://ui-avatars.com/api/?name=' . urlencode($userData['first_name']) . '&size=100&background=random'; ?>"
                            alt="Profile" class="profile-img" id="profileToggle" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($userData['first_name'] . '+' . $userData['last_name']); ?>&size=100&background=random';">
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="admin-profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="index.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!--  -->
            <!-- Date/Time -->
            <div class="row mb-5 " style="border: none; box-shadow: none; background-color: rgba(0, 0, 0, 0); ">
                

                <div class="align-items-center justify-content-center d-flex mt-2" 
                    style="width: 250px; box-shadow:  0 4px 6px -2px rgba(0, 0, 0, 0.3); background-color: rgb(255, 255, 255);
                    border-bottom-left-radius: 10px; 
                    top: 85px; right: 0; position: absolute;">

                    <span class="nav-time" id="currentTime"></span>

                </div> 
            </div>
            <!--  -->


            <!-- Content -->
            <div class="content">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="mb-0">
                                    <i class="fas fa-user text-primary me-2"></i>
                                    My Profile
                                </h3>
                                <a href="admin-dashboard.php" class="btn btn-outline-primary profile-back-button">
                                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                                </a>
                            </div>

                            <div class="text-center mb-4">
                                <img src="<?php echo !empty($userData['profile_picture']) ? 'profile_photo_display.php?user_id=' . $userData['id'] : 'https://ui-avatars.com/api/?name=' . urlencode($userData['first_name'] . '+' . $userData['last_name']) . '&size=120&background=random'; ?>"
                                    alt="Profile" class="rounded-circle mb-3"
                                    style="width: 120px; height: 120px; object-fit: cover;" id="profileImage" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($userData['first_name'] . '+' . $userData['last_name']); ?>&size=120&background=random';">
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="changePhotoBtn">
                                        <i class="fas fa-camera"></i> Change Photo
                                    </button>
                                    <input type="file" id="profilePhotoInput" accept="image/*" class="d-none">
                                </div>
                                <h5><?php echo htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?></h5>
                                <div class="user-details">
                                    <p><strong>Username:</strong> <?php echo htmlspecialchars($userData['username']); ?></p>
                                    <p><strong>Role:</strong> System Administrator</p>
                                    <p><strong>User ID:</strong> <?php echo htmlspecialchars($userData['id']); ?></p>
                                </div>
                            </div>

                            <form id="profileForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['first_name']); ?>" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['last_name']); ?>" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NIC</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['nic'] ?? ''); ?>" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($userData['email']); ?>"
                                            disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Ministry</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['ministry'] ?? ''); ?>" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Department</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['department'] ?? ''); ?>" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">WhatsApp Number</label>
                                        <input type="tel" class="form-control" value="<?php echo htmlspecialchars($userData['whatsapp_number'] ?? ''); ?>" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Other Number</label>
                                        <input type="tel" class="form-control" value="<?php echo htmlspecialchars($userData['other_number'] ?? ''); ?>" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Role</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['role_name'] ?? 'System Administrator'); ?>" disabled>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['status_name'] ?? 'Active'); ?>" disabled>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <h5 class="mb-3">
                                    <i class="fas fa-key text-warning me-2"></i>
                                    Change Password
                                </h5>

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

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>

    <script src="reso/js/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    
    <script>
        // Set up profile photo upload handlers
        document.getElementById('changePhotoBtn')?.addEventListener('click', function() {
            document.getElementById('profilePhotoInput').click();
        });
        
        document.getElementById('profilePhotoInput')?.addEventListener('change', function(event) {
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
                    var newSrc = 'profile_photo_display.php?user_id=<?php echo $userData["id"]; ?>&t=' + new Date().getTime();
                                    
                    // Preload the new image to ensure it's ready before updating
                    var newImage = new Image();
                    newImage.onload = function() {
                        imgElement.src = newSrc;
                    };
                    newImage.onerror = function() {
                        // If the new image fails to load, fall back to default
                        imgElement.src = 'https://ui-avatars.com/api/?name=<?php echo urlencode($userData["first_name"] . '+' . $userData["last_name"]); ?>&size=120&background=random&t=' + new Date().getTime();
                    };
                    newImage.src = newSrc;
                                    
                    // Additional refresh for other profile images on the page
                    setTimeout(function() {
                        var allProfileImages = document.querySelectorAll('img[src*="profile_photo_display.php"]');
                        allProfileImages.forEach(function(img) {
                            var currentSrc = img.src;
                            if (currentSrc.includes('user_id=<?php echo $userData["id"]; ?>')) {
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
</div>
</body>

</html>