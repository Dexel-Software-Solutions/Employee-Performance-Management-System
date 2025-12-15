<?php
// require_once __DIR__ . '/maintenance_block.php';
// checkMaintenanceForUsers();

// require_once 'session_check.php';
// $user = checkUserSession(2); // Supervisor role only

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

                <!-- Pending Tasks & Team Updates -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card slide-in-left" style="animation-delay: 0.7s;">
                            <h5 class="mb-3">
                                <i class="fas fa-clock text-warning me-2"></i>
                                Tasks Pending Review
                            </h5>
                            <div class="list-group list-group-flush">
                                <?php
                                $query = "SELECT 
                                                t.id AS task_id,
                                                t.title AS task_title,
                                                u.first_name,
                                                u.last_name,
                                                k.category_name,
                                                t.status
                                            FROM tasks t
                                            INNER JOIN users u ON t.assigned_to_user_id = u.id
                                            INNER JOIN kpi_categories k ON t.kpi_category_id = k.id
                                            WHERE t.status = 'pending_approval'";

                                $rs = Database::search($query);

                                if ($rs->num_rows > 0) {
                                    while ($row = $rs->fetch_assoc()) {
                                ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <div>
                                                <strong><?php echo htmlspecialchars($row['task_title'] . " " . $row['last_name']); ?></strong><br>
                                                <small class="text-muted">
                                                    <?php echo htmlspecialchars($row['category_name']); ?>
                                                </small>
                                            </div>
                                            <span class="badge bg-warning rounded-pill">
                                                <?php echo ucfirst(str_replace('_', ' ', $row['status'])); ?>
                                            </span>
                                        </div>
                                <?php
                                    }
                                } else {
                                    echo '<div class="text-center text-muted py-3">No tasks pending review</div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.8s;">
                            <h5 class="mb-3">
                                <i class="fas fa-bell text-info me-2"></i>
                                Recent Team Updates
                            </h5>
                            <div class="list-group list-group-flush">
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Sarah completed "Monthly Report"
                                    </div>
                                    <small class="text-muted">5 min ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-upload text-primary me-2"></i>
                                        John submitted evidence for "Training Session"
                                    </div>
                                    <small class="text-muted">20 min ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-plus text-success me-2"></i>
                                        Emily created new task "Team Meeting"
                                    </div>
                                    <small class="text-muted">1 hour ago</small>
                                </div>
                                <div
                                    class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                    <div>
                                        <i class="fas fa-star text-warning me-2"></i>
                                        David's task rated 9/10 stars
                                    </div>
                                    <small class="text-muted">2 hours ago</small>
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
    <script src="script.js"></script>
    <script>
        // Real-time data updates for supervisor dashboard
        // function updateDashboardStats() {
        //     // Update statistics with random variations to simulate real-time data
        //     const stats = {
        //         employees: Math.floor(Math.random() * 5) + 38,
        //         tasks: Math.floor(Math.random() * 10) + 220,
        //         progress: Math.floor(Math.random() * 10) + 50,
        //         attention: Math.floor(Math.random() * 5) + 10
        //     };

        //     document.querySelector('.stat-number.text-primary').textContent = stats.employees;
        //     document.querySelector('.stat-number.text-success').textContent = stats.tasks;
        //     document.querySelector('.stat-number.text-info').textContent = stats.progress + '%';
        //     document.querySelector('.stat-number.text-warning').textContent = stats.attention;
        // }

        // // Update notification badge
        // function updateNotifications() {
        //     const count = Math.floor(Math.random() * 5) + 5;
        //     document.querySelector('.notification-badge').textContent = count;
        // }

        // // Initial update and set intervals
        // updateDashboardStats();
        // updateNotifications();

        // setInterval(updateDashboardStats, 5000); // Update every 5 seconds
        // setInterval(updateNotifications, 10000); // Update every 10 seconds

        // // Enhanced real-time updates with API
        // async function updateAllSupervisorStats() {
        //     try {
        //         const response = await fetch('realtime_data.php?type=supervisor');
        //         const result = await response.json();

        //         if (result.success) {
        //             const data = result.data;
        //             document.querySelector('.stat-number.text-primary').textContent = data.total_employees;
        //             document.querySelector('.stat-number.text-success').textContent = data.total_tasks;
        //             document.querySelector('.stat-number.text-info').textContent = data.avg_progress + '%';
        //             document.querySelector('.stat-number.text-warning').textContent = data.need_attention;
        //             document.querySelector('.notification-badge').textContent = data.notifications;
        //         }
        //     } catch (error) {
        //         console.error('Failed to update supervisor stats:', error);
        //     }
        // }

        async function updateSupervisorStats() {
            try {
                const response = await fetch('api_dashboard_data.php');
                const result = await response.json();
                
                if (result.success) {
                    document.getElementById('employeeCount').textContent = result.data.total_employees;
                    document.getElementById('totalTasks').textContent = result.data.total_tasks;
                    document.querySelector('.stat-number.text-info').textContent = result.data.avg_progress + '%';
                    document.querySelector('.stat-number.text-warning').textContent = result.data.need_attention;
                    document.querySelector('.notification-badge').textContent = result.data.notifications;
                }
            } catch (error) {
                console.error('Failed to update supervisor stats:', error);
            }
        }
        
        updateSupervisorStats();
        setInterval(updateSupervisorStats, 3000);
    </script>
</body>

</html>