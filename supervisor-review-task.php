<?php
require_once 'session_check.php';
require_once 'connection.php';

// Check if user is logged in and get user data (Supervisor or Admin)
$user = checkUserSession([1, 2]); // Admin or Supervisor role required
$user_id = $user['id'];
$user_full_name = htmlspecialchars($user['first_name'] . ' . ' . $user['last_name']);

// Get task ID from URL parameter
$task_id = isset($_GET['task_id']) ? intval($_GET['task_id']) : 0;

if ($task_id <= 0) {
    header("Location: supervisor-employee-tasks.php");
    exit;
}

// Database connection
Database::setupConnection();
$conn = Database::$connection;

// Fetch task details with employee info and evidence
$stmt = $conn->prepare("SELECT t.id, t.title, t.description, t.status, t.deadline, k.category_key, u.first_name, u.last_name, u.username,
                        (SELECT COUNT(*) FROM task_evidence te WHERE te.task_id = t.id) as evidence_count
                        FROM tasks t 
                        JOIN kpi_categories k ON t.kpi_category_id = k.id 
                        JOIN users u ON t.assigned_by_user_id = u.id
                        WHERE t.id = ? AND t.status = 'approved'");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$taskResult = $stmt->get_result();
$task = $taskResult->fetch_assoc();
$stmt->close();

if (!$task) {
    header("Location: supervisor-employee-tasks.php");
    exit;
}

// Fetch evidence files for this task
$stmt = $conn->prepare("SELECT id, file_name, file_path, uploaded_at FROM task_evidence WHERE task_id = ? ORDER BY uploaded_at ASC");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$evidenceResult = $stmt->get_result();
$evidenceFiles = [];
while ($row = $evidenceResult->fetch_assoc()) {
    $evidenceFiles[] = $row;
}
$stmt->close();

// Check if task has already been reviewed
$stmt = $conn->prepare("SELECT id, rating, comments FROM task_reviews WHERE task_id = ?");
$stmt->bind_param("i", $task_id);
$stmt->execute();
$reviewResult = $stmt->get_result();
$existingReview = $reviewResult->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Task - Supervisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/styles.css" rel="stylesheet">
    <style>
        .star-rating {
            direction: rtl;
            unicode-bidi: bidi-override;
            color: #ddd;
        }
        .star-rating input[type="radio"] {
            display: none;
        }
        .star-rating label {
            display: inline-block;
            padding: 5px;
            cursor: pointer;
            font-size: 2em;
        }
        .star-rating label:before {
            content: "\f005";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
        }
        .star-rating input[type="radio"]:checked ~ label,
        .star-rating input[type="radio"]:checked + label,
        .star-rating label:hover,
        .star-rating label:hover ~ label {
            color: #ffc107;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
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
            <!-- Top Navigation -->
            <nav class="top-nav">
                <div class="nav-left container-fluid" style="display:flex; align-items: center;">
                    <button class="btn btn-link d-md-none" id="mobileSidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h4>Review Task</h4>
                </div>

                <div class="nav-right">
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">7</span>
                    </button>

                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo $user_full_name; ?></p>
                            <p class="user-role"><?php echo $user['role_id'] == 1 ? 'Admin' : 'Supervisor'; ?></p>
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
                                    <i class="fas fa-star text-warning me-2"></i>
                                    Review Task #<?php echo $task['id']; ?>
                                </h5>
                                <a href="supervisor-employee-tasks.php" class="btn btn-secondary">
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
                                            <th>Employee</th>
                                            <td><?php echo htmlspecialchars($task['first_name'] . ' ' . $task['last_name'] . ' (@' . $task['username'] . ')'); ?></td>
                                        </tr>
                                        <tr>
                                            <th>KPI Category</th>
                                            <td><?php echo htmlspecialchars($task['category_key']); ?></td>
                                        </tr>
                                        <tr>
                                            <th>Due Date</th>
                                            <td><?php echo $task['deadline'] ? date('F j, Y', strtotime($task['deadline'])) : 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <th>Status</th>
                                            <td><span class="badge bg-success"><?php echo ucfirst($task['status']); ?></span></td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="col-md-6">
                                    <h6>Task Description</h6>
                                    <div class="border p-3 rounded">
                                        <?php echo nl2br(htmlspecialchars($task['description'])); ?>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6>Evidence Files (<?php echo count($evidenceFiles); ?>)</h6>
                                    <?php if (count($evidenceFiles) > 0): ?>
                                        <div class="row">
                                            <?php foreach ($evidenceFiles as $file): ?>
                                                <div class="col-md-4 mb-3">
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <h6 class="card-title">
                                                                <i class="fas fa-file me-2"></i>
                                                                <?php echo htmlspecialchars($file['file_name']); ?>
                                                            </h6>
                                                            <p class="card-text">
                                                                <small class="text-muted">
                                                                    Uploaded: <?php echo date('M j, Y g:i A', strtotime($file['uploaded_at'])); ?>
                                                                </small>
                                                            </p>
                                                            <a href="<?php echo htmlspecialchars($file['file_path']); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                                                                <i class="fas fa-download me-1"></i>Download
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-circle me-2"></i>
                                            No evidence files have been submitted for this task yet.
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if ($existingReview): ?>
                            <div class="alert alert-info">
                                <h6><i class="fas fa-info-circle me-2"></i>Already Reviewed</h6>
                                <p>This task has already been reviewed:</p>
                                <ul>
                                    <li>Rating: <?php echo $existingReview['rating']; ?>/10 stars</li>
                                    <li>Comments: <?php echo htmlspecialchars($existingReview['comments']); ?></li>
                                </ul>
                            </div>
                            <?php endif; ?>

                            <form id="reviewForm">
                                <input type="hidden" id="taskId" value="<?php echo $task['id']; ?>">
                                
                                <div class="mb-4">
                                    <h6>Rate Performance <span class="text-muted">(1-10 stars)</span></h6>
                                    <div class="star-rating">
                                        <?php for ($i = 10; $i >= 1; $i--): ?>
                                            <input type="radio" id="star<?php echo $i; ?>" name="rating" value="<?php echo $i; ?>" <?php echo ($existingReview && $existingReview['rating'] == $i) ? 'checked' : ''; ?> <?php echo $existingReview ? 'disabled' : ''; ?>>
                                            <label for="star<?php echo $i; ?>"></label>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Review Comments</label>
                                    <textarea class="form-control" id="comments" rows="4" placeholder="Provide detailed feedback on the employee's performance..." <?php echo $existingReview ? 'disabled' : ''; ?>><?php echo $existingReview ? htmlspecialchars($existingReview['comments']) : ''; ?></textarea>
                                </div>
                                
                                <?php if ($task['evidence_count'] > 0): ?>
                                    <?php if (!$existingReview): ?>
                                        <button type="submit" class="btn btn-warning" id="submitBtn">
                                            <i class="fas fa-paper-plane me-1"></i>Submit Review
                                        </button>
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="fas fa-check-circle me-2"></i>This task has already been reviewed.
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>Employee has not submitted evidence for this task yet. Review cannot be submitted until evidence is provided.
                                    </div>
                                <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('reviewForm');
            const submitBtn = document.getElementById('submitBtn');
            
            <?php if (!$existingReview): ?>
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const taskId = document.getElementById('taskId').value;
                const rating = document.querySelector('input[name="rating"]:checked');
                const comments = document.getElementById('comments').value.trim();
                
                // Validate inputs
                if (!rating) {
                    alert('Please select a star rating.');
                    return;
                }
                
                if (!comments) {
                    alert('Please provide review comments.');
                    return;
                }
                
                // Disable submit button during submission
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Submitting...';
                
                try {
                    const formData = new FormData();
                    formData.append('action', 'submit_review');
                    formData.append('task_id', taskId);
                    formData.append('rating', rating.value);
                    formData.append('comments', comments);
                    
                    const response = await fetch('reviews_api.php', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const result = await response.json();
                    
                    if (result.success) {
                        alert(result.message || 'Review submitted successfully!');
                        // Reload the page to show the review
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    } else {
                        alert('Error: ' + (result.message || 'Failed to submit review.'));
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Network error occurred. Please try again.');
                } finally {
                    // Re-enable submit button
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i>Submit Review';
                }
            });
            <?php endif; ?>
        });
    </script>
    
    <script src="script.js"></script>
    
    <?php include 'footer.php'; ?>
</body>

</html>