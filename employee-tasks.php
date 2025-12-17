<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - Employee</title>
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
                            <p class="user-name">Sarah</p>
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

                <div class="btn-group me-3 row mb-4" style="margin-left: 17px;">

                    <a href="employee-reviewed-tasks.php" class="btn btn-outline-info col-auto">
                        <i class="fas fa-star me-1"></i> Reviewed Tasks
                    </a>

                    <a href="employee-create-task.php" class="btn btn-success col-auto">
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
                            
                            <!-- Need Changes Alert -->
                            <?php
                            require "connection.php";
                            require "session_check.php";

                            // Check if user is logged in and get user data
                            $user = checkUserSession(3); // Employee role required
                            $user_id = $user['id'];

                            Database::setupConnection();
                            $conn = Database::$connection;
                            
                            // Check if there are any tasks with change requests
                            $stmt = $conn->prepare("SELECT tr.comments, t.title FROM task_reviews tr JOIN tasks t ON tr.task_id = t.id WHERE t.created_by_user_id = ? AND tr.comments IS NOT NULL AND t.status = 'pending_approval' ORDER BY tr.created_at DESC LIMIT 1");
                            $stmt->bind_param("i", $user_id);
                            $stmt->execute();
                            $changesResult = $stmt->get_result();
                            
                            if ($changesResult && $changesResult->num_rows > 0) {
                                $changesRow = $changesResult->fetch_assoc();
                            ?>
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-exclamation-circle me-2"></i>Need Changes</h6>
                                <p><strong>Task:</strong> <?= htmlspecialchars($changesRow['title']) ?></p>
                                <p><strong>Message:</strong> <?= htmlspecialchars($changesRow['comments']) ?></p>
                            </div>
                            <?php
                            }
                            ?>
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr style="text-align: center;">
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>KPI Category</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>


                                    <tbody>

                                         <?php
                                        // Fetch only pending approval tasks for current user
                                        $stmt = $conn->prepare("SELECT t.id, t.title, k.category_key FROM tasks t JOIN kpi_categories k ON t.kpi_category_id = k.id WHERE t.status='pending_approval' AND t.created_by_user_id = ? ORDER BY t.id ASC");
                                        $stmt->bind_param("i", $user_id);
                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $taskId = $row['id'];
                                                $taskTitle = htmlspecialchars($row['title']);
                                                $taskKpi = $row['category_key'];
                                        ?>
                                                <tr style="text-align: center;">
                                                    <td><?= $taskId ?></td>
                                                    <td><?= $taskTitle ?></td>
                                                    <td><?= $taskKpi ?></td>
                                                    <td>
                                                        <a href="employee-edit-task.php?task_id=<?= $taskId ?>" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="4" class="text-center">No tasks pending for approval found.</td>
                                            </tr>
                                        <?php
                                        }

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
                                            <th>Messages</th>
                                            <th>Evidence</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        
                                        // Fetch only approved tasks for current user
                                        $stmt = $conn->prepare("SELECT t.id, t.title, (SELECT COUNT(*) FROM task_evidence te WHERE te.task_id = t.id) as evidence_count FROM tasks t WHERE t.status='approved' AND t.created_by_user_id = ? ORDER BY t.id ASC");
                                        $stmt->bind_param("i", $user_id);
                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $taskId = $row['id'];
                                                $taskTitle = htmlspecialchars($row['title']);
                                                $hasEvidence = $row['evidence_count'] > 0;
                                        ?>
                                                <tr>
                                                    <td><?= $taskId ?></td>
                                                    <td><?= $taskTitle ?></td>

                                                    <td>
                                                        <button class="btn btn-sm btn-outline-info">
                                                            <i class="fas fa-envelope"></i>
                                                        </button>
                                                    </td>


                                                    <td>
                                                        <?php if ($hasEvidence): ?>
                                                            <i class="fas fa-check-circle text-success"></i>
                                                        <?php else: ?>
                                                            <a href="employee-submit-evidence.php?task_id=<?= $taskId ?>" class="btn btn-sm btn-primary">
                                                                <i class="fas fa-upload"></i>
                                                            </a>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="4" class="text-center">No approved tasks found.</td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reviewed Tasks Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-star text-warning me-2"></i>
                                Reviewed Tasks
                            </h5>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Task Name</th>
                                            <th>KPI Category</th>
                                            <th>Rating</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Fetch reviewed tasks for current user
                                        $stmt = $conn->prepare("SELECT t.id, t.title, k.category_key, tr.rating_out_of_10 FROM tasks t JOIN kpi_categories k ON t.kpi_category_id = k.id LEFT JOIN task_reviews tr ON t.id = tr.task_id WHERE t.status='reviewed' AND t.created_by_user_id = ? ORDER BY t.id ASC");
                                        $stmt->bind_param("i", $user_id);
                                        $stmt->execute();
                                        $result = $stmt->get_result();

                                        if ($result && $result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $taskId = $row['id'];
                                                $taskTitle = htmlspecialchars($row['title']);
                                                $taskKpi = $row['category_key'];
                                                $rating = $row['rating_out_of_10'];
                                        ?>
                                                <tr>
                                                    <td><?= $taskId ?></td>
                                                    <td><?= $taskTitle ?></td>
                                                    <td><?= $taskKpi ?></td>
                                                    <td>
                                                        <?php if ($rating): ?>
                                                            <span class="badge bg-primary"><?= $rating ?>/10</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-secondary">Not rated</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td><span class="badge bg-success">Reviewed</span></td>
                                                </tr>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center">No reviewed tasks found.</td>
                                            </tr>
                                        <?php
                                        }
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
</body>

</html>