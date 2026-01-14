<?php
require_once 'session_check.php';
require_once 'connection.php';
$user = checkUserSession(2); // Supervisor role only

// Fetch data for the page
Database::setupConnection();
$conn = Database::$connection;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Tasks - Supervisor</title>
    <link href="reso/css/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="reso/css/fontawesome/css/all.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>

<body>
    <div class="dashboard-container">
        <div class="dashboard-content">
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
                <li><a href="supervisor-dashboard.php">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Dashboard</span>
                    </a></li>
                <li><a href="supervisor-employee-tasks.php" class="active">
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
            <div class="main-content-wrapper">
            <!-- Top Navigation -->
            <nav class="top-nav">
                <div class="nav-left container-fluid" style="display:flex; align-items: center;">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>Employee Tasks</h4>
                </div>

                <div class="nav-right">
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">7</span>
                    </button>

                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
                            <p class="user-role">Supervisor</p>
                        </div>
                        <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
                            alt="Profile" class="profile-img" id="profileToggle">
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="supervisor-profile.php">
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


            <!-- Task View Buttons -->
            <div class="btn-group me-3 mb-3">
                <button class="btn btn-primary task-view-btn active" data-view="employee-tasks">
                    <i class="fas fa-tasks me-1"></i>Employee Tasks
                </button>
                <button class="btn btn-outline-success task-view-btn" data-view="approved-tasks">
                    <i class="fas fa-check-circle me-1"></i>Approved Tasks
                </button>
            </div>

            <!-- Content -->
            <div class="content">

                <!-- Employee Tasks View -->
                <div class="task-view" id="employee-tasks-view">
                    <div class="row">
                        <!-- Employee Cards -->
                        <div class="col-12 mb-4">
                            <div class="dashboard-card">
                                <h5 class="mb-3">
                                    <i class="fas fa-users text-primary me-2"></i>
                                    Employees with Pre Plans
                                </h5>
                                
                                <div class="row" id="employeeCardsContainer">
                                    <?php
                                    // Get employees who have created tasks
                                    $employeeQuery = "SELECT DISTINCT u.id, u.username, u.first_name, u.last_name,
                                                      (SELECT COUNT(*) FROM tasks t WHERE t.assigned_by_user_id = u.id AND t.status = 'pending_approval') as pending_tasks
                                                      FROM users u
                                                      JOIN tasks t ON u.id = t.assigned_by_user_id
                                                      WHERE u.role_id = 3  -- Employee role
                                                      GROUP BY u.id, u.username, u.first_name, u.last_name
                                                      HAVING pending_tasks > 0
                                                      ORDER BY u.first_name, u.last_name";
                                    $employeeResult = $conn->query($employeeQuery);

                                    if ($employeeResult && $employeeResult->num_rows > 0) {
                                        while ($employee = $employeeResult->fetch_assoc()) {
                                            $employeeId = $employee['id'];
                                            $employeeName = htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']);
                                            $employeeUsername = htmlspecialchars($employee['username']);
                                            $pendingTasks = $employee['pending_tasks'];
                                            
                                            // Check if any tasks were updated (have a message from supervisor)
                                            $stmt = $conn->prepare("SELECT COUNT(*) as updated_count FROM task_reviews tr 
                                                             JOIN tasks t ON tr.task_id = t.id
                                                             WHERE t.assigned_by_user_id = ?
                                                             AND tr.comments IS NOT NULL 
                                                             AND t.status = 'pending_approval'");
                                            $stmt->bind_param('i', $employeeId);
                                            $stmt->execute();
                                            $updatedResult = $stmt->get_result();
                                            $updatedCount = $updatedResult->fetch_assoc()['updated_count'];
                                            $stmt->close();
                                            $hasUpdates = $updatedCount > 0;
                                    ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= $employeeName ?></h5>
                                                <p class="card-text">
                                                    <small class="text-muted">@<?= $employeeUsername ?></small>
                                                </p>
                                                <p class="card-text">
                                                    <span class="badge bg-warning"><?= $pendingTasks ?> Pending Tasks</span>
                                                    <?php if ($hasUpdates): ?>
                                                    <span class="badge bg-info ms-2">Updated</span>
                                                    <?php endif; ?>
                                                </p>
                                                <button class="btn btn-primary view-employee-tasks" 
                                                        data-employee-id="<?= $employeeId ?>"
                                                        data-employee-name="<?= $employeeName ?>">
                                                    <i class="fas fa-eye me-1"></i>View Tasks
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            No employees with pending Pre Plans found.
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Individual Employee Tasks -->
                        <div class="col-12" id="employeeTasksSection" style="display: none;">
                            <div class="dashboard-card">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">
                                        <i class="fas fa-tasks text-primary me-2"></i>
                                        Tasks for <span id="employeeNameHeader"></span>
                                    </h5>
                                    <button class="btn btn-secondary" id="backToEmployees">
                                        <i class="fas fa-arrow-left me-1"></i>Back to Employees
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Task Name</th>
                                                <th>KPI Category</th>
                                                <th>Due Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="employeeTasksTable">
                                            <!-- Tasks will be loaded here via AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Approved Tasks View -->
                <div class="task-view d-none" id="approved-tasks-view">
                    <div class="row">
                        <!-- Approved Employee Cards -->
                        <div class="col-12 mb-4">
                            <div class="dashboard-card">
                                <h5 class="mb-3">
                                    <i class="fas fa-users text-success me-2"></i>
                                    Employees with Approved Tasks
                                </h5>
                                
                                <div class="row">
                                    <?php
                                    // Get employees who have approved tasks
                                    $approvedEmployeeQuery = "SELECT DISTINCT u.id, u.username, u.first_name, u.last_name,
                                                              (SELECT COUNT(*) FROM tasks t WHERE t.assigned_by_user_id = u.id AND t.status = 'approved') as approved_tasks
                                                              FROM users u
                                                              JOIN tasks t ON u.id = t.assigned_by_user_id
                                                              WHERE u.role_id = 3  -- Employee role
                                                              GROUP BY u.id, u.username, u.first_name, u.last_name
                                                              HAVING approved_tasks > 0
                                                              ORDER BY u.first_name, u.last_name";
                                    $approvedEmployeeResult = $conn->query($approvedEmployeeQuery);

                                    if ($approvedEmployeeResult && $approvedEmployeeResult->num_rows > 0) {
                                        while ($employee = $approvedEmployeeResult->fetch_assoc()) {
                                            $employeeId = $employee['id'];
                                            $employeeName = htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']);
                                            $employeeUsername = htmlspecialchars($employee['username']);
                                            $approvedTasks = $employee['approved_tasks'];
                                    ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card h-100">
                                            <div class="card-body">
                                                <h5 class="card-title"><?= $employeeName ?></h5>
                                                <p class="card-text">
                                                    <small class="text-muted">@<?= $employeeUsername ?></small>
                                                </p>
                                                <p class="card-text">
                                                    <span class="badge bg-success"><?= $approvedTasks ?> Approved Tasks</span>
                                                </p>
                                                <button class="btn btn-success view-approved-employee-tasks" 
                                                        data-employee-id="<?= $employeeId ?>"
                                                        data-employee-name="<?= $employeeName ?>">
                                                    <i class="fas fa-eye me-1"></i>View Tasks
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        }
                                    } else {
                                    ?>
                                    <div class="col-12">
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            No employees with approved tasks found.
                                        </div>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Individual Approved Employee Tasks -->
                        <div class="col-12" id="approvedEmployeeTasksSection" style="display: none;">
                            <div class="dashboard-card">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        Approved Tasks for <span id="approvedEmployeeNameHeader"></span>
                                    </h5>
                                    <button class="btn btn-secondary" id="backToApprovedEmployees">
                                        <i class="fas fa-arrow-left me-1"></i>Back to Employees
                                    </button>
                                </div>
                                
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Task Name</th>
                                                <th>KPI Category</th>
                                                <th>Due Date</th>
                                                <th>Evidence</th>
                                                <th>Review</th>
                                            </tr>
                                        </thead>
                                        <tbody id="approvedEmployeeTasksTable">
                                            <!-- Approved tasks will be loaded here via AJAX -->
                                        </tbody>
                                    </table>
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
        
        <!-- Footer -->
        <footer class="dashboard-footer">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col text-center py-3">
                        <p class="mb-0">&copy; 2025 AG System. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Task Details Modal -->
    <div class="modal fade" id="taskDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Task Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="taskDetailsContent">
                    <div class="text-center py-3">
                        <i class="fas fa-spinner fa-spin me-2"></i>Loading task details...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Need Changes Modal -->
    <div class="modal fade" id="needChangesModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Request Changes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="needChangesForm">
                        <input type="hidden" id="taskIdForChanges">
                        <div class="mb-3">
                            <label class="form-label">Message to Employee</label>
                            <textarea class="form-control" id="changeMessage" rows="4" placeholder="Explain what changes are needed..." required></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-warning" id="sendChangesBtn">Send Request</button>
                </div>
            </div>
        </div>
    </div>

    <script src="reso/js/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>

    <script>
        // Task view switching
        document.querySelectorAll('.task-view-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const viewType = this.getAttribute('data-view');

                // Hide all views
                document.querySelectorAll('.task-view').forEach(view => {
                    view.classList.add('d-none');
                });

                // Show selected view
                document.getElementById(viewType + '-view').classList.remove('d-none');

                // Update button states
                document.querySelectorAll('.task-view-btn').forEach(b => {
                    b.classList.remove('btn-primary', 'btn-success');
                    b.classList.add('btn-outline-primary', 'btn-outline-success');
                });

                // Highlight active button
                this.classList.remove('btn-outline-primary', 'btn-outline-success');
                if (viewType === 'employee-tasks') {
                    this.classList.add('btn-primary');
                } else {
                    this.classList.add('btn-success');
                }
            });
        });
        
        // View employee tasks
        document.querySelectorAll('.view-employee-tasks').forEach(btn => {
            btn.addEventListener('click', function() {
                const employeeId = this.getAttribute('data-employee-id');
                const employeeName = this.getAttribute('data-employee-name');
                
                // Set header
                document.getElementById('employeeNameHeader').textContent = employeeName;
                
                // Show tasks section and hide employee cards
                document.getElementById('employeeCardsContainer').parentElement.parentElement.style.display = 'none';
                document.getElementById('employeeTasksSection').style.display = 'block';
                
                // Load tasks via AJAX
                loadEmployeeTasks(employeeId);
            });
        });
        
        // Back to employees
        document.getElementById('backToEmployees').addEventListener('click', function() {
            document.getElementById('employeeTasksSection').style.display = 'none';
            document.getElementById('employeeCardsContainer').parentElement.parentElement.style.display = 'block';
            document.getElementById('employeeTasksTable').innerHTML = '';
        });
        
        // View approved employee tasks
        document.querySelectorAll('.view-approved-employee-tasks').forEach(btn => {
            btn.addEventListener('click', function() {
                const employeeId = this.getAttribute('data-employee-id');
                const employeeName = this.getAttribute('data-employee-name');
                
                // Set header
                document.getElementById('approvedEmployeeNameHeader').textContent = employeeName;
                
                // Show tasks section and hide employee cards
                document.querySelector('#approved-tasks-view .col-12.mb-4').style.display = 'none';
                document.getElementById('approvedEmployeeTasksSection').style.display = 'block';
                
                // Load approved tasks via AJAX
                loadApprovedEmployeeTasks(employeeId);
            });
        });
        
        // Back to approved employees
        document.getElementById('backToApprovedEmployees').addEventListener('click', function() {
            document.getElementById('approvedEmployeeTasksSection').style.display = 'none';
            document.querySelector('#approved-tasks-view .col-12.mb-4').style.display = 'block';
            document.getElementById('approvedEmployeeTasksTable').innerHTML = '';
        });
        
        // Load employee tasks
        async function loadEmployeeTasks(employeeId) {
            try {
                const response = await fetch(`get_employee_tasks.php?employee_id=${employeeId}&status=pending_approval`);
                const result = await response.json();
                
                const tableBody = document.getElementById('employeeTasksTable');
                tableBody.innerHTML = '';
                
                if (result.success && result.tasks.length > 0) {
                    result.tasks.forEach(task => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${task.id}</td>
                            <td>${task.title}</td>
                            <td><span class="badge bg-primary">${task.category_key}</span></td>
                            <td>${task.due_date || 'N/A'}</td>
                            <td>
                                <button class="btn btn-sm btn-success me-1 approve-task" data-task-id="${task.id}">
                                    <i class="fas fa-check"></i> Approve
                                </button>
                                <button class="btn btn-sm btn-warning need-changes" data-task-id="${task.id}">
                                    <i class="fas fa-exclamation-circle"></i> Need Changes
                                </button>
                                <button class="btn btn-sm btn-info view-details" data-task-id="${task.id}">
                                    <i class="fas fa-eye"></i> Details
                                </button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                    
                    // Add event listeners
                    document.querySelectorAll('.approve-task').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const taskId = this.getAttribute('data-task-id');
                            approveTask(taskId);
                        });
                    });
                    
                    document.querySelectorAll('.need-changes').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const taskId = this.getAttribute('data-task-id');
                            document.getElementById('taskIdForChanges').value = taskId;
                            new bootstrap.Modal(document.getElementById('needChangesModal')).show();
                        });
                    });
                } else {
                    tableBody.innerHTML = '<tr><td colspan="5" class="text-center">No tasks found for this employee.</td></tr>';
                }
            } catch (error) {
                console.error('Error loading tasks:', error);
                document.getElementById('employeeTasksTable').innerHTML = '<tr><td colspan="5" class="text-center text-danger">Error loading tasks</td></tr>';
            }
        }
        
        // Load approved employee tasks
        async function loadApprovedEmployeeTasks(employeeId) {
            try {
                const response = await fetch(`get_employee_tasks.php?employee_id=${employeeId}&status=approved`);
                const result = await response.json();
                
                const tableBody = document.getElementById('approvedEmployeeTasksTable');
                tableBody.innerHTML = '';
                
                if (result.success && result.tasks.length > 0) {
                    result.tasks.forEach(task => {
                        const hasEvidence = task.evidence_count > 0;
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${task.id}</td>
                            <td>${task.title}</td>
                            <td><span class="badge bg-primary">${task.category_key}</span></td>
                            <td>${task.due_date || 'N/A'}</td>
                            <td>
                                ${hasEvidence ? 
                                    '<i class="fas fa-check-circle text-success"></i>' : 
                                    '<span class="text-muted">Pending</span>'
                                }
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning review-task" data-task-id="${task.id}" ${!hasEvidence ? 'disabled' : ''}>
                                    <i class="fas fa-star"></i> Review
                                </button>
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                    
                    // Event delegation for review buttons (more reliable for dynamic content)
                    // Remove any existing delegated listener first
                    document.removeEventListener('click', handleReviewButtonClick);
                    
                    // Define the event handler function
                    window.handleReviewButtonClick = function(e) {
                        console.log('Review button click detected');
                        if (e.target.closest('.review-task') && !e.target.closest('.review-task').disabled) {
                            const taskId = e.target.closest('.review-task').getAttribute('data-task-id');
                            console.log('Task ID:', taskId);
                            if (taskId) {
                                window.location.href = `supervisor-review-task.php?task_id=${taskId}`;
                            }
                        } else {
                            console.log('Review button is disabled or not found');
                        }
                    };
                    
                    // Add the delegated event listener
                    document.addEventListener('click', handleReviewButtonClick);
                } else {
                    tableBody.innerHTML = '<tr><td colspan="6" class="text-center">No approved tasks found for this employee.</td></tr>';
                }
            } catch (error) {
                console.error('Error loading approved tasks:', error);
                document.getElementById('approvedEmployeeTasksTable').innerHTML = '<tr><td colspan="6" class="text-center text-danger">Error loading tasks</td></tr>';
            }
        }
        
        // Approve task function
        async function approveTask(taskId) {
            if (!confirm('Are you sure you want to approve this task?')) return;
            
            try {
                const formData = new FormData();
                formData.append('action', 'approve');
                formData.append('task_id', taskId);
                
                const response = await fetch('task_actions.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Task approved successfully!');
                    // Reload the current view
                    location.reload();
                } else {
                    alert('Failed to approve task: ' + result.message);
                }
            } catch (error) {
                alert('Error approving task: ' + error.message);
            }
        }
        
        // Load task details
        async function loadTaskDetails(taskId) {
            try {
                const response = await fetch(`get_employee_tasks.php?task_id=${taskId}`);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const result = await response.json();
                console.log('Task details response:', result); // Debug log
                
                if (result.success && result.task) {
                    const task = result.task;
                    const content = document.getElementById('taskDetailsContent');
                    
                    // Create detailed view similar to employee-create-task.php
                    content.innerHTML = `
                        <div class="task-details">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Task Title</label>
                                    <p class="mb-0">` + (task.title || 'N/A') + `</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">KPI Category</label>
                                    <p class="mb-0">
                                        <span class="badge bg-primary">` + (task.category_key || 'N/A') + `</span>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Location</label>
                                    <p class="mb-0">` + (task.location || 'N/A') + `</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Venue</label>
                                    <p class="mb-0">` + (task.venue || 'N/A') + `</p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Date</label>
                                    <p class="mb-0">` + (task.due_date || 'N/A') + `</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Priority</label>
                                    <p class="mb-0">
                                        <span class="badge bg-` + (task.priority === 'high' ? 'danger' : task.priority === 'medium' ? 'warning' : 'success') + `">
                                            ` + (task.priority ? task.priority.charAt(0).toUpperCase() + task.priority.slice(1) : 'N/A') + `
                                        </span>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Start Time</label>
                                    <p class="mb-0">` + (task.start_time || 'N/A') + `</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">End Time</label>
                                    <p class="mb-0">` + (task.end_time || 'N/A') + `</p>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description</label>
                                <p class="mb-0">` + (task.description || 'N/A') + `</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Objectives</label>
                                <p class="mb-0">` + (task.objectives || 'N/A') + `</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Expected Outcomes</label>
                                <p class="mb-0">` + (task.expected_outcomes || 'N/A') + `</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Status</label>
                                <p class="mb-0">
                                    <span class="badge bg-` + (task.status === 'pending_approval' ? 'warning' : task.status === 'approved' ? 'success' : 'secondary') + `">
                                        ` + (task.status ? task.status.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase()) : 'N/A') + `
                                    </span>
                                </p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Created At</label>
                                <p class="mb-0">` + (task.created_at || 'N/A') + `</p>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Last Updated</label>
                                <p class="mb-0">` + (task.updated_at || 'N/A') + `</p>
                            </div>
                        </div>
                    `;
                    
                    // Show the modal
                    new bootstrap.Modal(document.getElementById('taskDetailsModal')).show();
                } else {
                    const errorMessage = result.message || 'Failed to load task details';
                    document.getElementById('taskDetailsContent').innerHTML = `<div class="alert alert-danger">${errorMessage}</div>`;
                    new bootstrap.Modal(document.getElementById('taskDetailsModal')).show();
                }
            } catch (error) {
                console.error('Error loading task details:', error);
                document.getElementById('taskDetailsContent').innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
                new bootstrap.Modal(document.getElementById('taskDetailsModal')).show();
            }
        }
        
        // Add event listeners for view details buttons
        document.addEventListener('click', function(e) {
            if (e.target.closest('.view-details')) {
                const taskId = e.target.closest('.view-details').getAttribute('data-task-id');
                loadTaskDetails(taskId);
            }
        });
        
        // Send changes request
        document.getElementById('sendChangesBtn').addEventListener('click', async function() {
            const taskId = document.getElementById('taskIdForChanges').value;
            const message = document.getElementById('changeMessage').value.trim();
            
            if (!message) {
                alert('Please enter a message explaining the changes needed.');
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'request_changes');
                formData.append('task_id', taskId);
                formData.append('message', message);
                
                const response = await fetch('task_actions.php', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Changes request sent successfully!');
                    bootstrap.Modal.getInstance(document.getElementById('needChangesModal')).hide();
                    document.getElementById('changeMessage').value = '';
                    // Reload the current view
                    location.reload();
                } else {
                    alert('Failed to send changes request: ' + result.message);
                }
            } catch (error) {
                alert('Error sending changes request: ' + error.message);
            }
        });
    </script>
</body>

</html>