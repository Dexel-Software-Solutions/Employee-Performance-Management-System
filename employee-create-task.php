<?php
require_once 'session_check.php';
require_once 'connection.php';

// Check if user is logged in and get user data
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];
$user_full_name = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Pre Plan - Employee</title>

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
                <div class="nav-left">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="employee-tasks.php" class="btn btn-link text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Back to My Tasks
                    </a>
                </div>
                <div class="nav-right">
                    <span class="nav-time" id="currentTime"></span>
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">3</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name">Sarah Employee</p>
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

            <!-- Content -->
            <div class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h3 class="mb-4">
                                <i class="fas fa-plus-circle text-success me-2"></i>
                                Create Pre Plan
                            </h3>

                            <form id="createPrePlanForm">
                                <!-- Task Template (hidden) -->
                                <div id="taskTemplate" class="task-form mb-4 p-3 border rounded" style="display: none;">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">Task #<span class="task-number">1</span></h5>
                                        <button type="button" class="btn btn-sm btn-danger remove-task">
                                            <i class="fas fa-trash"></i> Remove
                                        </button>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Enter Task Name *</label>
                                        <input type="text" class="form-control task-name" placeholder="Enter your task name" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">KPI Category *</label>
                                            <select class="form-select kpi-category" required>
                                                <option value="">Select Category</option>
                                                <option value="A">A - General Assemblies / Forums / Committees</option>
                                                <option value="B">B - Investigations / Observations / Queries</option>
                                                <option value="C">C - Collaborative Village Development</option>
                                                <option value="D">D - Training / Capacity Development</option>
                                                <option value="E">E - Miscellaneous / Other</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Location *</label>
                                            <select class="form-select location" required>
                                                <option value="">Select Location</option>
                                                <option value="Colombo">Colombo</option>
                                                <option value="Gampaha">Gampaha</option>
                                                <option value="Kalutara">Kalutara</option>
                                                <option value="Kandy">Kandy</option>
                                                <option value="Matale">Matale</option>
                                                <option value="Nuwara Eliya">Nuwara Eliya</option>
                                                <option value="Galle">Galle</option>
                                                <option value="Matara">Matara</option>
                                                <option value="Hambantota">Hambantota</option>
                                                <option value="Jaffna">Jaffna</option>
                                                <option value="Kilinochchi">Kilinochchi</option>
                                                <option value="Mannar">Mannar</option>
                                                <option value="Vavuniya">Vavuniya</option>
                                                <option value="Mullaitivu">Mullaitivu</option>
                                                <option value="Batticaloa">Batticaloa</option>
                                                <option value="Ampara">Ampara</option>
                                                <option value="Trincomalee">Trincomalee</option>
                                                <option value="Kurunegala">Kurunegala</option>
                                                <option value="Puttalam">Puttalam</option>
                                                <option value="Anuradhapura">Anuradhapura</option>
                                                <option value="Polonnaruwa">Polonnaruwa</option>
                                                <option value="Badulla">Badulla</option>
                                                <option value="Monaragala">Monaragala</option>
                                                <option value="Ratnapura">Ratnapura</option>
                                                <option value="Kegalle">Kegalle</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Venue *</label>
                                            <input type="text" class="form-control venue" placeholder="Enter venue" required>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Date *</label>
                                            <input type="date" class="form-control task-date" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Start Time *</label>
                                            <input type="time" class="form-control start-time" required>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">End Time *</label>
                                            <input type="time" class="form-control end-time" required>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Briefly explain your task *</label>
                                        <textarea class="form-control task-description" rows="4" placeholder="Provide a detailed description of your task..." required></textarea>
                                    </div>
                                </div>

                                <!-- Task Container -->
                                <div id="taskContainer">
                                    <!-- First task form -->
                                    <div class="task-form mb-4 p-3 border rounded">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="mb-0">Task #1</h5>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Enter Task Name *</label>
                                            <input type="text" class="form-control task-name" placeholder="Enter your task name" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">KPI Category *</label>
                                                <select class="form-select kpi-category" required>
                                                    <option value="">Select Category</option>
                                                    <option value="A">A - General Assemblies / Forums / Committees</option>
                                                    <option value="B">B - Investigations / Observations / Queries</option>
                                                    <option value="C">C - Collaborative Village Development</option>
                                                    <option value="D">D - Training / Capacity Development</option>
                                                    <option value="E">E - Miscellaneous / Other</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Location *</label>
                                                <select class="form-select location" required>
                                                    <option value="">Select Location</option>
                                                    <option value="Colombo">Colombo</option>
                                                    <option value="Gampaha">Gampaha</option>
                                                    <option value="Kalutara">Kalutara</option>
                                                    <option value="Kandy">Kandy</option>
                                                    <option value="Matale">Matale</option>
                                                    <option value="Nuwara Eliya">Nuwara Eliya</option>
                                                    <option value="Galle">Galle</option>
                                                    <option value="Matara">Matara</option>
                                                    <option value="Hambantota">Hambantota</option>
                                                    <option value="Jaffna">Jaffna</option>
                                                    <option value="Kilinochchi">Kilinochchi</option>
                                                    <option value="Mannar">Mannar</option>
                                                    <option value="Vavuniya">Vavuniya</option>
                                                    <option value="Mullaitivu">Mullaitivu</option>
                                                    <option value="Batticaloa">Batticaloa</option>
                                                    <option value="Ampara">Ampara</option>
                                                    <option value="Trincomalee">Trincomalee</option>
                                                    <option value="Kurunegala">Kurunegala</option>
                                                    <option value="Puttalam">Puttalam</option>
                                                    <option value="Anuradhapura">Anuradhapura</option>
                                                    <option value="Polonnaruwa">Polonnaruwa</option>
                                                    <option value="Badulla">Badulla</option>
                                                    <option value="Monaragala">Monaragala</option>
                                                    <option value="Ratnapura">Ratnapura</option>
                                                    <option value="Kegalle">Kegalle</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Venue *</label>
                                                <input type="text" class="form-control venue" placeholder="Enter venue" required>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Date *</label>
                                                <input type="date" class="form-control task-date" required>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Start Time *</label>
                                                <input type="time" class="form-control start-time" required>
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">End Time *</label>
                                                <input type="time" class="form-control end-time" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Briefly explain your task *</label>
                                            <textarea class="form-control task-description" rows="4" placeholder="Provide a detailed description of your task..." required></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <button type="button" class="btn btn-info" id="addTaskBtn">
                                        <i class="fas fa-plus me-2"></i>Add Another Task
                                    </button>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-success btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i>Create Pre Plan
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

    <script src="reso/js/bootstrap/js/bootstrap.min.js"></script>
    <script src="script.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            let taskCounter = 1;
            
            // Add task button
            document.getElementById('addTaskBtn').addEventListener('click', function() {
                taskCounter++;
                
                // Clone the template
                const template = document.getElementById('taskTemplate');
                const newTask = template.cloneNode(true);
                newTask.style.display = 'block';
                newTask.id = '';
                
                // Update task number
                newTask.querySelector('.task-number').textContent = taskCounter;
                newTask.querySelector('h5').innerHTML = 'Task #' + taskCounter;
                
                // Add event listener to remove button
                newTask.querySelector('.remove-task').addEventListener('click', function() {
                    if (document.querySelectorAll('.task-form').length > 1) {
                        newTask.remove();
                    } else {
                        alert('You must have at least one task.');
                    }
                });
                
                // Append to container
                document.getElementById('taskContainer').appendChild(newTask);
            });
            
            // Add event listener to the first remove button (if we add it)
            document.querySelector('.remove-task')?.addEventListener('click', function() {
                if (document.querySelectorAll('.task-form').length > 1) {
                    this.closest('.task-form').remove();
                } else {
                    alert('You must have at least one task.');
                }
            });
            
            // Form submission
            document.getElementById('createPrePlanForm').addEventListener('submit', async function(e) {
                e.preventDefault();
                
                // Collect all tasks
                const taskForms = document.querySelectorAll('.task-form');
                const tasks = [];
                
                // Validation
                let isValid = true;
                const kpiCategoriesUsed = new Set();
                
                try {
                    taskForms.forEach((form, index) => {
                        const taskName = form.querySelector('.task-name').value.trim();
                        const kpiCategory = form.querySelector('.kpi-category').value;
                        const location = form.querySelector('.location').value;
                        const venue = form.querySelector('.venue').value.trim();
                        const taskDate = form.querySelector('.task-date').value;
                        const startTime = form.querySelector('.start-time').value;
                        const endTime = form.querySelector('.end-time').value;
                        const description = form.querySelector('.task-description').value.trim();
                        
                        // Check if all fields are filled
                        if (!taskName || !kpiCategory || !location || !venue || !taskDate || !startTime || !endTime || !description) {
                            isValid = false;
                            alert(`Please fill all fields for Task #${index + 1}`);
                            throw new Error('Validation failed');
                        }
                        
                        // Check if end time is after start time
                        if (startTime >= endTime) {
                            isValid = false;
                            alert(`End time must be after start time for Task #${index + 1}`);
                            throw new Error('Validation failed');
                        }
                        
                        // Add to used KPI categories
                        kpiCategoriesUsed.add(kpiCategory);
                        
                        tasks.push({
                            taskName,
                            kpiCategory,
                            location,
                            venue,
                            taskDate,
                            startTime,
                            endTime,
                            taskDescription: description,
                            priority: 'medium'
                        });
                    });
                } catch (validationError) {
                    // Validation failed, stop execution
                    if (validationError.message === 'Validation failed') {
                        return;
                    }
                    throw validationError;
                }
                
                // Check if all KPI categories have at least 1 task
                const requiredKpiTaskCounts = {
                    'A': 1,  // Minimum 1 task
                    'B': 1,  // Minimum 1 task
                    'C': 1,  // Minimum 1 task
                    'D': 1,  // Minimum 1 task
                    'E': 1   // Minimum 1 task
                };
                
                // Count tasks for each KPI category
                const kpiTaskCounts = {};
                tasks.forEach(task => {
                    const kpi = task.kpiCategory;
                    kpiTaskCounts[kpi] = (kpiTaskCounts[kpi] || 0) + 1;
                });
                
                // Check if all required KPI categories have enough tasks
                let validationPassed = true;
                const errors = [];
                
                for (const [kpi, requiredCount] of Object.entries(requiredKpiTaskCounts)) {
                    const actualCount = kpiTaskCounts[kpi] || 0;
                    if (actualCount < requiredCount) {
                        validationPassed = false;
                        errors.push(`KPI ${kpi}: Need ${requiredCount} tasks, but only ${actualCount} provided`);
                    }
                }
                
                if (!validationPassed) {
                    isValid = false;
                    alert('Pre-plan validation failed:\n' + errors.join('\n'));
                    return;
                }
                
                if (!isValid || tasks.length === 0) {
                    return;
                }
                
                // Prepare data for submission
                const formData = {
                    tasks: tasks,
                    assigned_by_user_id: <?php echo $user_id; ?>,
                    status: 'pending_approval'
                };
                
                try {
                    const res = await fetch("employee-create-preplan-process.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/json" },
                        body: JSON.stringify(formData)
                    });
                    
                    const data = await res.json();
                    
                    if (data.success) {
                        alert(data.message || "✅ Pre Plan created successfully!");
                        
                        // Download PDF
                        if (data.pdf_url) {
                            window.open(data.pdf_url, '_blank');
                        }
                        
                        // Redirect to tasks page
                        setTimeout(() => {
                            window.location.href = 'employee-tasks.php';
                        }, 2000);
                    } else {
                        alert("❌ " + (data.message || "Something went wrong."));
                    }
                } catch (err) {
                    console.error("Error:", err);
                    alert("⚠️ Network or server error.");
                }
            });
        });
    </script>
    
    <script src="reso/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    
    <?php include 'footer.php'; ?>
</body>

</html>