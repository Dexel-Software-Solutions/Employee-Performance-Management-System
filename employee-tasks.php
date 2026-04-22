<?php
session_start();
require_once 'session_check.php';
require_once 'connection.php';

// Check if user is logged in and get user data
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];
$user_full_name = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);

// Database connection
Database::setupConnection();
$conn = Database::$connection;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - Employee</title>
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
                <li><a href="employee-tasks.php" class="active">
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
            <nav class="top-nav fixed-top w-100 justify-content-between">

                <div class="nav-left container-fluid" style=" display:flex; align-items: center;">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>My Tasks</h4>
                </div>


                <div class="nav-right">


                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>

                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo $user_full_name; ?></p>
                            <p class="user-role">Employee</p>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($user['first_name'] . '+' . $user['last_name']); ?>&size=100&background=random"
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
            <!--  -->


            <!-- Display error/success messages -->
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
                    <?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <!-- Content -->
            <div class="content">

                <div class="btn-group me-3 row mb-4" style="margin-left: 17px;">

                    <a href="employee-reviewed-tasks.php" class="btn btn-outline-info col-auto">
                        <i class="fas fa-star me-1"></i> Reviewed Tasks
                    </a>

                    <?php 
                    // Check if today is the 25th or later in the month
                    $today = date('j'); // Day of the month
                    $currentMonth = date('Y-m'); // Current year-month
                    
                    // Check if a pre-plan already exists for this month
                    require_once 'connection.php';
                    Database::setupConnection();
                    $stmt = Database::$connection->prepare("SELECT COUNT(*) as count FROM tasks WHERE assigned_by_user_id = ? AND status = 'pending_approval' AND DATE_FORMAT(created_at, '%Y-%m') = ?");
                    $stmt->bind_param("is", $user_id, $currentMonth);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();
                    $prePlanExists = $row['count'] > 0;
                    $stmt->close();
                    
                    // Button is active only on 25th or later AND if no pre-plan exists for current month
                    $isPrePlanActive = ($today >= 25 && !$prePlanExists);
                    ?>
                    <a href="employee-create-task.php" class="btn <?php echo $isPrePlanActive ? 'btn-success' : 'btn-secondary disabled'; ?> col-auto" <?php echo !$isPrePlanActive ? 'title="' . ($prePlanExists ? 'Pre-plan already created for this month' : 'Available from the 25th of each month') . '" data-bs-toggle="tooltip"' : ''; ?>>
                        <i class="fas fa-plus me-1"></i>Create Pre Plan
                    </a>

                </div>


                <div class="row">

                    <!-- Pending For Approval with Pre Plan -->
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-clock text-warning me-2"></i>
                                Pending For Approval
                            </h5>
                            
                            <!-- Pre Plan Heading -->
                            <h6 class="mb-3" style="font-size: 1rem; font-weight: bold;">
                                Pre Plan
                            </h6>
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr style="text-align: center;">
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>KPI Category</th>
                                            <th>Task Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        // Fetch only pending approval tasks for current user
                                        $pendingStmt = $conn->prepare("SELECT t.id, t.title, k.category_key, t.task_date FROM tasks t JOIN kpi_categories k ON t.kpi_category_id = k.id WHERE t.status='pending_approval' AND t.assigned_by_user_id = ? ORDER BY t.id ASC");
                                        $pendingStmt->bind_param("i", $user_id);
                                        $pendingStmt->execute();
                                        $pendingResult = $pendingStmt->get_result();

                                        if ($pendingResult && $pendingResult->num_rows > 0) {
                                            while ($row = $pendingResult->fetch_assoc()) {
                                                $taskId = $row['id'];
                                                $taskTitle = htmlspecialchars($row['title']);
                                                $taskKpi = htmlspecialchars($row['category_key']);
                                                $taskDate = $row['task_date'] ? '<strong>' . htmlspecialchars(date('Y-m-d', strtotime($row['task_date']))) . '</strong>' : 'N/A';
                                                ?>
                                                <tr style="text-align: center;">
                                                    <td><?php echo $taskId; ?></td>
                                                    <td><?php echo $taskTitle; ?></td>
                                                    <td><?php echo $taskKpi; ?></td>
                                                    <td><?php echo $taskDate; ?></td>
                                                    <td>
                                                        <?php
                                                        // Check if there are any changes requested for this task from the need_changes table
                                                        $changesStmt = $conn->prepare("SELECT message FROM need_changes WHERE task_id = ? AND is_resolved = 0 ORDER BY created_at DESC LIMIT 1");
                                                        $changesStmt->bind_param("i", $taskId);
                                                        $changesStmt->execute();
                                                        $changesResult = $changesStmt->get_result();
                                                        $changes = $changesResult->fetch_assoc();
                                                        $changesStmt->close();
                                                        
                                                        // Check if task has been marked as needing changes
                                                        $changesRequested = ($changes && !empty($changes['message']));
                                                        
                                                        if ($changesRequested): ?>
                                                            <button class="btn btn-sm btn-danger need-changes-btn me-1" data-task-id="<?php echo $taskId; ?>" data-message="<?php echo htmlspecialchars($changes['message']); ?>">
                                                                <i class="fas fa-exclamation-circle"></i> Need Changes
                                                            </button>
                                                        <?php endif; ?>
                                                            <a href="employee-edit-task.php?task_id=<?php echo $taskId; ?>" class="btn btn-sm btn-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No tasks pending for approval found.</td>
                                            </tr>
                                            <?php
                                        }
                                        $pendingStmt->close();
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!-- Approved Tasks -->
                    <div class="col-lg-6 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-check-circle text-success me-2"></i>
                                Approved Tasks
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Task Name</th>
                                            <th>Task Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        // Fetch only approved tasks for current user with evidence status
                                        $approvedStmt = $conn->prepare("SELECT t.id, t.title, t.status, t.task_date, (SELECT COUNT(*) FROM task_evidence te WHERE te.task_id = t.id) as evidence_count FROM tasks t WHERE t.status='approved' AND t.assigned_by_user_id = ? ORDER BY t.id ASC");
                                        $approvedStmt->bind_param("i", $user_id);
                                        $approvedStmt->execute();
                                        $approvedResult = $approvedStmt->get_result();

                                        if ($approvedResult && $approvedResult->num_rows > 0) {
                                            while ($row = $approvedResult->fetch_assoc()) {
                                                $taskId = $row['id'];
                                                $taskTitle = htmlspecialchars($row['title']);
                                                $taskStatus = htmlspecialchars($row['status']);
                                                $taskDate = $row['task_date'] ? '<strong>' . htmlspecialchars(date('Y-m-d', strtotime($row['task_date']))) . '</strong>' : 'N/A';
                                                $evidenceCount = $row['evidence_count'];
                                                $hasEvidence = $evidenceCount > 0;
                                                ?>
                                                <tr>
                                                    <td><?php echo $taskId; ?></td>
                                                    <td><?php echo $taskTitle; ?></td>
                                                    <td><?php echo $taskDate; ?></td>
                                                    <td>
                                                        <span class="badge bg-success"><?php echo ucfirst($taskStatus); ?></span>
                                                    </td>
                                                    <td>
                                                        <?php if ($hasEvidence): ?>
                                                            <span class="badge bg-success">Evidence Submitted</span>
                                                            <a href="employee-submit-evidence.php?task_id=<?php echo $taskId; ?>" class="btn btn-sm btn-outline-primary ms-2">
                                                                <i class="fas fa-eye"></i> View/Replace
                                                            </a>
                                                        <?php else: ?>
                                                            <a href="employee-submit-evidence.php?task_id=<?php echo $taskId; ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-upload"></i> Add Evidence
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No approved tasks found.</td>
                                            </tr>
                                            <?php
                                        }
                                        $approvedStmt->close();
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- All Tasks Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-tasks text-info me-2"></i>
                                All My Tasks
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Task Name</th>
                                            <th>KPI Category</th>
                                            <th>Status</th>
                                            <th>Priority</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Fetch all tasks for current user
                                        $allStmt = $conn->prepare("SELECT t.id, t.title, k.category_key, t.status, t.priority FROM tasks t JOIN kpi_categories k ON t.kpi_category_id = k.id WHERE t.assigned_by_user_id = ? ORDER BY t.id ASC");
                                        $allStmt->bind_param("i", $user_id);
                                        $allStmt->execute();
                                        $allResult = $allStmt->get_result();

                                        if ($allResult && $allResult->num_rows > 0) {
                                            while ($row = $allResult->fetch_assoc()) {
                                                $taskId = $row['id'];
                                                $taskTitle = htmlspecialchars($row['title']);
                                                $taskKpi = htmlspecialchars($row['category_key']);
                                                $taskStatus = htmlspecialchars($row['status']);
                                                $taskPriority = htmlspecialchars($row['priority']);
                                                ?>
                                                <tr>
                                                    <td><?php echo $taskId; ?></td>
                                                    <td><?php echo $taskTitle; ?></td>
                                                    <td><?php echo $taskKpi; ?></td>
                                                    <td>
                                                        <?php
                                                        $statusClass = '';
                                                        switch ($taskStatus) {
                                                            case 'pending':
                                                                $statusClass = 'bg-warning';
                                                                break;
                                                            case 'in_progress':
                                                                $statusClass = 'bg-primary';
                                                                break;
                                                            case 'completed':
                                                                $statusClass = 'bg-success';
                                                                break;
                                                            case 'pending_approval':
                                                                $statusClass = 'bg-info';
                                                                break;
                                                            case 'approved':
                                                                $statusClass = 'bg-success';
                                                                break;
                                                            default:
                                                                $statusClass = 'bg-secondary';
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $statusClass; ?>"><?php echo ucfirst(str_replace('_', ' ', $taskStatus)); ?></span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $priorityClass = '';
                                                        switch ($taskPriority) {
                                                            case 'high':
                                                                $priorityClass = 'bg-danger';
                                                                break;
                                                            case 'medium':
                                                                $priorityClass = 'bg-warning';
                                                                break;
                                                            case 'low':
                                                                $priorityClass = 'bg-success';
                                                                break;
                                                            default:
                                                                $priorityClass = 'bg-secondary';
                                                        }
                                                        ?>
                                                        <span class="badge <?php echo $priorityClass; ?>"><?php echo ucfirst($taskPriority); ?></span>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No tasks found.</td>
                                            </tr>
                                            <?php
                                        }
                                        $allStmt->close();
                                        ?>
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

    <script src="reso/js/bootstrap/js/bootstrap.min.js"></script>
    <script src="script.js"></script>
    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
            
            // Initialize need changes buttons
            window.EmployeeSystem.initializeNeedChangesButtons();
        });
    </script>
    
    <!-- Need Changes Message Modal -->
    <div class="modal fade" id="needChangesModal" tabindex="-1" aria-labelledby="needChangesModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="needChangesModalLabel">Supervisor Feedback</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="changesMessage"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Enhanced need changes functionality
        document.querySelectorAll('.need-changes-btn').forEach(button => {
            button.addEventListener('click', function() {
                const message = this.getAttribute('data-message');
                document.getElementById('changesMessage').textContent = message;
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('needChangesModal'));
                modal.show();
            });
        });
    </script>
    
    <?php include 'footer.php'; ?>
</body>

</html>