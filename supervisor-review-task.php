<?php
require_once 'session_check.php';
require_once 'connection.php';

// Check if user is a supervisor
$user = checkUserSession(2); // Supervisor role required

if (isset($_GET['task_id'])) {
    $task_id = (int)$_GET['task_id'];

    // Get task details with all evidence files
    $query = "SELECT 
        t.id AS task_id,
        t.title AS task_title,
        t.description AS task_description,
        t.status,
        t.created_at,
        t.assigned_to_user_id,
        CONCAT(u.first_name, ' ', u.last_name) AS employee_name,
        u.email AS employee_email,
        u.profile_photo,
        r.role_name,
        k.category_key
    FROM tasks t
    LEFT JOIN users u ON t.assigned_to_user_id = u.id
    LEFT JOIN roles r ON u.role_id = r.id
    LEFT JOIN kpi_categories k ON t.kpi_category_id = k.id
    WHERE t.id = ?";

    Database::setupConnection();
    $conn = Database::$connection;
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $task_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $task = $result->fetch_assoc();
        
        // Get all evidence files for this task
        $evidenceQuery = "SELECT id, file_name, file_path, uploaded_at FROM task_evidence WHERE task_id = ? ORDER BY uploaded_at ASC";
        $evidenceStmt = $conn->prepare($evidenceQuery);
        $evidenceStmt->bind_param("i", $task_id);
        $evidenceStmt->execute();
        $evidences = $evidenceStmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $evidenceStmt->close();
        
        // Check if task is ready for review
        if ($task['status'] !== 'approved' || empty($evidences)) {
            echo "<div class='alert alert-warning'>Task is not ready for review. Task must be approved and have evidence submitted.</div>";
            exit;
        }
    } else {
        // Use sample data if no database record
        $task = [
            'task_id' => $task_id,
            'task_title' => 'Sample Task Review',
            'task_description' => 'This is a sample task for review',
            'status' => 'approved',
            'created_at' => date('Y-m-d H:i:s'),
            'employee_name' => 'John Doe',
            'employee_email' => 'john@company.com',
            'profile_photo' => 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg',
            'role_name' => 'Field Officer',
            'category_key' => 'Category A',
            'assigned_to_user_id' => 1
        ];
        $evidences = [
            [
                'id' => 1,
                'file_name' => 'sample_evidence.pdf',
                'file_path' => '/storage/evidence/sample_evidence.pdf',
                'uploaded_at' => date('Y-m-d H:i:s')
            ]
        ];
    }
    $stmt->close();
} else {
    echo "No task selected!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Task - Supervisor</title>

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
                    <span>Field Officer Progress</span>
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
                    <a href="supervisor-employee-tasks.php" class="btn btn-link text-decoration-none">
                        <i class="fas fa-arrow-left me-2"></i>Back To Tasks
                    </a>
                </div>

                <div class="nav-right">
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">7</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name">Michael</p>
                            <p class="user-role">Supervisor</p>
                        </div>
                        <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg" 
                             alt="Profile" class="profile-img" id="profileToggle">
                    </div>
                </div>
            </nav>

            <!-- Content -->
            <div class="content">
                <div class="row">
                    <!-- Task Details -->
                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-file-alt text-primary me-2"></i>
                                Task Details
                            </h5>
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="card-title">Task Info</h6>
                                    <p><strong>Title:</strong> <?php echo htmlspecialchars($task['task_title']); ?></p>
                                    <p><strong>Description:</strong> <?php echo htmlspecialchars($task['task_description'] ?? 'No description'); ?></p>
                                    <p><strong>Category:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($task['category_key']); ?></span></p>
                                    <p><strong>Status:</strong> <span class="badge bg-success"><?php echo ucfirst($task['status']); ?></span></p>
                                    <p><strong>Created:</strong> <?php echo htmlspecialchars($task['created_at']); ?></p>
                                    
                                    <hr>
                                    <h6 class="card-title">Evidence</h6>
                                    <?php if (!empty($evidences)): ?>
                                        <?php foreach ($evidences as $evidence): ?>
                                        <div class="evidence-item mb-2 p-2 border rounded">
                                            <p class="mb-1"><strong><?php echo htmlspecialchars($evidence['file_name']); ?></strong></p>
                                            <p class="mb-2 text-muted small">Submitted: <?php echo htmlspecialchars($evidence['uploaded_at']); ?></p>
                                            <div class="btn-group" role="group">
                                                <a href="view_evidence_file.php?evidence_id=<?php echo $evidence['id']; ?>" 
                                                   class="btn btn-sm btn-primary" target="_blank">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                                <a href="download_evidence.php?evidence_id=<?php echo $evidence['id']; ?>" 
                                                   class="btn btn-sm btn-success">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-muted">No evidence submitted</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Chat Box -->
                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-comments text-info me-2"></i>
                                Communication
                            </h5>
                            <div class="chat-container">
                                <div class="chat-messages" style="height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px;">
                                    <div class="message mb-3">
                                        <div class="message-header">
                                            <strong class="text-primary"><?php echo htmlspecialchars($task['employee_name']); ?></strong>
                                            <small class="text-muted">10:30 AM</small>
                                        </div>
                                        <div class="message-body">
                                            Submitted the task for review.
                                        </div>
                                    </div>
                                </div>
                                <div class="chat-input mt-3">
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="messageInput" placeholder="Type your message to the employee...">
                                        <button class="btn btn-primary" id="sendMessageBtn">
                                            <i class="fas fa-paper-plane"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Field Officer Details -->
                    <div class="col-lg-4 mb-4">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-user text-warning me-2"></i>
                                Field Officer Details
                            </h5>
                            <div class="employee-info text-center">
                                <img src="<?php echo htmlspecialchars($task['profile_photo'] ?? 'https://images.pexels.com/photos/415829/pexels-photo-415829.jpeg'); ?>" 
                                     alt="Field Officer" class="rounded-circle mb-2" style="width: 80px; height: 80px; object-fit: cover;">
                                <h6><?php echo htmlspecialchars($task['employee_name']); ?></h6>
                                <p><strong>Email:</strong> <?php echo htmlspecialchars($task['employee_email']); ?></p>
                                <p><strong>Role:</strong> <?php echo htmlspecialchars($task['role_name']); ?></p>
                                <p><strong>Task:</strong> <?php echo htmlspecialchars($task['task_title']); ?></p>
                                <p><strong>Category:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($task['category_key']); ?></span></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rating Section -->
                <div class="row">
                    <div class="col-12">
                        <div class="dashboard-card">
                            <h5 class="mb-3">
                                <i class="fas fa-star text-warning me-2"></i>
                                Grade & Feedback
                            </h5>
                            <div class="star-rating" data-rating="0">
                                <?php for($i=1; $i<=10; $i++): ?>
                                    <i class="fas fa-star star" data-value="<?php echo $i; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <textarea class="form-control mt-2" rows="3" placeholder="Add feedback message for the field officer..."></textarea>
                            <button class="btn btn-success btn-lg mt-2">
                                <i class="fas fa-paper-plane me-2"></i>Submit Rating
                            </button>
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
        // Star rating functionality
        const starRating = document.querySelector('.star-rating');
        const stars = starRating.querySelectorAll('.star');

        stars.forEach((star, index) => {
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-value'));
                starRating.setAttribute('data-rating', rating);
                stars.forEach((s,i)=> s.style.color = i<rating?'#ffc107':'#ddd');
            });
            star.addEventListener('mouseover', function() {
                const rating = parseInt(this.getAttribute('data-value'));
                stars.forEach((s,i)=> s.style.color = i<rating?'#ffc107':'#ddd');
            });
        });
        starRating.addEventListener('mouseleave', function() {
            const rating = parseInt(starRating.getAttribute('data-rating'));
            stars.forEach((s,i)=> s.style.color = i<rating?'#ffc107':'#ddd');
        });
        
        // Submit rating functionality
        document.querySelector('.btn-success.btn-lg.mt-2').addEventListener('click', async function() {
            const rating = parseInt(starRating.getAttribute('data-rating')) || 0;
            const comment = document.querySelector('.star-rating + textarea').value;
            const taskId = <?php echo $task_id; ?>;
            
            if (rating === 0) {
                alert('Please select a rating (1-10).');
                return;
            }
            
            if (!comment.trim()) {
                alert('Please enter a comment.');
                return;
            }
            
            try {
                const response = await fetch('reviews_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        task_id: taskId,
                        rating: rating,
                        comments: comment,
                        reviewer_user_id: <?php echo $user['id']; ?>  // Pass supervisor ID
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Rating and comment submitted successfully!');
                    // Optionally redirect back to tasks
                    // window.location.href = 'supervisor-employee-tasks.php';
                } else {
                    alert('Error: ' + (result.message || 'Failed to submit rating'));
                }
            } catch (error) {
                alert('Error submitting rating: ' + error.message);
            }
        });
        
        // Send message functionality
        document.getElementById('sendMessageBtn').addEventListener('click', sendMessage);
        document.getElementById('messageInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendMessage();
            }
        });
        
        function sendMessage() {
            const messageInput = document.getElementById('messageInput');
            const message = messageInput.value.trim();
            const taskId = <?php echo $task_id; ?>;
            
            if (!message) {
                alert('Please enter a message.');
                return;
            }
            
            // Send message to employee via API
            fetch('send_message_api.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    task_id: taskId,
                    message: message,
                    recipient: 'employee'
                })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    // Add message to chat interface after successful send
                    addMessageToChat('<?php echo addslashes(htmlspecialchars($user['first_name'])); ?>', message, 'supervisor');
                    messageInput.value = '';
                } else {
                    alert('Error sending message: ' + result.message);
                }
            })
            .catch(error => {
                alert('Error sending message: ' + error.message);
            });
        }
        
        function addMessageToChat(sender, message, type) {
            const chatMessages = document.querySelector('.chat-messages');
            const messageDiv = document.createElement('div');
            messageDiv.className = 'message mb-3';
            
            const now = new Date();
            const timeString = now.getHours() + ':' + (now.getMinutes() < 10 ? '0' : '') + now.getMinutes();
            
            messageDiv.innerHTML = `
                <div class="message-header">
                    <strong class="\${type === 'supervisor' ? 'text-primary' : 'text-success'}">\${sender}</strong>
                    <small class="text-muted">\${timeString}</small>
                </div>
                <div class="message-body">\${message}</div>
            `;
            
            chatMessages.appendChild(messageDiv);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    </script>
</body>
</html>
