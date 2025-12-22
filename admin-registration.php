<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration - System Administrator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/styles.css" rel="stylesheet">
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
                <li><a href="admin-registration.php" class="active">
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
                <li><a href="admin-support-messages.php">
                    <i class="fas fa-comments"></i>
                    <span>Support Messages</span>
                    <span class="badge bg-danger ms-2" id="supportMessageBadge">0</span>
                </a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <nav class="top-nav">

                <div class="nav-left container-fluid" style=" display:flex; align-items: center;">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>User Registratiom</h4>
                </div>

                <div class="nav-right">
                    <!-- <span class="nav-time" id="currentTime"></span> -->
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name">John Admin</p>
                            <p class="user-role">System Administrator</p>
                        </div>
                        <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
                            alt="Profile" class="profile-img" id="profileToggle">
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
            <div class="row mb-5" style="border: none; box-shadow: none; background-color: rgba(0, 0, 0, 0); ">
                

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
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-user-plus text-primary me-2"></i>
                                User Registration
                            </h5>

                            <form id="registrationForm">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="firstName" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="lastName" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">NIC</label>
                                        <input type="text" class="form-control" id="nic" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Ministry</label>
                                        <input type="text" class="form-control" id="ministry" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Department</label>
                                        <input type="text" class="form-control" id="department" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">WhatsApp Number</label>
                                        <input type="tel" class="form-control" id="whatsapp" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Other Number</label>
                                        <input type="tel" class="form-control" id="otherNumber">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Role</label>
                                        <select class="form-select" id="role" required>
                                            <option value="">Select Role</option>
                                            <option value="1">System Administrator</option>
                                            <option value="2">Supervisor</option>
                                            <option value="3">Employee</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" id="status" required>
                                            <option value="">Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="2">Inactive</option>
                                            <option value="3">Pending</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control" id="username" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Password</label>
                                        <input type="password" class="form-control" id="password" required>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-user-plus me-2"></i>Register User
                                    </button>
                                </div>
                            </form>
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
    <script src="script.js"></script>
    <script>
        // Wire registration form to backend
        const regForm = document.getElementById('registrationForm');
        if (regForm) {
            regForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const payload = {
                    first_name: document.getElementById('firstName').value.trim(),
                    last_name: document.getElementById('lastName').value.trim(),
                    nic: document.getElementById('nic').value.trim(),
                    email: document.getElementById('email').value.trim(),
                    ministry: document.getElementById('ministry').value.trim(),
                    department: document.getElementById('department').value.trim(),
                    whatsapp_number: document.getElementById('whatsapp').value.trim(),
                    other_number: document.getElementById('otherNumber').value.trim(),
                    role_id: parseInt(document.getElementById('role').value || '0', 10),
                    status_id: parseInt(document.getElementById('status').value || '0', 10),
                    username: document.getElementById('username').value.trim(),
                    password: document.getElementById('password').value
                };
                if (!payload.first_name || !payload.last_name || !payload.nic || !payload.email || !payload.ministry || !payload.department || !payload.whatsapp_number || !payload.role_id || !payload.status_id || !payload.username || !payload.password) {
                    window.EmployeeSystem?.showNotification('Please fill in all required fields.', 'error');
                    return;
                }
                try {
                    const res = await fetch('admin_register_user.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    const data = await res.json();
                    if (data.success) {
                        window.EmployeeSystem?.showNotification('User registered successfully.', 'success');
                        regForm.reset();
                    } else {
                        window.EmployeeSystem?.showNotification(data.message || 'Registration failed.', 'error');
                    }
                } catch (err) {
                    window.EmployeeSystem?.showNotification('Network error during registration.', 'error');
                }
            });
        }
    </script>
    
    <?php include 'footer.php'; ?>
</body>

</html>