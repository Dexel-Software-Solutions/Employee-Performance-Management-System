<?php
require_once 'session_check.php';
$user = checkUserSession(1); // Admin role only
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Administrator Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <div class="dashboard-container">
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
                <li><a href="admin-dashboard.php" class="active">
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

        <div class="main-content">
            <nav class="top-nav">
                <div class="nav-left container-fluid" style="display:flex; align-items: center;">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>Dashboard</h4>
                </div>

                <div class="nav-right">
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge" id="notificationBadge">0</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                            <p class="user-role">System Administrator</p>
                        </div>
                        <img src="https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
                            alt="Profile" class="profile-img" id="profileToggle">
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="logout.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="row mb-5" style="border: none; box-shadow: none; background-color: rgba(0, 0, 0, 0);">
                <div class="align-items-center justify-content-center d-flex mt-2" 
                    style="width: 250px; box-shadow: 0 4px 6px -2px rgba(0, 0, 0, 0.3); background-color: rgb(255, 255, 255);
                    border-bottom-left-radius: 10px; top: 85px; right: 0; position: absolute;">
                    <span class="nav-time" id="currentTime"></span>
                </div> 
            </div>

            <div class="content">
                <div class="welcome-section fade-in">
                    <h1>Hello <?php echo htmlspecialchars($user['first_name']); ?></h1>
                    <h2>Welcome to System Administrator Dashboard</h2>
                </div>

                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.1s;">
                            <div class="stat-icon text-primary">
                                <i class="fas fa-users-cog"></i>
                            </div>
                            <div class="stat-number text-primary" id="adminCount">0</div>
                            <div class="stat-label">System Administrators</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.2s;">
                            <div class="stat-icon text-success">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="stat-number text-success" id="supervisorCount">0</div>
                            <div class="stat-label">Supervisors</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.3s;">
                            <div class="stat-icon text-info">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number text-info" id="employeeCount">0</div>
                            <div class="stat-label">Employees</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.4s;">
                            <div class="stat-icon text-warning">
                                <i class="fas fa-users-slash"></i>
                            </div>
                            <div class="stat-number text-warning" id="inactiveCount">0</div>
                            <div class="stat-label">Inactive Users</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.5s;">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-line text-primary me-2"></i>
                                System Activity Overview
                            </h5>
                            <div class="chart-container">
                                <div class="chart-placeholder">
                                    <i class="fas fa-chart-area fa-4x text-muted mb-3"></i>
                                    <h5 class="text-muted">System Activity Chart</h5>
                                    <p class="text-muted">Interactive chart showing system usage patterns</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.6s;">
                            <h5 class="mb-3">
                                <i class="fas fa-calendar text-success me-2"></i>
                                System Calendar
                            </h5>
                            <div class="calendar-container">
                                <div class="calendar-header">
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                    <h6 class="mb-0">January 2025</h6>
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </div>
                                <div class="calendar-grid">
                                    <div class="calendar-day">Su</div>
                                    <div class="calendar-day">Mo</div>
                                    <div class="calendar-day">Tu</div>
                                    <div class="calendar-day">We</div>
                                    <div class="calendar-day">Th</div>
                                    <div class="calendar-day">Fr</div>
                                    <div class="calendar-day">Sa</div>
                                    <div class="calendar-day today">13</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card slide-in-left" style="animation-delay: 0.7s;">
                            <h5 class="mb-3">
                                <i class="fas fa-history text-info me-2"></i>
                                Recent System Activities
                            </h5>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-user-plus text-success me-2"></i>
                                        New user registered: Sarah Johnson
                                    </div>
                                    <small class="text-muted">2 min ago</small>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-database text-primary me-2"></i>
                                        Database backup completed
                                    </div>
                                    <small class="text-muted">15 min ago</small>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-shield-alt text-warning me-2"></i>
                                        Security scan initiated
                                    </div>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.8s;">
                            <h5 class="mb-3">
                                <i class="fas fa-heartbeat text-danger me-2"></i>
                                System Health
                            </h5>
                            <div id="systemHealth">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>CPU Usage</span>
                                        <span class="text-success" id="cpuUsage">Loading...</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" id="cpuBar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Memory Usage</span>
                                        <span class="text-warning" id="memoryUsage">Loading...</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-warning" id="memoryBar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Disk Usage</span>
                                        <span class="text-info" id="diskUsage">Loading...</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-info" id="diskBar" style="width: 0%"></div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Network Load</span>
                                        <span class="text-primary" id="networkUsage">Loading...</span>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar bg-primary" id="networkBar" style="width: 0%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        async function updateSystemHealth() {
            try {
                const response = await fetch('system_health.php');
                const result = await response.json();
                
                if (result.success) {
                    const system = result.data.system;
                    
                    document.getElementById('cpuUsage').textContent = system.cpu_usage + '%';
                    document.getElementById('cpuBar').style.width = system.cpu_usage + '%';
                    
                    document.getElementById('memoryUsage').textContent = system.memory_usage + '%';
                    document.getElementById('memoryBar').style.width = system.memory_usage + '%';
                    
                    document.getElementById('diskUsage').textContent = system.disk_usage + '%';
                    document.getElementById('diskBar').style.width = system.disk_usage + '%';
                    
                    document.getElementById('networkUsage').textContent = system.network_load + '%';
                    document.getElementById('networkBar').style.width = system.network_load + '%';
                }
            } catch (error) {
                console.error('Failed to update system health:', error);
            }
        }
        
        async function updateUserCounts() {
            try {
                const response = await fetch('api_dashboard_data.php');
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('adminCount').textContent = result.data.admin_count;
                    document.getElementById('supervisorCount').textContent = result.data.supervisor_count;
                    document.getElementById('employeeCount').textContent = result.data.employee_count;
                    document.getElementById('inactiveCount').textContent = result.data.inactive_count;
                }
            } catch (error) {
                console.error('Failed to update user counts:', error);
            }
        }
        
        async function updateSystemActivities() {
            try {
                const response = await fetch('api_system_activity.php');
                const result = await response.json();
                
                if (result.success) {
                    // Update recent activities list
                    console.log('System activities updated:', result.data.activities);
                }
            } catch (error) {
                console.error('Failed to update system activities:', error);
            }
        }
        
        updateSystemHealth();
        updateUserCounts();
        updateSystemActivities();
        setInterval(updateSystemHealth, 5000);
        setInterval(updateUserCounts, 3000);
        setInterval(updateSystemActivities, 10000);
    </script>
</body>
</html>