<?php
require "connection.php";
Database::setupConnection();
$conn = Database::$connection;

// Get task_id from URL
$task_id = intval($_GET['task_id'] ?? 0);
$taskName = '';

if ($task_id > 0) {
    $stmt = $conn->prepare("SELECT title FROM tasks WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    $stmt->bind_result($title);
    if ($stmt->fetch()) {
        $taskName = htmlspecialchars($title);
    }
    $stmt->close();
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Evidence - Employee</title>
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
                <li><a href="employee-tasks.hphp" class="active">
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
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="dashboard-card">
                            <h3 class="mb-4">
                                <i class="fas fa-upload text-primary me-2"></i>
                                Submit Evidence
                            </h3>

                            <div class="card mb-4">
                                <div class="card-body">
                                    <form id="evidenceForm" enctype="multipart/form-data">
                                        <div class="mb-4">
                                            <label class="form-label">Task Name</label>
                                            <input type="text" class="form-control" value="<?= $taskName ?>" readonly>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label">Upload proof documents (PNG, JPG, PDF etc.)</label>
                                            <div class="upload-area border border-dashed border-2 rounded p-4 text-center">
                                                <div class="upload-icon mb-3">
                                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted"></i>
                                                </div>
                                                <p class="mb-3">Drag and drop files here or click to browse</p>
                                                <input type="file" class="form-control d-none" id="fileInput" multiple accept=".png,.jpg,.jpeg,.pdf,.doc,.docx">
                                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('fileInput').click()">
                                                    <i class="fas fa-plus me-2"></i>Select Files
                                                </button>
                                            </div>
                                        </div>

                                        <div class="uploaded-files" id="uploadedFiles">
                                            <!-- Uploaded files will appear here -->
                                        </div>

                                        <div class="text-center">
                                            <button type="submit" class="btn btn-success btn-lg px-5">
                                                <i class="fas fa-paper-plane me-2"></i>Submit Evidence
                                            </button>
                                        </div>
                                    </form>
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
    <script src="employee-submit-evidence.js"></script>

    <script>
        // File upload functionality
        const fileInput = document.getElementById('fileInput');
        const uploadedFiles = document.getElementById('uploadedFiles');
        const uploadArea = document.querySelector('.upload-area');

        fileInput.addEventListener('change', handleFileSelect);

        // Drag and drop functionality
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('border-primary');
        });

        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('border-primary');
        });

        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('border-primary');
            const files = e.dataTransfer.files;
            displayFiles(files);
        });

        function handleFileSelect(e) {
            const files = e.target.files;
            displayFiles(files);
        }

        function displayFiles(files) {
            uploadedFiles.innerHTML = '';

            Array.from(files).forEach((file, index) => {
                const fileItem = document.createElement('div');
                fileItem.className = 'card mb-2';
                fileItem.innerHTML = `
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-file me-2"></i>
                                <span>${file.name}</span>
                                <small class="text-muted ms-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFile(${index})">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                `;
                uploadedFiles.appendChild(fileItem);
            });
        }

        function removeFile(index) {
            // Remove file logic would go here
            const fileItems = uploadedFiles.querySelectorAll('.card');
            if (fileItems[index]) {
                fileItems[index].remove();
            }
        }
    </script>
</body>

</html>