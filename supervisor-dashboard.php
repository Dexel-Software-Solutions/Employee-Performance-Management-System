<?php
require_once 'session_check.php';
require_once 'connection.php';
require_once 'calendar_helper.php';
$user = checkUserSession(2); // Supervisor role only

// Fetch real dashboard data
Database::setupConnection();
$mysqli = Database::$connection;

// Total Employees (active employees only)
$employeeStmt = $mysqli->prepare("SELECT COUNT(*) as count FROM users WHERE role_id = 3 AND status_id = 1");
$employeeStmt->execute();
$employeeResult = $employeeStmt->get_result();
$employeeRow = $employeeResult ? $employeeResult->fetch_assoc() : null;
$employeeCount = ($employeeRow && isset($employeeRow['count'])) ? $employeeRow['count'] : 0;
if ($employeeStmt) $employeeStmt->close();

// Total Tasks
$totalTasksStmt = $mysqli->prepare("SELECT COUNT(*) as count FROM tasks");
$totalTasksStmt->execute();
$totalTasksResult = $totalTasksStmt->get_result();
$totalTasksRow = $totalTasksResult ? $totalTasksResult->fetch_assoc() : null;
$totalTasks = ($totalTasksRow && isset($totalTasksRow['count'])) ? $totalTasksRow['count'] : 0;
if ($totalTasksStmt) $totalTasksStmt->close();

// Average Progress for all employees for current month
$currentMonth = date('Y-m');

