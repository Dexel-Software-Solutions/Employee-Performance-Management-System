<?php
require_once 'session_check.php';
require_once 'connection.php';
require_once 'calendar_helper.php';
require_once 'best_employee_popup.php';
$user = checkUserSession(3); // Employee role only

// Fetch real dashboard data using prepared statements to prevent SQL injection
Database::setupConnection();
$mysqli = Database::$connection;

// Get completed tasks count
$stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks WHERE assigned_to_user_id = ? AND status = 'completed'");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$completedTasks = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

// Get incomplete tasks count
$stmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks WHERE assigned_to_user_id = ? AND status != 'completed'");
$stmt->bind_param("i", $user['id']);
$stmt->execute();
$incompleteTasks = $stmt->get_result()->fetch_assoc()['count'];
$stmt->close();

$totalTasks = $completedTasks + $incompleteTasks;
$progressPercent = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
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
                    <i class="fas fa-user-circle me-2"></i>
                    <span>Employee Portal</span>
                </a>
                <button class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <ul class="sidebar-nav">
                <li><a href="employee-dashboard.php" class="active">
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
                        <span class="notification-badge">3</span>
                    </button>
                    <button class="support-btn btn btn-outline-primary ms-2">
                        <i class="fas fa-headset"></i>
                        <span class="d-none d-md-inline ms-1">Support</span>
                    </button>

                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                            <p class="user-role">Employee</p>
                        </div>
                        <img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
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
            <!-- new -->

            <!-- Content -->
            <div class="content">
                <!-- Welcome Section -->
                <div class="welcome-section fade-in">
                    <h1>Hello <?php echo htmlspecialchars($user['first_name']); ?></h1>
                    <h2>Welcome to Employee Dashboard</h2>
                </div>

                <div class="row">
                    <!-- Work Progress Pie Chart -->
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card slide-in-left" style="animation-delay: 0.1s;">
                            <h5 class="mb-3">
                                <i class="fas fa-chart-pie text-primary me-2"></i>
                                Work Progress on December
                            </h5>
                            <div class="chart-container">
                                <div class="chart-placeholder">
                                    <i class="fas fa-chart-pie fa-4x text-primary mb-3"></i>
                                    <h5 class="text-muted">Monthly Progress Chart</h5>
                                    <p class="text-muted">Visual representation of your work completion</p>
                                    <div class="progress mt-3" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: <?php echo $progressPercent; ?>%"><?php echo $progressPercent; ?>% Complete</div>
                                    </div>          
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Calendar -->
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.2s;">
                            <h5 class="mb-3">
                                <i class="fas fa-calendar text-success me-2"></i>
                                Calendar
                            </h5>
                            <div class="calendar-container">
                                <?php echo generateCalendarHeader(); ?>
                                <div class="calendar-grid">
                                    <div class="calendar-day">Su</div>
                                    <div class="calendar-day">Mo</div>
                                    <div class="calendar-day">Tu</div>
                                    <div class="calendar-day">We</div>
                                    <div class="calendar-day">Th</div>
                                    <div class="calendar-day">Fr</div>
                                    <div class="calendar-day">Sa</div>
                                    <?php echo generateCalendarGrid(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Task Statistics -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.3s;">
                            <div class="stat-icon text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-number text-success"><?php echo $completedTasks; ?></div>
                            <div class="stat-label">Completed Tasks</div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.4s;">
                            <div class="stat-icon text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-number text-warning"><?php echo $incompleteTasks; ?></div>
                            <div class="stat-label">Incomplete Tasks</div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.5s;">
                            <div class="stat-icon text-primary">
                                <i class="fas fa-list-ul"></i>
                            </div>
                            <div class="stat-number text-primary"><?php echo $totalTasks; ?></div>
                            <div class="stat-label">Total Tasks</div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity & Quick Actions -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.6s;">
                            <h5 class="mb-3">
                                <i class="fas fa-history text-info me-2"></i>
                                Recent Activity
                            </h5>
                            <div class="list-group list-group-flush">
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-plus-circle text-success me-2"></i>
                                        Task "Website Redesign" created
                                    </div>
                                    <small class="text-muted">10 min ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-check text-success me-2"></i>
                                        Task "Database Backup" completed
                                    </div>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-star text-warning me-2"></i>
                                        Received 8/10 rating for "Report Writing"
                                    </div>
                                    <small class="text-muted">Yesterday</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-upload text-info me-2"></i>
                                        Evidence submitted for "Meeting Minutes"
                                    </div>
                                    <small class="text-muted">2 days ago</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.7s;">
                            <h5 class="mb-3">
                                <i class="fas fa-rocket text-primary me-2"></i>
                                Quick Actions
                            </h5>
                            <div class="d-grid gap-2">
                                <a href="employee-create-task.php" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Create New Task
                                </a>
                                <a href="employee-tasks.php" class="btn btn-outline-success">
                                    <i class="fas fa-list me-2"></i>View All Tasks
                                </a>
                                <a href="employee-progress.php" class="btn btn-outline-info">
                                    <i class="fas fa-chart-line me-2"></i>Check Progress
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

    <script>
        // Pass PHP session user data to JavaScript
        window.currentUser = {
            username: '<?php echo addslashes($user['username']); ?>',
            role: 'employee',
            loginAt: Date.now()
        };
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="best_employee_popup.js"></script>
    
    <script>
        // Function to change calendar month
        function changeCalendarMonth(month, year) {
            // In a full implementation, this would make an AJAX call to update the calendar
            // For now, we'll just show an alert
            alert('Calendar would update to ' + month + '/' + year + ' in a full implementation');
        }
    </script>
    
    <?php include 'footer.php'; ?>
</body>
</html>