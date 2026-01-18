<?php
session_start();
require_once 'session_check.php';
require_once 'connection.php';

// Check if user is logged in and get user data
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];
$user_full_name = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);

// Check if current date is before 5th of the next month (deadline for evidence submission)
$currentDate = new DateTime();
$nextMonth = clone $currentDate;
$nextMonth->modify('first day of next month');
$deadline = clone $nextMonth;
$deadline->modify('+4 days'); // 5th day of next month

if ($currentDate > $deadline) {
    // Redirect with a message
    $_SESSION['error_message'] = 'Evidence submission deadline has passed. Deadline was on ' . $deadline->format('F j, Y') . '.';
    header("Location: employee-tasks.php");
    exit;
}

// Get task ID from URL parameter
$task_id = isset($_GET['task_id']) ? intval($_GET['task_id']) : 0;

if ($task_id <= 0) {
    header("Location: employee-tasks.php");
    exit;
}

// Database connection
Database::setupConnection();
$conn = Database::$connection;

// Fetch task details
$stmt = $conn->prepare("SELECT t.id, t.title, t.status, k.category_key FROM tasks t JOIN kpi_categories k ON t.kpi_category_id = k.id WHERE t.id = ? AND t.assigned_by_user_id = ? AND t.status = 'approved'");
$stmt->bind_param("ii", $task_id, $user_id);
$stmt->execute();
$taskResult = $stmt->get_result();
$task = $taskResult->fetch_assoc();
$stmt->close();

if (!$task) {
    header("Location: employee-tasks.php");
    exit;
}

// Check if evidence already exists for this task
$stmt = $conn->prepare("SELECT id, file_name, file_path, uploaded_at FROM task_evidence WHERE task_id = ? ORDER BY uploaded_at DESC");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$evidenceResult = $stmt->get_result();
$existingEvidences = $evidenceResult->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$existingEvidence = !empty($existingEvidences) ? $existingEvidences[0] : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Evidence - Employee</title>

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
                    <span>Field Officer Portal</span>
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
            <nav class="top-nav">
                <div class="nav-left container-fluid" style="display:flex; align-items: center;">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>Submit Evidence</h4>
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

            <!-- Date/Time -->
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
                    <div class="col-12">
                        <div class="dashboard-card">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="mb-0">
                                    <i class="fas fa-file-upload text-primary me-2"></i>
                                    Submit Evidence for Task #<?php echo $task['id']; ?>
                                </h5>
                                <a href="employee-tasks.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-1"></i>Back to Tasks
                                </a>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6>Task Details</h6>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>Task ID</th>
                                            <td><?php echo $task['id']; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Task Name</th>
                                            <td><?php echo htmlspecialchars($task['title']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>KPI Category</th>
                                            <td><?php echo htmlspecialchars($task['category_key']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td><span class="badge bg-success"><?php echo ucfirst($task['status']); ?></span></td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="col-md-6">
                                    <h6>Evidence Requirements</h6>
                                    <ul>
                                        <li>Maximum file size: 50MB</li>
                                        <li>Supported formats: PDF, DOC, DOCX, JPG, PNG</li>
                                        <li>Multiple files can be uploaded</li>
                                        <li>Each file will be reviewed by your supervisor</li>
                                    </ul>
                                </div>
                            </div>

                            <?php if ($existingEvidence): ?>
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Evidence Already Submitted</h6>
                                <p>You have already submitted evidence for this task:</p>
                                
                                <!-- Existing Evidence Files List -->
                                <div class="mb-3">
                                    <h6>Submitted Files:</h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>File Name</th>
                                                    <th>Uploaded Date</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($existingEvidences as $evidence): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($evidence['file_name']); ?></td>
                                                    <td><?php echo date('F j, Y g:i A', strtotime($evidence['uploaded_at'])); ?></td>
                                                    <td>
                                                        <a href="view_evidence_file.php?evidence_id=<?php echo $evidence['id']; ?>" 
                                                           class="btn btn-sm btn-outline-primary" 
                                                           target="_blank" 
                                                           title="View/Download File">
                                                            <i class="fas fa-eye me-1"></i>View
                                                        </a>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                
                                <?php 
                                $currentDate = new DateTime();
                                $nextMonth = clone $currentDate;
                                $nextMonth->modify('first day of next month');
                                $deadline = clone $nextMonth;
                                $deadline->modify('+4 days'); // 5th day of next month
                                $canReplace = $currentDate <= $deadline;
                                if ($canReplace): 
                                ?>
                                <p><strong>You can still replace your evidence until <?php echo $deadline->format('F j, Y'); ?>.</strong></p>
                                <?php else: ?>
                                <p><strong>Note: The deadline to replace evidence was on <?php echo $deadline->format('F j, Y'); ?>. Evidence can no longer be replaced.</strong></p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                            <?php 
                            // Check if evidence can be replaced based on date
                            $currentDate = new DateTime();
                            $nextMonth = clone $currentDate;
                            $nextMonth->modify('first day of next month');
                            $deadline = clone $nextMonth;
                            $deadline->modify('+4 days'); // 5th day of next month
                            $canReplace = $currentDate <= $deadline;
                            $showForm = (!$existingEvidence || ($existingEvidence && $canReplace));
                            ?>
                            
                            <form id="evidenceForm" enctype="multipart/form-data" <?php if (!$showForm): ?>style="pointer-events: none; opacity: 0.6;"<?php endif; ?>>
                                <input type="hidden" id="taskId" value="<?php echo $task['id']; ?>">
                                <input type="hidden" id="replaceMode" value="<?php echo $existingEvidence ? '1' : '0'; ?>">
                                
                                <div class="mb-3">
                                    <label class="form-label">Upload Evidence Files</label>
                                    <input type="file" class="form-control" id="evidenceFiles" name="evidence_files[]" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" <?php if (!$showForm): ?>disabled<?php endif; ?>>
                                    <div class="form-text">You can select multiple files. Supported formats: PDF, DOC, DOCX, JPG, PNG. Maximum total size: 50MB</div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Additional Notes (Optional)</label>
                                    <textarea class="form-control" id="notes" rows="3" placeholder="Add any notes about your evidence..." <?php if (!$showForm): ?>disabled<?php endif; ?>></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-primary" id="submitBtn" <?php if (!$showForm): ?>disabled<?php endif; ?>>
                                    <i class="fas fa-<?php echo $existingEvidence ? 'sync' : 'upload'; ?> me-1"></i><?php echo $existingEvidence ? 'Replace Evidence' : 'Submit Evidence'; ?>
                                </button>
                            </form>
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
    <script src="employee-submit-evidence.js"></script>
    <script src="script.js"></script>
    
    <?php include 'footer.php'; ?>
</body>

</html>