// Check if overall_monthly_progress table exists and use it for average progress
$tableCheck = $mysqli->query("SHOW TABLES LIKE 'overall_monthly_progress'");
if ($tableCheck && $tableCheck->num_rows > 0) {
    $avgProgressStmt = $mysqli->prepare("SELECT average_percentage FROM overall_monthly_progress WHERE month_year = ?");
    $avgProgressStmt->bind_param('s', $currentMonth);
    $avgProgressStmt->execute();
    $avgProgressResult = $avgProgressStmt->get_result();
    $avgProgressRow = $avgProgressResult ? $avgProgressResult->fetch_assoc() : null;
    $avgProgress = ($avgProgressRow && isset($avgProgressRow['average_percentage'])) ? round($avgProgressRow['average_percentage'], 1) : 0;
    if ($avgProgressStmt) $avgProgressStmt->close();
    
    // Need Attention (Employees with "Poor" monthly progress for current month)
    $needAttentionStmt = $mysqli->prepare("SELECT COUNT(DISTINCT user_id) as count FROM monthly_progress_percentage WHERE month_year = ? AND percentage < 50");
    $needAttentionStmt->bind_param('s', $currentMonth);
    $needAttentionStmt->execute();
    $needAttentionResult = $needAttentionStmt->get_result();
    $needAttentionRow = $needAttentionResult ? $needAttentionResult->fetch_assoc() : null;
    $needAttention = ($needAttentionRow && isset($needAttentionRow['count'])) ? $needAttentionRow['count'] : 0;
    if ($needAttentionStmt) $needAttentionStmt->close();
} else {
    // Fallback calculation using monthly_progress_percentage table
    $tableCheck2 = $mysqli->query("SHOW TABLES LIKE 'monthly_progress_percentage'");
    if ($tableCheck2 && $tableCheck2->num_rows > 0) {
        $avgProgressStmt = $mysqli->prepare("SELECT AVG(percentage) as avg_progress FROM monthly_progress_percentage WHERE month_year = ?");
        $avgProgressStmt->bind_param('s', $currentMonth);
        $avgProgressStmt->execute();
        $avgProgressResult = $avgProgressStmt->get_result();
        $avgProgressRow = $avgProgressResult ? $avgProgressResult->fetch_assoc() : null;
        $avgProgress = ($avgProgressRow && isset($avgProgressRow['avg_progress'])) ? round($avgProgressRow['avg_progress'], 1) : 0;
        if ($avgProgressStmt) $avgProgressStmt->close();
        
        // Need Attention (Employees with "Poor" monthly progress for current month)
        $needAttentionStmt = $mysqli->prepare("SELECT COUNT(DISTINCT user_id) as count FROM monthly_progress_percentage WHERE month_year = ? AND percentage < 50");
        $needAttentionStmt->bind_param('s', $currentMonth);
        $needAttentionStmt->execute();
        $needAttentionResult = $needAttentionStmt->get_result();
        $needAttentionRow = $needAttentionResult ? $needAttentionResult->fetch_assoc() : null;
        $needAttention = ($needAttentionRow && isset($needAttentionRow['count'])) ? $needAttentionRow['count'] : 0;
        if ($needAttentionStmt) $needAttentionStmt->close();
    } else {
        // Fallback calculation using task completion rates
        $avgProgress = 0;
        $needAttention = 0;
        
        // Calculate average progress based on task completion
        $progressQuery = "SELECT assigned_by_user_id, 
                               COUNT(*) as total_tasks,
                               SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_tasks
                        FROM tasks 
                        WHERE assigned_by_user_id IN (SELECT id FROM users WHERE role_id = 3)
                        AND DATE_FORMAT(created_at, '%Y-%m') = ?
                        GROUP BY assigned_by_user_id";
        
        $progressStmt = $mysqli->prepare($progressQuery);
        $progressStmt->bind_param('s', $currentMonth);
        $progressStmt->execute();
        $progressResult = $progressStmt->get_result();
        
        $totalProgress = 0;
        $userCount = 0;
        $poorPerformers = 0;
        
        while ($row = $progressResult->fetch_assoc()) {
            $progress = $row['total_tasks'] > 0 ? ($row['completed_tasks'] / $row['total_tasks']) * 100 : 0;
            $totalProgress += $progress;
            $userCount++;
            if ($progress < 50) {
                $poorPerformers++;
            }
        }
        
        if ($userCount > 0) {
            $avgProgress = round($totalProgress / $userCount, 1);
        }
        $needAttention = $poorPerformers;
        
        $progressStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supervisor Dashboard</title>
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
                    <button class="support-btn btn btn-outline-primary ms-2">
                        <i class="fas fa-headset"></i>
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
                            <div class="stat-number text-primary" id="employeeCount"><?php echo $employeeCount; ?></div>
                            <div class="stat-label">Total Employees</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.2s;">
                            <div class="stat-icon text-success">
                                <i class="fas fa-tasks"></i>
                            </div>
                            <div class="stat-number text-success" id="totalTasks"><?php echo $totalTasks; ?></div>
                            <div class="stat-label">Total Tasks</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.3s;">
                            <div class="stat-icon text-info">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="stat-number text-info"><?php echo $avgProgress; ?>%</div>
                            <div class="stat-label">Average Progress</div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="dashboard-card stat-card hover-effect slide-in-left" style="animation-delay: 0.4s;">
                            <div class="stat-icon text-warning">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="stat-number text-warning"><?php echo $needAttention; ?></div>
                            <div class="stat-label">Need Attention</div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    

                    <!-- Calendar -->
                    <div class="col-lg-8 mb-4">
                        <div class="dashboard-card slide-in-right" style="animation-delay: 0.6s;">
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

                <!-- Recent Activity & Quick Actions -->
                <div class="row">
                    <div class="col-lg-4 mb-4 offset-lg-4">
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
                                <button class="btn btn-outline-warning" id="notificationsBtn">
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
            role: 'supervisor',
            loginAt: Date.now()
        };
    </script>
    <script src="reso/js/bootstrap/js/bootstrap.min.js"></script>
    <script src="script.js"></script>
    <script src="best_employee_popup.js"></script>
    
    <script>
        // Function to change calendar month
        function changeCalendarMonth(month, year) {
            // In a full implementation, this would make an AJAX call to update the calendar
            // For now, we'll just show an alert
            alert('Calendar would update to ' + month + '/' + year + ' in a full implementation');
        }
        
        // Load recent activity
        async function loadRecentActivity() {
            const loader = document.getElementById('activityLoader');
            if (loader) loader.style.display = 'block';
            
            try {
                const response = await fetch('api_system_activity.php');
                const data = await response.json();
                
                const activityList = document.getElementById('recentActivityList');
                if (activityList) {
                    activityList.innerHTML = '';
                    
                    if (data.success && data.activities) {
                        data.activities.forEach(activity => {
                            const activityItem = document.createElement('div');
                            activityItem.className = 'list-group-item d-flex justify-content-between align-items-center border-0 px-0';
                            activityItem.innerHTML = `
                                <div>
                                    <i class="\${activity.icon} \${activity.color} me-2"></i>
                                    \${activity.message}
                                </div>
                                <small class="text-muted">\${activity.time}</small>
                            `;
                            activityList.appendChild(activityItem);
                        });
                        
                        if (data.activities.length === 0) {
                            activityList.innerHTML = '<div class="list-group-item border-0 px-0 text-center text-muted">No recent activity</div>';
                        }
                    } else {
                        activityList.innerHTML = '<div class="list-group-item border-0 px-0 text-center text-danger">Failed to load activity</div>';
                    }
                }
            } catch (error) {
                console.error('Error loading recent activity:', error);
                const activityList = document.getElementById('recentActivityList');
                if (activityList) {
                    activityList.innerHTML = '<div class="list-group-item border-0 px-0 text-center text-danger">Error loading activity</div>';
                }
            } finally {
                if (loader) loader.style.display = 'none';
            }
        }
        
        // Auto-refresh recent activity every 30 seconds
        setInterval(loadRecentActivity, 30000);
        
        // Initial load
        document.addEventListener('DOMContentLoaded', function() {
            loadRecentActivity();
            
            // Add click event to refresh button
            const refreshBtn = document.getElementById('refreshActivityBtn');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function() {
                    loadRecentActivity();
                });
            }
            
            // Add click event to notifications button
            document.getElementById('notificationsBtn').addEventListener('click', function() {
                // Redirect to notifications page
                window.location.href = 'admin_manage_notifications.php';
            });
        });
    </script>
    
    <?php include 'footer.php'; ?>
</body>
</html>