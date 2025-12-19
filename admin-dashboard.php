<?php
require_once 'session_check.php';
$user = checkUserSession(1); // Admin role only
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
                <li><a href="admin-dashboard.php" class="active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="admin-registration.php">
                    <i class="fas fa-user-plus"></i>
                    <span>User Registration</span>
                </a></li>
                <li><a href="admin-reports.php">
                    <i class="fas fa-file-alt"></i>
                    <span>Reports</span>
                </a></li>
                <li><a href="admin-settings.php">
                    <i class="fas fa-cog"></i>
                    <span>System Settings</span>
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
                    <h4>Dashboard</h4>
                </div>
                <div class="nav-right">
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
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

            <!-- Content -->
            <div class="content">
                <!-- Welcome Section -->
                <div class="welcome-section">
                    <h1>Hello <?php echo htmlspecialchars($user['first_name']); ?></h1>
                    <h2>Welcome to Admin Dashboard</h2>
                </div>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card">
                            <div class="stat-icon text-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number text-primary">142</div>
                            <div class="stat-label">Total Users</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card">
                            <div class="stat-icon text-success">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="stat-number text-success">284</div>
                            <div class="stat-label">Total Tasks</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card">
                            <div class="stat-icon text-info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-number text-info">78%</div>
                            <div class="stat-label">System Uptime</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card">
                            <div class="stat-icon text-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-number text-warning">3</div>
                            <div class="stat-label">Pending Issues</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- System Activity Chart -->
                    <div class="col-lg-8 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-area text-primary me-2"></i>
                                System Activity
                            </h5>
                            <div class="chart-container">
                                <div class="chart-placeholder">
                                    <i class="fas fa-chart-area fa-4x text-primary mb-3"></i>
                                    <h5 class="text-muted">Activity Monitoring Chart</h5>
                                    <p class="text-muted">Real-time system performance and user activity</p>
                                    <div class="progress mt-4">
                                        <div class="progress-bar bg-success" style="width: 65%">CPU: 65%</div>
                                        <div class="progress-bar bg-info" style="width: 20%">Memory: 20%</div>
                                        <div class="progress-bar bg-warning" style="width: 10%">Disk: 10%</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar -->
                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-calendar text-success me-2"></i>
                                Calendar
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
                                    <div class="calendar-day other-month">29</div>
                                    <div class="calendar-day other-month">30</div>
                                    <div class="calendar-day other-month">31</div>
                                    <div class="calendar-day">1</div>
                                    <div class="calendar-day">2</div>
                                    <div class="calendar-day">3</div>
                                    <div class="calendar-day">4</div>
                                    <div class="calendar-day">5</div>
                                    <div class="calendar-day">6</div>
                                    <div class="calendar-day">7</div>
                                    <div class="calendar-day">8</div>
                                    <div class="calendar-day">9</div>
                                    <div class="calendar-day">10</div>
                                    <div class="calendar-day">11</div>
                                    <div class="calendar-day">12</div>
                                    <div class="calendar-day today">13</div>
                                    <div class="calendar-day">14</div>
                                    <div class="calendar-day">15</div>
                                    <div class="calendar-day">16</div>
                                    <div class="calendar-day">17</div>
                                    <div class="calendar-day">18</div>
                                    <div class="calendar-day">19</div>
                                    <div class="calendar-day">20</div>
                                    <div class="calendar-day">21</div>
                                    <div class="calendar-day">22</div>
                                    <div class="calendar-day">23</div>
                                    <div class="calendar-day">24</div>
                                    <div class="calendar-day">25</div>
                                    <div class="calendar-day">26</div>
                                    <div class="calendar-day">27</div>
                                    <div class="calendar-day">28</div>
                                    <div class="calendar-day">29</div>
                                    <div class="calendar-day">30</div>
                                    <div class="calendar-day">31</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity & System Status -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-history text-info me-2"></i>
                                Recent Activity
                            </h5>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-user-plus text-success me-2"></i>
                                        New user "Robert Chen" registered
                                    </div>
                                    <small class="text-muted">2 min ago</small>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-database text-warning me-2"></i>
                                        Database backup completed
                                    </div>
                                    <small class="text-muted">15 min ago</small>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-shield-alt text-info me-2"></i>
                                        Security scan performed
                                    </div>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-cog text-primary me-2"></i>
                                        System settings updated
                                    </div>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-server text-primary me-2"></i>
                                System Status
                            </h5>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <span>Database</span>
                                    <span class="badge bg-success">Online</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <span>Web Server</span>
                                    <span class="badge bg-success">Online</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <span>Email Service</span>
                                    <span class="badge bg-success">Online</span>
                                </div>
                                <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <span>Backup Service</span>
                                    <span class="badge bg-warning">Pending</span>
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
</body>
</html>