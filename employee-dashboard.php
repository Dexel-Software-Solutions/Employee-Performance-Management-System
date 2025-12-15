<?php
// require_once __DIR__ . '/maintenance_block.php';
// checkMaintenanceForUsers();

// require_once 'session_check.php';
// $user = checkUserSession(3); // Employee role only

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
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                            <p class="user-role">Employee</p>
                        </div>
                        <img src="https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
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
                                        <div class="progress-bar bg-success" style="width: 75%">75% Complete</div>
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

                <!-- Task Statistics -->
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.3s;">
                            <div class="stat-icon text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-number text-success">30</div>
                            <div class="stat-label">Completed Tasks</div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.4s;">
                            <div class="stat-icon text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-number text-warning">10</div>
                            <div class="stat-label">Incomplete Tasks</div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.5s;">
                            <div class="stat-icon text-primary">
                                <i class="fas fa-list-ul"></i>
                            </div>
                            <div class="stat-number text-primary">40</div>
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

    <!-- Support Button -->
    <button class="support-btn" title="Contact Support">
        <i class="fas fa-headset"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        // // Real-time data updates for employee dashboard
        // function updateEmployeeStats() {
        //     // Update task statistics with random variations
        //     const completed = Math.floor(Math.random() * 5) + 28;
        //     const incomplete = Math.floor(Math.random() * 3) + 8;
        //     const total = completed + incomplete;
            
        //     document.querySelector('.stat-number.text-success').textContent = completed;
        //     document.querySelector('.stat-number.text-warning').textContent = incomplete;
        //     document.querySelector('.stat-number.text-primary').textContent = total;
            
        //     // Update progress bar
        //     const progress = Math.round((completed / total) * 100);
        //     const progressBar = document.querySelector('.progress-bar.bg-success');
        //     if (progressBar) {
        //         progressBar.style.width = progress + '%';
        //         progressBar.textContent = progress + '% Complete';
        //     }
        // }
        
        // // Update notification badge
        // function updateNotifications() {
        //     const count = Math.floor(Math.random() * 3) + 2;
        //     document.querySelector('.notification-badge').textContent = count;
        // }
        
        // // Initial update and set intervals
        // updateEmployeeStats();
        // updateNotifications();
        
        // setInterval(updateEmployeeStats, 4000); // Update every 4 seconds
        // setInterval(updateNotifications, 8000); // Update every 8 seconds
        
        // // Enhanced real-time updates with API
        // async function updateAllEmployeeStats() {
        //     try {
        //         const response = await fetch('realtime_data.php?type=employee');
        //         const result = await response.json();
                
        //         if (result.success) {
        //             const data = result.data;
        //             document.querySelector('.stat-number.text-success').textContent = data.completed_tasks;
        //             document.querySelector('.stat-number.text-warning').textContent = data.incomplete_tasks;
        //             document.querySelector('.stat-number.text-primary').textContent = data.total_tasks;
        //             document.querySelector('.notification-badge').textContent = data.notifications;
                    
        //             // Update progress bar
        //             const progressBar = document.querySelector('.progress-bar.bg-success');
        //             if (progressBar) {
        //                 progressBar.style.width = data.progress_percent + '%';
        //                 progressBar.textContent = data.progress_percent + '% Complete';
        //             }
        //         }
        //     } catch (error) {
        //         console.error('Failed to update employee stats:', error);
        //     }
        // }
        
        async function updateEmployeeStats() {
            try {
                const response = await fetch('api_dashboard_data.php');
                const result = await response.json();
                
                if (result.success) {
                    document.querySelector('.stat-number.text-success').textContent = result.data.completed_tasks;
                    document.querySelector('.stat-number.text-warning').textContent = result.data.incomplete_tasks;
                    document.querySelector('.stat-number.text-primary').textContent = result.data.total_tasks;
                    document.querySelector('.notification-badge').textContent = result.data.notifications;
                    
                    const progressBar = document.querySelector('.progress-bar.bg-success');
                    if (progressBar) {
                        progressBar.style.width = result.data.progress_percent + '%';
                        progressBar.textContent = result.data.progress_percent + '% Complete';
                    }
                }
            } catch (error) {
                console.error('Failed to update employee stats:', error);
            }
        }
        
        updateEmployeeStats();
        setInterval(updateEmployeeStats, 3000);
    </script>
</body>

</html>