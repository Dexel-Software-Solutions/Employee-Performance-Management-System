<?php
require_once 'session_check.php';
require_once 'connection.php';

// Check if user is logged in and get user data
$user = checkUserSession(3); // Employee role required
$user_id = $user['id'];
$user_full_name = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);

Database::setupConnection();
$conn = Database::$connection;

// Get user's full name for display
$full_name = htmlspecialchars($user['first_name'] . ' ' . $user['last_name']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reviewed Tasks - Employee</title>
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

            <!-- Content -->
            <div class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h3 class="mb-4">
                                <i class="fas fa-star text-warning me-2"></i>
                                Reviewed Tasks
                            </h3>
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Task Name</th>
                                            <th>KPI Category</th>
                                            <th>Messages</th>
                                            <th>Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody id="reviewedTasksTable">
                                        <tr>
                                            <td colspan="5" class="text-center">
                                                <div class="d-flex justify-content-center align-items-center">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </div>
                                                    <span class="ms-2">Loading reviewed tasks...</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Message Modal -->
    <div class="modal fade" id="messageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-envelope me-2"></i>Supervisor Message
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p id="messageContent"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
        // Function to load reviewed tasks
        async function loadReviewedTasks() {
            try {
                const response = await fetch('api_employee_reviewed_tasks.php');
                const data = await response.json();
                
                if (data.success) {
                    renderReviewedTasks(data.tasks);
                } else {
                    document.getElementById('reviewedTasksTable').innerHTML = `
                        <tr>
                            <td colspan="5" class="text-center text-danger">Error loading tasks: ${data.message}</td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Error loading reviewed tasks:', error);
                document.getElementById('reviewedTasksTable').innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-danger">Failed to load reviewed tasks. Please try again.</td>
                    </tr>
                `;
            }
        }
        
        // Function to render reviewed tasks
        function renderReviewedTasks(tasks) {
            const tableBody = document.getElementById('reviewedTasksTable');
            
            if (tasks.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center">No reviewed tasks found.</td>
                    </tr>
                `;
                return;
            }
            
            let html = '';
            
            tasks.forEach(task => {
                const rating = task.rating || 0;
                const stars = generateStars(rating);
                
                html += `
                    <tr>
                        <td>${task.id}</td>
                        <td>${task.title}</td>
                        <td><span class="badge bg-primary">${task.category_key}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#messageModal" data-message="${task.message || 'No message provided'}">
                                <i class="fas fa-envelope"></i>
                            </button>
                        </td>
                        <td>
                            <div class="star-rating" data-rating="${rating}">
                                ${stars}
                            </div>
                            <small class="text-muted d-block">${rating}/10</small>
                        </td>
                    </tr>
                `;
            });
            
            tableBody.innerHTML = html;
        }
        
        // Function to generate star rating HTML
        function generateStars(rating) {
            let stars = '';
            for (let i = 1; i <= 10; i++) {
                if (i <= rating) {
                    stars += '<i class="fas fa-star star active"></i>';
                } else {
                    stars += '<i class="far fa-star star"></i>';
                }
            }
            return stars;
        }
        
        // Message modal functionality
        const messageModal = document.getElementById('messageModal');
        messageModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const message = button.getAttribute('data-message');
            const messageContent = document.getElementById('messageContent');
            messageContent.textContent = message;
        });
        
        // Load reviewed tasks when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadReviewedTasks();
            
            // Refresh data every 30 seconds
            setInterval(loadReviewedTasks, 30000);
        });
    </script>
</body>
</html>