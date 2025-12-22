<?php
require_once 'connection.php';

// session_start();

// // Support both old and new session formats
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
    <title>Reports - System Administrator</title>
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
                <li><a href="admin-reports.php" class="active">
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
                    <h4>Reports</h4>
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
                    <!-- Report Navigation -->
                    <div class="col-12 mb-4">
                        <div class="dashboard-card">
                            <div class="row text-center">
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-primary w-100 report-btn" data-report="user">
                                        <i class="fas fa-users fa-2x mb-2"></i><br>
                                        User Report
                                    </button>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-success w-100 report-btn" data-report="security">
                                        <i class="fas fa-shield-alt fa-2x mb-2"></i><br>
                                        Security Report
                                    </button>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-info w-100 report-btn" data-report="database">
                                        <i class="fas fa-database fa-2x mb-2"></i><br>
                                        Database & Backup
                                    </button>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <button class="btn btn-outline-warning w-100 report-btn" data-report="performance">
                                        <i class="fas fa-chart-line fa-2x mb-2"></i><br>
                                        System Usage
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Report -->
                    <div class="col-12 report-section" id="user-report">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-users text-primary me-2"></i>
                                User Activity Report
                            </h5>

                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="stat-card text-center">
                                        <div class="stat-icon text-primary">
                                            <i class="fas fa-users-cog"></i>
                                        </div>
                                        <div class="stat-number text-primary" id="reportAdminCount">0</div>
                                        <div class="stat-label">System Administrators</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-card text-center">
                                        <div class="stat-icon text-success">
                                            <i class="fas fa-user-tie"></i>
                                        </div>
                                        <div class="stat-number text-success" id="reportSupervisorCount">0</div>
                                        <div class="stat-label">Supervisors</div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="stat-card text-center">
                                        <div class="stat-icon text-info">
                                            <i class="fas fa-users"></i>
                                        </div>
                                        <div class="stat-number text-info" id="reportEmployeeCount">0</div>
                                        <div class="stat-label">Employees</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <a href="admin_export.php?type=users" class="btn btn-success">
                                    <i class="fas fa-download me-2"></i>Download Excel Report
                                </a>
                                <a href="admin_export.php?type=backup" class="btn btn-primary ms-2">
                                    <i class="fas fa-database me-2"></i>Backup Database
                                </a>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Username</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody id="userActivityTable">
                                        <tr>
                                            <td colspan="6" class="text-center">Loading user data...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Security Report -->
                    <div class="col-12 report-section d-none" id="security-report">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-shield-alt text-success me-2"></i>
                                Security Report
                            </h5>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Username</th>
                                            <th>IP Address</th>
                                            <th>Login Time</th>
                                            <th>Failed Attempts</th>
                                            <th>Working Hours</th>
                                            <th>Suspicious Activity</th>
                                        </tr>
                                    </thead>
                                    <tbody id="securityReportTable">
                                        <tr>
                                            <td colspan="6" class="text-center">Loading security data...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Database Report -->
                    <div class="col-12 report-section d-none" id="database-report">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-database text-info me-2"></i>
                                Database & Backup Reports
                            </h5>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body" id="lastBackupStatus">
                                            <h6 class="card-title">Last Backup Status</h6>
                                            <p class="card-text">
                                                <strong>Date:</strong> Loading...<br>
                                                <strong>Status:</strong> <span class="badge bg-secondary">-</span><br>
                                                <strong>Size:</strong> Loading...
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card">
                                        <div class="card-body" id="databaseGrowth">
                                            <h6 class="card-title">Database Growth</h6>
                                            <p class="card-text">
                                                <strong>Current Size:</strong> Loading...<br>
                                                <strong>Growth Rate:</strong> Loading...<br>
                                                <strong>Status:</strong> <span class="badge bg-secondary">-</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Maintenance Alert:</strong> Scheduled maintenance on 2025-01-15 at 02:00 AM
                            </div>
                            <div class="alert alert-info">
                                <i class="fas fa-database me-2"></i>
                                <strong>Database Alert:</strong> Monthly database dump scheduled for 2025-12-31 at 01:00 AM
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Backup Date</th>
                                            <th>Status</th>
                                            <th>Size</th>
                                            <th>Duration</th>
                                            <th>Location</th>
                                        </tr>
                                    </thead>
                                    <tbody id="backupHistoryTable">
                                        <tr>
                                            <td colspan="5" class="text-center">Loading backup history...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Performance Report -->
                    <div class="col-12 report-section d-none" id="performance-report">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-line text-warning me-2"></i>
                                System Performance & Usage
                            </h5>

                            <div class="row mb-4">
                                <div class="col-md-3">
                                    <div class="card text-center" for="cpu-usage">
                                        <div class="card-body">
                                            <h6>CPU Usage</h6>
                                            <div class="progress mb-2">
                                                <div class="progress-bar bg-success" style="width: 45%"></div>
                                            </div>
                                            <small>45%</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center" for="memory-usage">
                                        <div class="card-body">
                                            <h6>Memory Usage</h6>
                                            <div class="progress mb-2">
                                                <div class="progress-bar bg-warning" style="width: 72%"></div>
                                            </div>
                                            <small>72%</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center" for="disk-usage">
                                        <div class="card-body">
                                            <h6>Disk Usage</h6>
                                            <div class="progress mb-2">
                                                <div class="progress-bar bg-info" style="width: 38%"></div>
                                            </div>
                                            <small>38%</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center" for="network-load">
                                        <div class="card-body">
                                            <h6>Network Load</h6>
                                            <div class="progress mb-2">
                                                <div class="progress-bar bg-primary" style="width: 25%"></div>
                                            </div>
                                            <small>25%</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Role</th>
                                            <th>First Login</th>
                                            <th>Last Login</th>
                                            <th>Duration (mins)</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody id="performanceReportTable">
                                        <tr>
                                            <td colspan="6" class="text-center">Loading performance data...</td>
                                        </tr>
                                    </tbody>
                                </table>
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
    <script src="script.js"></script>
    <script>
        // Report section switching
        document.querySelectorAll('.report-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const reportType = this.getAttribute('data-report');

                // Hide all report sections
                document.querySelectorAll('.report-section').forEach(section => {
                    section.classList.add('d-none');
                });

                // Show selected report section
                document.getElementById(reportType + '-report').classList.remove('d-none');

                // Update button states
                document.querySelectorAll('.report-btn').forEach(b => {
                    b.classList.remove('btn-primary', 'btn-success', 'btn-info', 'btn-warning');
                    b.classList.add('btn-outline-primary', 'btn-outline-success', 'btn-outline-info', 'btn-outline-warning');
                });

                // Highlight active button
                this.classList.remove('btn-outline-primary', 'btn-outline-success', 'btn-outline-info', 'btn-outline-warning');
                if (reportType === 'user') this.classList.add('btn-primary');
                else if (reportType === 'security') this.classList.add('btn-success');
                else if (reportType === 'database') this.classList.add('btn-info');
                else if (reportType === 'performance') this.classList.add('btn-warning');
                
                // Load data for the selected report
                if (reportType === 'security') loadSecurityReport();
                else if (reportType === 'database') loadDatabaseReport();
                else if (reportType === 'performance') loadPerformanceReport();
            });
        });

        // Show user report by default
        document.querySelector('[data-report="user"]').click();
        
        // Load Security Report
        async function loadSecurityReport() {
            try {
                const response = await fetch('admin_security_report.php');
                const result = await response.json();
                
                if (result.success && result.data) {
                    const tbody = document.getElementById('securityReportTable');
                    tbody.innerHTML = '';
                    
                    result.data.forEach(user => {
                        tbody.innerHTML += `
                            <tr>
                                <td>${user.username}</td>
                                <td>${user.ip_address || 'N/A'}</td>
                                <td>${user.last_login || 'N/A'}</td>
                                <td><span class="badge bg-${user.failed_attempts > 0 ? 'danger' : 'success'}">${user.failed_attempts}</span></td>
                                <td>${user.working_hours}</td>
                                <td><span class="badge bg-${user.suspicious_activity === 'None' ? 'success' : 'warning'}">${user.suspicious_activity}</span></td>
                            </tr>
                        `;
                    });
                }
            } catch (error) {
                console.error('Failed to load security report:', error);
            }
        }
        
        // Load Database Report
        async function loadDatabaseReport() {
            try {
                const response = await fetch('admin_database_report.php');
                const result = await response.json();
                
                if (result.success && result.data) {
                    const data = result.data;
                    
                    // Update last backup status
                    if (data.last_backup) {
                        document.getElementById('lastBackupStatus').innerHTML = `
                            <h6 class="card-title">Last Backup Status</h6>
                            <p class="card-text">
                                <strong>Date:</strong> ${data.last_backup.backup_date}<br>
                                <strong>Status:</strong> <span class="badge bg-success">${data.last_backup.status}</span><br>
                                <strong>Size:</strong> ${data.last_backup.size}
                            </p>
                        `;
                    }
                    
                    // Update database growth
                    document.getElementById('databaseGrowth').innerHTML = `
                        <h6 class="card-title">Database Growth</h6>
                        <p class="card-text">
                            <strong>Current Size:</strong> ${data.database.total_size_gb} GB<br>
                            <strong>Growth Rate:</strong> +${data.database.growth_rate}% this month<br>
                            <strong>Status:</strong> <span class="badge bg-success">Normal</span>
                        </p>
                    `;
                    
                    // Update backup history table
                    const tbody = document.getElementById('backupHistoryTable');
                    tbody.innerHTML = '';
                    
                    data.backups.forEach(backup => {
                        const statusClass = backup.status === 'Success' ? 'success' : 'danger';
                        tbody.innerHTML += `
                            <tr>
                                <td>${backup.backup_date}</td>
                                <td><span class="badge bg-${statusClass}">${backup.status}</span></td>
                                <td>${backup.size}</td>
                                <td>${backup.duration}</td>
                                <td>${backup.location}</td>
                            </tr>
                        `;
                    });
                }
            } catch (error) {
                console.error('Failed to load database report:', error);
            }
        }
        
        // Load Performance Report
        async function loadPerformanceReport() {
            try {
                const response = await fetch('admin_performance_report.php');
                const result = await response.json();
                
                if (result.success && result.data) {
                    const data = result.data;
                    const tbody = document.getElementById('performanceReportTable');
                    tbody.innerHTML = '';
                    
                    // Also load system usage data when performance report is loaded
                    loadSystemUsageData();
                    
                    (Array.isArray(data) ? data : data.users || []).forEach(user => {
                        const statusClass = user.status === 'Active' ? 'success' : 'secondary';
                        tbody.innerHTML += `
                            <tr>
                                <td>${user.username}</td>
                                <td>${user.role}</td>
                                <td>${user.first_login || 'N/A'}</td>
                                <td>${user.last_login || 'N/A'}</td>
                                <td>${user.duration_mins || 0}</td>
                                <td><span class="badge bg-${statusClass}">${user.status}</span></td>
                            </tr>
                        `;
                    });
                }
            } catch (error) {
                console.error('Failed to load performance report:', error);
            }
        }
        
        // Load System Usage Data
        async function loadSystemUsageData() {
            try {
                const response = await fetch('admin_system_usage.php');
                const result = await response.json();
                
                if (result.success && result.data) {
                    const data = result.data;
                    
                    // Update CPU Usage
                    document.querySelector('[for="cpu-usage"] .progress-bar').style.width = data.cpu_usage + '%';
                    document.querySelector('[for="cpu-usage"] small').textContent = data.cpu_usage + '%';
                    
                    // Update Memory Usage
                    document.querySelector('[for="memory-usage"] .progress-bar').style.width = data.memory_usage + '%';
                    document.querySelector('[for="memory-usage"] small').textContent = data.memory_usage + '%';
                    
                    // Update Disk Usage
                    document.querySelector('[for="disk-usage"] .progress-bar').style.width = data.disk_usage + '%';
                    document.querySelector('[for="disk-usage"] small').textContent = data.disk_usage + '%';
                    
                    // Update Network Load
                    document.querySelector('[for="network-load"] .progress-bar').style.width = data.network_load + '%';
                    document.querySelector('[for="network-load"] small').textContent = data.network_load + '%';
                }
            } catch (error) {
                console.error('Failed to load system usage data:', error);
            }
        }
        
        // Load user activity data
        async function loadUserActivity() {
            try {
                const response = await fetch('admin_user_activity.php');
                const result = await response.json();
                
                if (result.success) {
                    const tbody = document.getElementById('userActivityTable');
                    tbody.innerHTML = '';
                    
                    result.data.forEach(user => {
                        const statusClass = user.status_name === 'Active' ? 'bg-success' : user.status_name === 'Inactive' ? 'bg-danger' : 'bg-warning';
                        const roleClass = user.role_name === 'System Administrator' ? 'bg-primary' : user.role_name === 'Supervisor' ? 'bg-success' : 'bg-info';
                        
                        tbody.innerHTML += `
                            <tr>
                                <td>${user.username}</td>
                                <td>${user.first_name} ${user.last_name}</td>
                                <td>${user.email}</td>
                                <td><span class="badge ${roleClass}">${user.role_name}</span></td>
                                <td><span class="badge ${statusClass}">${user.status_name}</span></td>
                                <td>${new Date(user.created_at).toLocaleDateString()}</td>
                            </tr>
                        `;
                    });
                } else {
                    document.getElementById('userActivityTable').innerHTML = '<tr><td colspan="6" class="text-center text-danger">Failed to load user data</td></tr>';
                }
            } catch (error) {
                document.getElementById('userActivityTable').innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error loading user data</td></tr>';
            }
        }
        
        // Load user counts
        async function loadUserCounts() {
            try {
                const response = await fetch('admin_live_stats.php');
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('reportAdminCount').textContent = result.data.admin_count;
                    document.getElementById('reportSupervisorCount').textContent = result.data.supervisor_count;
                    document.getElementById('reportEmployeeCount').textContent = result.data.employee_count;
                }
            } catch (error) {
                console.error('Failed to load user counts:', error);
            }
        }
        
        // Load user activity when user report is shown
        const originalUserReportClick = document.querySelector('[data-report="user"]').onclick;
        document.querySelector('[data-report="user"]').onclick = function() {
            originalUserReportClick.call(this);
            setTimeout(() => {
                loadUserActivity();
                loadUserCounts();
            }, 100);
        };
        
        // Auto-refresh user activity and counts every 5 seconds
        setInterval(() => {
            if (!document.getElementById('user-report').classList.contains('d-none')) {
                loadUserActivity();
                loadUserCounts();
            }
        }, 5000);
    </script>
    
    <?php include 'footer.php'; ?>
</body>

</html>