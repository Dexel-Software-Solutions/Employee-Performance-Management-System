<?php
// Connect to database to get real data
require "connection.php";
require "session_check.php";

// Check if user is logged in and get user data
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];

Database::setupConnection();
$conn = Database::$connection;

// Get KPI completion percentages
$kpiProgress = [];

// For each KPI category, calculate completion percentage
$kpiQuery = "SELECT id, category_key, category_name FROM kpi_categories ORDER BY id";
$kpiResult = $conn->query($kpiQuery);

while ($kpi = $kpiResult->fetch_assoc()) {
    $kpiId = $kpi['id'];
    
    // Count total approved tasks for this KPI
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tasks WHERE created_by_user_id = ? AND kpi_category_id = ? AND status = 'approved'");
    $stmt->bind_param("ii", $user_id, $kpiId);
    $stmt->execute();
    $totalResult = $stmt->get_result();
    $totalTasks = $totalResult->fetch_assoc()['total'];
    
    // Count tasks with evidence submitted
    $stmt = $conn->prepare("SELECT COUNT(*) as completed FROM tasks t LEFT JOIN task_evidence te ON t.id = te.task_id WHERE t.created_by_user_id = ? AND t.kpi_category_id = ? AND t.status = 'approved' AND te.id IS NOT NULL");
    $stmt->bind_param("ii", $user_id, $kpiId);
    $stmt->execute();
    $completedResult = $stmt->get_result();
    $completedTasks = $completedResult->fetch_assoc()['completed'];
    
    // Calculate percentage
    $percentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
    
    // Get actual counts for display
    $kpiProgress[] = [
        'key' => $kpi['category_key'],
        'name' => $kpi['category_name'],
        'percentage' => $percentage,
        'completed' => $completedTasks,
        'total' => $totalTasks
    ];
}

// Calculate overall progress
$totalCompleted = array_sum(array_column($kpiProgress, 'completed'));
$totalTasks = array_sum(array_column($kpiProgress, 'total'));
$overallProgress = $totalTasks > 0 ? round(($totalCompleted / $totalTasks) * 100) : 0;

