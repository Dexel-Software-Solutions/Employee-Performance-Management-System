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
                                    <tbody>
                                        <tr>
                                            <td>001</td>
                                            <td>Website Redesign</td>
                                            <td><span class="badge bg-primary">A</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#messageModal" data-message="Great work on the website redesign! The new layout is very user-friendly.">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="star-rating" data-rating="8">
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="far fa-star star"></i>
                                                    <i class="far fa-star star"></i>
                                                </div>
                                                <small class="text-muted d-block">8/10</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>002</td>
                                            <td>Training Workshop</td>
                                            <td><span class="badge bg-warning">D</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#messageModal" data-message="Excellent presentation skills demonstrated during the workshop. Keep up the good work!">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="star-rating" data-rating="9">
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="far fa-star star"></i>
                                                </div>
                                                <small class="text-muted d-block">9/10</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>003</td>
                                            <td>System Documentation</td>
                                            <td><span class="badge bg-success">B</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#messageModal" data-message="Documentation is comprehensive and well-structured. Minor formatting improvements needed.">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="star-rating" data-rating="7">
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="far fa-star star"></i>
                                                    <i class="far fa-star star"></i>
                                                    <i class="far fa-star star"></i>
                                                </div>
                                                <small class="text-muted d-block">7/10</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>004</td>
                                            <td>Quality Assurance Testing</td>
                                            <td><span class="badge bg-info">C</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#messageModal" data-message="Thorough testing completed. All critical bugs identified and documented properly.">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="star-rating" data-rating="10">
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                </div>
                                                <small class="text-muted d-block">10/10</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>005</td>
                                            <td>Monthly Report</td>
                                            <td><span class="badge bg-primary">A</span></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#messageModal" data-message="Report is detailed and informative. Good analysis of monthly metrics.">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <div class="star-rating" data-rating="8">
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="fas fa-star star active"></i>
                                                    <i class="far fa-star star"></i>
                                                    <i class="far fa-star star"></i>
                                                </div>
                                                <small class="text-muted d-block">8/10</small>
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
        // Message modal functionality
        const messageModal = document.getElementById('messageModal');
        messageModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const message = button.getAttribute('data-message');
            const messageContent = document.getElementById('messageContent');
            messageContent.textContent = message;
        });
    </script>
</body>
</html>