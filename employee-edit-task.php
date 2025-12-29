<?php
require "connection.php";
require "session_check.php";
require "input_validation.php";

// Check if user is logged in
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];

// Get and validate task ID
$task_id = isset($_GET['task_id']) ? intval($_GET['task_id']) : 0;

if ($task_id <= 0) {
    die("Invalid task ID");
}

Database::setupConnection();
$conn = Database::$connection;

// Fetch task details using prepared statement
$stmt = $conn->prepare("SELECT * FROM tasks WHERE id = ? AND assigned_by_user_id = ?");
$stmt->bind_param("ii", $task_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Task not found or you don't have permission to edit it");
}

$task = $result->fetch_assoc();

// Parse location and venue from description
$description_lines = explode("\n", $task['description']);
$location = "";
$venue = "";
$actual_description = "";

if (count($description_lines) >= 3 && strpos($description_lines[0], "Location:") === 0 && strpos($description_lines[1], "Venue:") === 0) {
    $location = trim(substr($description_lines[0], 9)); // Remove "Location: "
    $venue = trim(substr($description_lines[1], 7)); // Remove "Venue: "
    // Actual description starts from the 4th line (index 3)
    $actual_description = implode("\n", array_slice($description_lines, 3));
} else {
    $actual_description = $task['description'];
}

// Fetch KPI categories
$kpi_categories = [];
$kpiResult = $conn->query("SELECT id, category_key, category_name FROM kpi_categories ORDER BY id");
while ($row = $kpiResult->fetch_assoc()) {
    $kpi_categories[] = $row;
}

// Sri Lankan districts for location dropdown
$districts = [
    "Colombo", "Gampaha", "Kalutara", "Kandy", "Matale", "Nuwara Eliya", "Galle", "Matara", "Hambantota",
    "Jaffna", "Kilinochchi", "Mannar", "Vavuniya", "Mullaitivu", "Batticaloa", "Ampara", "Trincomalee",
    "Kurunegala", "Puttalam", "Anuradhapura", "Polonnaruwa", "Badulla", "Monaragala", "Ratnapura",
    "Kegalle"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - Employee</title>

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
                <div class="nav-left container-fluid" style=" display:flex; align-items: center;">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>Edit Task</h4>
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
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <h5 class="mb-4">
                                <i class="fas fa-edit text-primary me-2"></i>
                                Edit Task
                            </h5>
                            
                            <form id="editTaskForm">
                                <input type="hidden" id="taskId" value="<?php echo $task_id; ?>">
                                
                                <div class="mb-3">
                                    <label for="taskName" class="form-label">Task Name *</label>
                                    <input type="text" class="form-control" id="taskName" 
                                           value="<?php echo htmlspecialchars($task['title']); ?>" required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="location" class="form-label">Location *</label>
                                        <select class="form-select" id="location" required>
                                            <option value="">Select Location</option>
                                            <?php foreach ($districts as $district): ?>
                                                <option value="<?php echo htmlspecialchars($district); ?>" <?php echo ($location == $district) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($district); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="venue" class="form-label">Venue *</label>
                                        <input type="text" class="form-control" id="venue" 
                                               value="<?php echo htmlspecialchars($venue); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="taskDate" class="form-label">Date *</label>
                                        <input type="date" class="form-control" id="taskDate" 
                                               value="<?php 
                                        $startDate = $task['start_date'] ?? '';
                                        $formattedDate = '';
                                        if ($startDate) {
                                            $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $startDate);
                                            if (!$dateObj) {
                                                $dateObj = new DateTime($startDate);
                                            }
                                            $formattedDate = $dateObj ? $dateObj->format('Y-m-d') : '';
                                        }
                                        echo htmlspecialchars($formattedDate); ?>" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="startTime" class="form-label">Start Time *</label>
                                        <input type="time" class="form-control" id="startTime" 
                                               value="<?php 
                                        $startDate = $task['start_date'] ?? '';
                                        $formattedTime = '00:00';
                                        if ($startDate) {
                                            $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $startDate);
                                            if (!$dateObj) {
                                                $dateObj = new DateTime($startDate);
                                            }
                                            $formattedTime = $dateObj ? $dateObj->format('H:i') : '00:00';
                                        }
                                        echo htmlspecialchars($formattedTime); ?>" required>
                                    </div>
                                    
                                    <div class="col-md-4 mb-3">
                                        <label for="endTime" class="form-label">End Time *</label>
                                        <input type="time" class="form-control" id="endTime" 
                                               value="<?php 
                                        $endDate = $task['end_date'] ?? '';
                                        $formattedTime = '01:00';
                                        if ($endDate) {
                                            $dateObj = DateTime::createFromFormat('Y-m-d H:i:s', $endDate);
                                            if (!$dateObj) {
                                                $dateObj = new DateTime($endDate);
                                            }
                                            $formattedTime = $dateObj ? $dateObj->format('H:i') : '01:00';
                                        }
                                        echo htmlspecialchars($formattedTime); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="kpiCategory" class="form-label">KPI Category *</label>
                                    <select class="form-select" id="kpiCategory" required>
                                        <option value="">Select KPI Category</option>
                                        <?php foreach ($kpi_categories as $category): ?>
                                            <option value="<?php echo $category['id']; ?>" <?php echo ($task['kpi_category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($category['category_key'] . '. ' . $category['category_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description *</label>
                                    <textarea class="form-control" id="description" rows="4" required><?php echo htmlspecialchars($actual_description); ?></textarea>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="employee-tasks.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Back
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Save Changes
                                    </button>
                                </div>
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

        <script src="reso/js/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        document.getElementById('editTaskForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = {
                task_id: document.getElementById('taskId').value,
                taskName: document.getElementById('taskName').value,
                location: document.getElementById('location').value,
                venue: document.getElementById('venue').value,
                taskDate: document.getElementById('taskDate').value,
                startTime: document.getElementById('startTime').value,
                endTime: document.getElementById('endTime').value,
                kpiCategory: document.getElementById('kpiCategory').value,
                description: document.getElementById('description').value
            };
            
            fetch('employee-update-task-process.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Task updated successfully!');
                    window.location.href = 'employee-tasks.php';
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while updating the task.');
            });
        });
    </script>
</body>
</html>