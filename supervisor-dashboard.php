<?php
require_once 'session_check.php';
require_once 'connection.php';
$user = checkUserSession(2); // Supervisor role only
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard</title>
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
                    <i class="fas fa-user-tie me-2"></i>
                    <span>Supervisor Panel</span>
                </a>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <ul class="sidebar-nav">
                <li><a href="supervisor-dashboard.php" class="active">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a></li>
                <li><a href="supervisor-employee-tasks.php">
                        <i class="fas fa-tasks"></i>
                        <span>Employee Tasks</span>
                    </a></li>
                <li><a href="supervisor-employee-progress.php">
                        <i class="fas fa-chart-line"></i>
                        <span>Employee Progress</span>
                    </a></li>
                <li><a href="supervisor-reports.php">
                        <i class="fas fa-file-alt"></i>
                        <span>Reports</span>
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
                    <h4>Dashboard</h4>
                </div>


                <div class="nav-right">
                    <!-- <span class="nav-time" id="currentTime"></span> -->
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">7</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                            <p class="user-role">Supervisor</p>
                        </div>
                        <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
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

            <!--  -->
            <!-- Date/Time -->
            <div class="row mb-5" style="border: none; box-shadow: none; background-color: rgba(0, 0, 0, 0); ">


                <div class="align-items-center justify-content-center d-flex"
                    style="width: 250px; box-shadow:  0 4px 6px -2px rgba(0, 0, 0, 0.3); background-color: rgb(255, 255, 255);
                    border-bottom-left-radius: 10px; 
                    top: 85px; right: 0; position: absolute;">

                    <span class="nav-time" id="currentTime"></span>

                </div>
            </div>
            <!--  -->

            <!-- Content -->
            <div class="content">
                <!-- Welcome Section -->
                <div class="welcome-section fade-in">
                    <h1>Hello <?php echo htmlspecialchars($user['first_name']); ?></h1>
                    <h2>Welcome to Supervisor Dashboard</h2>
                </div>

                <!-- Statistics Cards -->
                <div class="row">
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.1s;">
                            <div class="stat-icon text-primary">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-number text-primary" id="employeeCount">0</div>
                            <div class="stat-label">Total Employees</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.2s;">
                            <div class="stat-icon text-success">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="stat-number text-success" id="totalTasks">0</div>
                            <div class="stat-label">Total Tasks</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.3s;">
                            <div class="stat-icon text-info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-number text-info">54%</div>
                            <div class="stat-label">Average Progress</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.4s;">
                            <div class="stat-icon text-warning">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="stat-number text-warning">13</div>
                            <div class="stat-label">Need Attention</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Team Performance Bar Chart -->
                    <div class="col-lg-8 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.5s;">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-bar text-primary me-2"></i>
                                Team Performance Overview
                            </h5>
                            <div class="chart-container">
                                <div class="chart-placeholder">
                                    <i class="fas fa-chart-bar fa-4x text-primary mb-3"></i>
                                    <h5 class="text-muted">Team Performance Chart</h5>
                                    <p class="text-muted">Visual representation of team productivity metrics</p>
                                    <!-- Sample performance bars -->
                                    <div class="row text-center mt-4">
                                        <div class="col">
                                            <div class="mb-2">Sarah</div>
                                            <div class="progress" style="height: 100px; writing-mode: bt-lr;">
                                                <div class="progress-bar bg-success" style="width: 85%"></div>
                                            </div>
                                            <small>85%</small>
                                        </div>
                                        <div class="col">
                                            <div class="mb-2">John</div>
                                            <div class="progress" style="height: 100px;">
                                                <div class="progress-bar bg-info" style="width: 72%"></div>
                                            </div>
                                            <small>72%</small>
                                        </div>
                                        <div class="col">
                                            <div class="mb-2">Emily</div>
                                            <div class="progress" style="height: 100px;">
                                                <div class="progress-bar bg-warning" style="width: 65%"></div>
                                            </div>
                                            <small>65%</small>
                                        </div>
                                        <div class="col">
                                            <div class="mb-2">David</div>
                                            <div class="progress" style="height: 100px;">
                                                <div class="progress-bar bg-primary" style="width: 78%"></div>
                                            </div>
                                            <small>78%</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar -->
                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.6s;">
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

                <!-- Recent Activity & Quick Actions -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="dashboard-card slide-in-left" style="animation-delay: 0.7s;">
                            <h5 class="mb-3">
                                <i class="fas fa-history text-info me-2"></i>
                                Recent Activity
                            </h5>
                            <div class="list-group list-group-flush">
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-user-plus text-success me-2"></i>
                                        New employee "Michael Johnson" registered
                                    </div>
                                    <small class="text-muted">5 min ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-tasks text-warning me-2"></i>
                                        3 tasks pending review
                                    </div>
                                    <small class="text-muted">15 min ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-chart-line text-info me-2"></i>
                                        Monthly report generated
                                    </div>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-bell text-danger me-2"></i>
                                        System maintenance scheduled
                                    </div>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.8s;">
                            <h5 class="mb-3">
                                <i class="fas fa-rocket text-primary me-2"></i>
                                Quick Actions
                            </h5>
                            <div class="d-grid gap-2">
                                <a href="supervisor-employee-tasks.php" class="btn btn-primary">
                                    <i class="fas fa-tasks me-2"></i>Review Tasks
                                </a>
                                <a href="supervisor-employee-progress.php" class="btn btn-outline-success">
                                    <i class="fas fa-chart-line me-2"></i>Team Progress
                                </a>
                                <a href="supervisor-reports.php" class="btn btn-outline-info">
                                    <i class="fas fa-file-alt me-2"></i>Generate Reports
                                </a>
                                <button class="btn btn-outline-warning">
                                    <i class="fas fa-bell me-2"></i>Notifications
                                </button>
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