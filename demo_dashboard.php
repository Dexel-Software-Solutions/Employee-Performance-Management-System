<?php
session_start();

// Check if user is logged in (simulated)
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if not logged in
    header('Location: direct_login_test.php');
    exit;
}

$role_id = $_SESSION['role_id'] ?? 1;
$username = $_SESSION['username'] ?? 'User';
$first_name = $_SESSION['first_name'] ?? $username;

$dashboard_title = '';
$dashboard_type = '';

switch($role_id) {
    case 1:
        $dashboard_title = 'Admin Dashboard';
        $dashboard_type = 'admin';
        break;
    case 2:
        $dashboard_title = 'Supervisor Dashboard';
        $dashboard_type = 'supervisor';
        break;
    case 3:
        $dashboard_title = 'Employee Dashboard';
        $dashboard_type = 'employee';
        break;
    default:
        $dashboard_title = 'Dashboard';
        $dashboard_type = 'admin';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $dashboard_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-5px); }
        .navbar-brand { font-weight: bold; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-chart-line me-2"></i>Employee Progress System</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">Hello, <?php echo htmlspecialchars($first_name); ?>!</span>
                <a class="btn btn-outline-light" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col">
                <h1><?php echo $dashboard_title; ?></h1>
                <p class="text-muted">Real-time dashboard with simulated data</p>
            </div>
        </div>

        <div class="row" id="stats-container">
            <!-- Stats will be loaded here by JavaScript -->
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Function to update dashboard stats
        async function updateDashboardStats() {
            try {
                const response = await fetch('demo_realtime_data.php?type=<?php echo $dashboard_type; ?>');
                const result = await response.json();
                
                if (result.success) {
                    const data = result.data;
                    let html = '';
                    
                    <?php if ($role_id == 1): ?>
                    // Admin dashboard
                    html = `
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-shield fa-2x text-primary mb-2"></i>
                                    <h5>Administrators</h5>
                                    <h3>${data.admin_count}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-tie fa-2x text-success mb-2"></i>
                                    <h5>Supervisors</h5>
                                    <h3>${data.supervisor_count}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-2x text-info mb-2"></i>
                                    <h5>Employees</h5>
                                    <h3>${data.employee_count}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-slash fa-2x text-danger mb-2"></i>
                                    <h5>Inactive Users</h5>
                                    <h3>${data.inactive_count}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-microchip fa-2x text-warning mb-2"></i>
                                    <h5>CPU Usage</h5>
                                    <h3>${data.cpu_usage}%</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-memory fa-2x text-secondary mb-2"></i>
                                    <h5>Memory</h5>
                                    <h3>${data.memory_usage}%</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-hdd fa-2x text-primary mb-2"></i>
                                    <h5>Disk Usage</h5>
                                    <h3>${data.disk_usage}%</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-network-wired fa-2x text-info mb-2"></i>
                                    <h5>Network</h5>
                                    <h3>${data.network_load}%</h3>
                                </div>
                            </div>
                        </div>
                    `;
                    <?php elseif ($role_id == 2): ?>
                    // Supervisor dashboard
                    html = `
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                    <h5>Total Employees</h5>
                                    <h3>${data.total_employees}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-tasks fa-2x text-success mb-2"></i>
                                    <h5>Total Tasks</h5>
                                    <h3>${data.total_tasks}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-line fa-2x text-info mb-2"></i>
                                    <h5>Avg Progress</h5>
                                    <h3>${data.avg_progress}%</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                                    <h5>Need Attention</h5>
                                    <h3>${data.need_attention}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-bell fa-2x text-danger mb-2"></i>
                                    <h5>Notifications</h5>
                                    <h3>${data.notifications}</h3>
                                </div>
                            </div>
                        </div>
                    `;
                    <?php else: ?>
                    // Employee dashboard
                    html = `
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <h5>Completed Tasks</h5>
                                    <h3>${data.completed_tasks}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x text-warning mb-2"></i>
                                    <h5>Incomplete Tasks</h5>
                                    <h3>${data.incomplete_tasks}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-tasks fa-2x text-primary mb-2"></i>
                                    <h5>Total Tasks</h5>
                                    <h3>${data.total_tasks}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-bar fa-2x text-info mb-2"></i>
                                    <h5>Progress</h5>
                                    <h3>${data.progress_percent}%</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-4">
                            <div class="card stat-card">
                                <div class="card-body text-center">
                                    <i class="fas fa-bell fa-2x text-danger mb-2"></i>
                                    <h5>Notifications</h5>
                                    <h3>${data.notifications}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Progress Overview</h5>
                                    <div class="progress">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: ${data.progress_percent}%" aria-valuenow="${data.progress_percent}" aria-valuemin="0" aria-valuemax="100">${data.progress_percent}% Complete</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    <?php endif; ?>
                    
                    document.getElementById('stats-container').innerHTML = html;
                }
            } catch (error) {
                console.error('Failed to update dashboard stats:', error);
            }
        }
        
        // Initial load
        updateDashboardStats();
        
        // Update every 3 seconds
        setInterval(updateDashboardStats, 3000);
    </script>
</body>
</html>