// Get current month for display
$currentMonth = date('F Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Progress - Employee</title>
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
                <li><a href="employee-dashboard.php">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a></li>
                <li><a href="employee-tasks.php">
                    <i class="fas fa-tasks"></i>
                    <span>My Tasks</span>
                </a></li>
                <li><a href="employee-progress.php" class="active">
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
                    <h4>My Progress</h4>
                </div>

                <div class="nav-right">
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
                            <a href="employee-profile.php">
                                <i class="fas fa-user"></i> My Profile
                            </a>
                            <a href="index.php">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Time Display -->
            <div class="row mb-5" style="border: none; box-shadow: none; background-color: rgba(0, 0, 0, 0); ">
                <div class="align-items-center justify-content-center d-flex" 
                    style="width: 250px; box-shadow:  0 4px 6px -2px rgba(0, 0, 0, 0.3); background-color: rgb(255, 255, 255);
                    border-bottom-left-radius: 10px; 
                    top: 85px; right: 0; position: absolute;">
                    <span class="nav-time" id="currentTime"></span>
                </div> 
            </div>

            <!-- Content -->
            <div class="content">
                <div class="row">
                    <!-- Month End Overall Progress -->
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card text-center">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-pie text-primary me-2"></i>
                                Month End Overall Progress
                            </h5>
                            <p class="mb-4"><strong>Month: <?php echo $currentMonth; ?></strong></p>
                            <div class="progress-circle-container mb-4">
                                <div class="progress-circle">
                                    <div class="progress-circle-inner">
                                        <i class="fas fa-flag text-success fa-2x mb-2"></i>
                                        <div class="progress-percentage">
                                            <?php echo $overallProgress; ?>%
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-success">
                                <i class="fas fa-thumbs-up me-2"></i>
                                <strong>
                                    <?php 
                                        if ($overallProgress >= 80) echo "Excellent! Keep it up!";
                                        elseif ($overallProgress >= 60) echo "Good Job!";
                                        else echo "Needs Improvement!";
                                    ?>
                                </strong>
                            </div>
                        </div>
                    </div>

                    <!-- KPI Progress -->
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-tasks text-info me-2"></i>
                                KPI Completion Progress
                            </h5>
                            
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>KPI</th>
                                            <th>Progress</th>
                                            <th>Percentage</th>
                                            <th>Comment</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($kpiProgress as $kpi): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo $kpi['key']; ?></strong><br>
                                                <small><?php echo $kpi['name']; ?></small>
                                            </td>
                                            <td><?php echo $kpi['completed']; ?>/<?php echo $kpi['total']; ?></td>
                                            <td>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar" 
                                                         role="progressbar" 
                                                         style="width: <?php echo $kpi['percentage']; ?>%" 
                                                         aria-valuenow="<?php echo $kpi['percentage']; ?>" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                        <?php echo $kpi['percentage']; ?>%
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php 
                                                    if ($kpi['percentage'] >= 80) {
                                                        echo '<span class="badge bg-success">Excellent</span>';
                                                    } elseif ($kpi['percentage'] >= 60) {
                                                        echo '<span class="badge bg-info">Good</span>';
                                                    } elseif ($kpi['percentage'] >= 40) {
                                                        echo '<span class="badge bg-warning">Fair</span>';
                                                    } else {
                                                        echo '<span class="badge bg-danger">Poor</span>';
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- PDF Download Button -->
                            <div class="text-center mt-4">
                                <a href="preplan_completion_export.php?format=pdf" class="btn btn-danger" target="_blank">
                                    <i class="fas fa-file-pdf me-2"></i>Download PDF of Pre Plan Completion Progress
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Progress Chart (Static Example) -->
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-chart-line text-info me-2"></i>
                                Progress Trend
                            </h5>

                            <div class="container">
                                <div class="row">
                                    <div class="col-6 col-sm-4 col-md-2 mt-4">
                                        <small>Jun</small>
                                        <div class="progress" style="height: 150px; width: 30px; writing-mode: vertical-rl; transform: rotate(180deg); margin: auto;">
                                            <div class="progress-bar bg-primary" style="height: 70%;"></div>
                                        </div>
                                        <small>70%</small>
                                    </div>
                                    <div class="col-6 col-sm-4 col-md-2 mt-4">
                                        <small>Jul</small>
                                        <div class="progress" style="height: 150px; width: 30px; writing-mode: vertical-rl; transform: rotate(180deg); margin: auto;">
                                            <div class="progress-bar bg-success" style="height: 50%;"></div>
                                        </div>
                                        <small>50%</small>
                                    </div>
                                    <div class="col-6 col-sm-4 col-md-2 mt-4">
                                        <small>Aug</small>
                                        <div class="progress" style="height: 150px; width: 30px; writing-mode: vertical-rl; transform: rotate(180deg); margin: auto;">
                                            <div class="progress-bar bg-warning" style="height: 90%;"></div>
                                        </div>
                                        <small>90%</small>
                                    </div>
                                    <div class="col-6 col-sm-4 col-md-2 mt-4">
                                        <small>Sep</small>
                                        <div class="progress" style="height: 150px; width: 30px; writing-mode: vertical-rl; transform: rotate(180deg); margin: auto;">
                                            <div class="progress-bar bg-danger" style="height: 40%;"></div>
                                        </div>
                                        <small>40%</small>
                                    </div>
                                    <div class="col-6 col-sm-4 col-md-2 mt-4">
                                        <small>Oct</small>
                                        <div class="progress" style="height: 150px; width: 30px; writing-mode: vertical-rl; transform: rotate(180deg); margin: auto;">
                                            <div class="progress-bar bg-info" style="height: 60%;"></div>
                                        </div>
                                        <small>60%</small>
                                    </div>
                                    <div class="col-6 col-sm-4 col-md-2 mt-4">
                                        <small>Nov</small>
                                        <div class="progress" style="height: 150px; width: 30px; writing-mode: vertical-rl; transform: rotate(180deg); margin: auto;">
                                            <div class="progress-bar bg-dark" style="height: 80%;"></div>
                                        </div>
                                        <small>80%</small>
                                    </div>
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
        function downloadReport() {
            const fromDate = document.getElementById('fromDate').value;
            const toDate = document.getElementById('toDate').value;
            const format = document.getElementById('fileFormat').value;
            
            if (!fromDate || !toDate) {
                alert('Please fill dates');
                return;
            }
            
            if (fromDate > toDate) {
                alert('From date cannot be later than To date');
                return;
            }
            
            let url = 'employee_progress_export.php?format=' + format;
            url += '&from_date=' + fromDate + '&to_date=' + toDate;
            
            window.open(url, '_blank');
        }
    </script>
</body>
</html>
</code_edit>