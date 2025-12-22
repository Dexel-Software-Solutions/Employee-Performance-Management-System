<?php
require_once 'connection.php';

// session_start();

// Support both old and new session formats
// if (isset($_SESSION["u"])) {
//     $user = $_SESSION["u"];
// } elseif (isset($_SESSION['user_id'])) {
//     // Convert new session format to old format for compatibility
//     $user = [
//         'id' => $_SESSION['user_id'],
//         'username' => $_SESSION['username'],
//         'first_name' => $_SESSION['first_name'],
//         'last_name' => $_SESSION['last_name'] ?? '',
//         'email' => $_SESSION['email'] ?? '',
//         'role_id' => $_SESSION['role_id']
//     ];
// } else {
//     header("Location: login.php");
//     exit;
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - System Administrator</title>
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
                <li><a href="admin-registration.php">
                        <i class="fas fa-user-plus"></i>
                        <span>Registration</span>
                    </a></li>
                <li><a href="admin-reports.php">
                        <i class="fas fa-chart-bar"></i>
                        <span>Reports</span>
                    </a></li>
                <li><a href="admin-settings.php" class="active">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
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
                    <h4>Settings</h4>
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
                                <i class="fas fa-cog text-primary me-2"></i>
                                System Settings
                            </h5>

                            <form id="settingsForm" onsubmit="saveSettings(event)">
                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-globe me-2"></i>Site Configuration
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Site Name</label>
                                                    <input type="text" class="form-control" id="siteName"
                                                        value="Employee Progress System">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Time Zone</label>
                                                    <select class="form-select" id="timeZone">
                                                        <option value="UTC+05:30" selected>UTC+05:30 (Sri Lanka)
                                                        </option>
                                                        <option value="UTC+00:00">UTC+00:00 (GMT)</option>
                                                        <option value="UTC-05:00">UTC-05:00 (EST)</option>
                                                        <option value="UTC+08:00">UTC+08:00 (CST)</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Default Admin Email</label>
                                                    <input type="email" class="form-control" id="adminEmail"
                                                        value="admin@company.com">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-tools me-2"></i>Maintenance Mode
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="maintenanceMode">
                                                        <label class="form-check-label" for="maintenanceMode">
                                                            Enable Maintenance Mode
                                                        </label>
                                                    </div>
                                                    <small class="text-muted">When enabled, users cannot access the system</small>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Maintenance Message</label>
                                                    <textarea class="form-control" id="maintenanceMessage" rows="3"
                                                        placeholder="System is under maintenance. Please try again later."></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <button class="btn btn-primary" onclick="updateMaintenance()">
                                                        <i class="fas fa-save"></i> Update Maintenance Settings
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-shield-alt me-2"></i>Security Settings
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Session Timeout (minutes)</label>
                                                    <input type="number" class="form-control" id="sessionTimeout"
                                                        value="30" min="5" max="480">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Max Login Attempts</label>
                                                    <input type="number" class="form-control" id="maxLoginAttempts"
                                                        value="5" min="3" max="10">
                                                </div>
                                                <div class="mb-3">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="twoFactorAuth" checked>
                                                        <label class="form-check-label" for="twoFactorAuth">
                                                            Enable Two-Factor Authentication
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-database me-2"></i>Backup Settings
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Automatic Backup</label>
                                                    <select class="form-select" id="backupFrequency">
                                                        <option value="daily" selected>Daily</option>
                                                        <option value="weekly">Weekly</option>
                                                        <option value="monthly">Monthly</option>
                                                        <option value="disabled">Disabled</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Backup Time</label>
                                                    <input type="time" class="form-control" id="backupTime"
                                                        value="03:00">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Retention Period (days)</label>
                                                    <input type="number" class="form-control" id="retentionPeriod"
                                                        value="30" min="7" max="365">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 mb-4">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-bell me-2"></i>Notification Settings
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="emailNotifications" checked>
                                                            <label class="form-check-label" for="emailNotifications">
                                                                Email Notifications
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="systemAlerts" checked>
                                                            <label class="form-check-label" for="systemAlerts">
                                                                System Alerts
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox"
                                                                id="securityAlerts" checked>
                                                            <label class="form-check-label" for="securityAlerts">
                                                                Security Alerts
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary btn-lg me-3">
                                        <i class="fas fa-save me-2"></i>Save Settings
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-lg">
                                        <i class="fas fa-undo me-2"></i>Reset to Default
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
        async function loadMaintenanceStatus() {
            try {
                const response = await fetch('maintenance_control.php?action=status');
                
                // Check if response is OK and content type is JSON
                if (!response.ok) {
                    console.error('Failed to load maintenance status: HTTP ' + response.status);
                    return;
                }
                
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    console.error('Invalid response format. Expected JSON.');
                    return;
                }
                
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('maintenanceMode').checked = result.maintenance_mode;
                    document.getElementById('maintenanceMessage').value = result.maintenance_message;
                } else {
                    console.error('API Error:', result.message);
                }
            } catch (error) {
                console.error('Failed to load maintenance status:', error);
            }
        }

        async function updateMaintenance() {
            const enabled = document.getElementById('maintenanceMode').checked;
            const message = document.getElementById('maintenanceMessage').value;
            
            const action = enabled ? 'enable' : 'disable';
            
            try {
                const response = await fetch(`maintenance_control.php?action=${action}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: `message=${encodeURIComponent(message)}`
                });
                
                // Check if response is OK and content type is JSON
                if (!response.ok) {
                    console.error('Failed to update maintenance: HTTP ' + response.status);
                    alert('Failed to update maintenance mode. Please try again.');
                    return;
                }
                
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    console.error('Invalid response format. Expected JSON.');
                    alert('Failed to update maintenance mode. Invalid response format.');
                    return;
                }
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                } else {
                    console.error('API Error:', result.message);
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to update maintenance mode');
            }
        }

        // Load maintenance status on page load
        loadMaintenanceStatus();
        
        // Save settings
        async function saveSettings(event) {
            event.preventDefault();
            
            const settings = {
                site_config: {
                    site_name: document.getElementById('siteName').value,
                    timezone: document.getElementById('timeZone').value,
                    admin_email: document.getElementById('adminEmail').value
                },
                security: {
                    session_timeout: parseInt(document.getElementById('sessionTimeout').value),
                    max_login_attempts: parseInt(document.getElementById('maxLoginAttempts').value),
                    two_factor_auth: document.getElementById('twoFactorAuth').checked
                },
                backup: {
                    auto_backup: document.getElementById('backupFrequency').value,
                    backup_time: document.getElementById('backupTime').value,
                    retention_days: parseInt(document.getElementById('retentionPeriod').value)
                },
                notifications: {
                    email_notifications: document.getElementById('emailNotifications').checked,
                    system_alerts: document.getElementById('systemAlerts').checked,
                    security_alerts: document.getElementById('securityAlerts').checked
                }
            };
            
            try {
                const response = await fetch('admin_settings_api.php?action=save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(settings)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Settings saved successfully!');
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Failed to save settings');
            }
        }
    </script>
</body>

</html>