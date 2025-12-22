<?php
require_once 'session_check.php';
require_once 'connection.php';

$user = checkUserSession(2); // Supervisor role only

// Fetch support messages
Database::setupConnection();
$mysqli = Database::$connection;

// Get all users who have sent messages to this supervisor or users this supervisor manages
$sql = "SELECT DISTINCT u.username, u.first_name, u.last_name,
               sm.created_at as last_message_time,
               sm.message as last_message,
               SUM(CASE WHEN sm.is_read = 0 AND sm.to_user_id = ? THEN 1 ELSE 0 END) as unread_count
        FROM support_messages sm
        JOIN users u ON u.id = sm.from_user_id
        WHERE sm.to_user_id = ?
        GROUP BY u.username, u.first_name, u.last_name
        ORDER BY sm.created_at DESC";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("ii", $user['id'], $user['id']);
$stmt->execute();
$result = $stmt->get_result();
$usersWithMessages = [];
while ($row = $result->fetch_assoc()) {
    $usersWithMessages[] = $row;
}
$stmt->close();

// Get employees managed by this supervisor
$employeesSql = "SELECT u.id, u.username, u.first_name, u.last_name
                 FROM users u
                 WHERE u.role_id = 3 AND u.status_id = 1
                 ORDER BY u.first_name, u.last_name";

$employeesResult = $mysqli->query($employeesSql);
$employees = [];
while ($row = $employeesResult->fetch_assoc()) {
    $employees[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Support Messages - Supervisor Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/styles.css" rel="stylesheet">
    <style>
        .chat-container {
            display: flex;
            height: calc(100vh - 200px);
            background: #f8f9fa;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .users-list {
            width: 300px;
            background: white;
            border-right: 1px solid #dee2e6;
            overflow-y: auto;
        }
        
        .chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .chat-header {
            padding: 15px;
            background: white;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
        }
        
        .chat-messages {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background: #f0f0f0;
        }
        
        .message {
            margin-bottom: 15px;
            max-width: 80%;
        }
        
        .message.sent {
            margin-left: auto;
        }
        
        .message.received {
            margin-right: auto;
        }
        
        .message-content {
            padding: 10px 15px;
            border-radius: 18px;
            display: inline-block;
        }
        
        .sent .message-content {
            background: #007bff;
            color: white;
        }
        
        .received .message-content {
            background: #e9ecef;
            color: #333;
        }
        
        .message-time {
            font-size: 0.75rem;
            color: #6c757d;
            margin-top: 5px;
        }
        
        .chat-input {
            padding: 15px;
            background: white;
            border-top: 1px solid #dee2e6;
        }
        
        .user-item {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .user-item:hover {
            background: #f8f9fa;
        }
        
        .user-item.active {
            background: #e9f7ff;
        }
        
        .user-name {
            font-weight: 500;
        }
        
        .last-message {
            font-size: 0.85rem;
            color: #6c757d;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .unread-badge {
            background: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.75rem;
        }
        
        .no-messages {
            text-align: center;
            padding: 50px;
            color: #6c757d;
        }
        
        .contact-section {
            border-bottom: 1px solid #dee2e6;
            padding: 10px 15px;
            background: #f8f9fa;
            font-weight: bold;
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
                <li><a href="supervisor-employee-tasks.php">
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
                <li><a href="#" class="active">
                    <i class="fas fa-comments"></i>
                    <span>Support Messages</span>
                    <span class="badge bg-danger ms-2" id="supportMessageBadge">0</span>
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
                    <h4>Support Messages</h4>
                </div>
                <div class="nav-right">
                    <button class="nav-notification">
                        <i class="fas fa-bell"></i>
                        <span class="notification-badge">5</span>
                    </button>
                    <div class="user-profile">
                        <div class="user-info">
                            <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                            <p class="user-role">Supervisor</p>
                        </div>
                        <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1" 
                             alt="Profile" class="profile-img" id="profileToggle">
                        <div class="profile-dropdown" id="profileDropdown">
                            <a href="profile.php">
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
                <div class="chat-container">
                    <!-- Users List -->
                    <div class="users-list">
                        <div class="p-3 border-bottom">
                            <h5>Contacts</h5>
                        </div>
                        
                        <!-- Supervisor Section -->
                        <div class="contact-section">
                            <i class="fas fa-user-tie me-2"></i> Supervisors
                        </div>
                        <div id="supervisorsList">
                            <!-- Supervisor contacts will be loaded here -->
                            <div class="user-item" data-username="admin">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="user-name">System Administrator</div>
                                        <div class="last-message">System messages and support</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Employees Section -->
                        <div class="contact-section">
                            <i class="fas fa-users me-2"></i> My Employees
                        </div>
                        <div id="employeesList">
                            <?php if (empty($employees)): ?>
                                <div class="no-messages">
                                    <p>No employees assigned</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($employees as $employee): ?>
                                    <div class="user-item" data-username="<?php echo htmlspecialchars($employee['username']); ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="user-name"><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?></div>
                                                <div class="last-message">Employee</div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Messages Section -->
                        <div class="contact-section">
                            <i class="fas fa-comments me-2"></i> Messages
                        </div>
                        <div id="usersList">
                            <?php if (empty($usersWithMessages)): ?>
                                <div class="no-messages">
                                    <i class="fas fa-comments fa-2x mb-3"></i>
                                    <p>No support messages yet</p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($usersWithMessages as $msgUser): ?>
                                    <div class="user-item" data-username="<?php echo htmlspecialchars($msgUser['username']); ?>">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="user-name"><?php echo htmlspecialchars($msgUser['first_name'] . ' ' . $msgUser['last_name']); ?></div>
                                                <div class="last-message"><?php echo htmlspecialchars(substr($msgUser['last_message'], 0, 30)) . (strlen($msgUser['last_message']) > 30 ? '...' : ''); ?></div>
                                            </div>
                                            <?php if ($msgUser['unread_count'] > 0): ?>
                                                <span class="unread-badge"><?php echo $msgUser['unread_count']; ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <?php echo date('M j, g:i A', strtotime($msgUser['last_message_time'])); ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Chat Area -->
                    <div class="chat-area">
                        <div class="chat-header">
                            <h5 id="chatUserName">Select a contact to start chatting</h5>
                        </div>
                        <div class="chat-messages" id="chatMessages">
                            <div class="no-messages" id="noChatSelected">
                                <i class="fas fa-comment-alt fa-2x mb-3"></i>
                                <p>Select a contact from the list to view messages</p>
                            </div>
                        </div>
                        <div class="chat-input" id="chatInputSection" style="display: none;">
                            <div class="input-group">
                                <input type="text" class="form-control" id="messageInput" placeholder="Type your message...">
                                <button class="btn btn-primary" id="sendMessageBtn">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Current user data
        window.currentUser = {
            username: '<?php echo addslashes($user['username']); ?>',
            role: 'supervisor',
            user_id: <?php echo $user['id']; ?>
        };
        
        // Selected user for chat
        let selectedUser = null;
        
        // Initialize chat functionality
        document.addEventListener('DOMContentLoaded', function() {
            // User selection
            document.querySelectorAll('.user-item').forEach(item => {
                item.addEventListener('click', function() {
                    // Remove active class from all items
                    document.querySelectorAll('.user-item').forEach(i => i.classList.remove('active'));
                    
                    // Add active class to clicked item
                    this.classList.add('active');
                    
                    // Get username
                    selectedUser = this.getAttribute('data-username');
                    
                    // Update chat header
                    const userName = this.querySelector('.user-name').textContent;
                    document.getElementById('chatUserName').textContent = userName;
                    
                    // Show chat input
                    document.getElementById('chatInputSection').style.display = 'block';
                    document.getElementById('noChatSelected').style.display = 'none';
                    
                    // Load messages
                    loadMessages(selectedUser);
                });
            });
            
            // Send message
            document.getElementById('sendMessageBtn').addEventListener('click', sendMessage);
            document.getElementById('messageInput').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    sendMessage();
                }
            });
            
            // Refresh messages every 5 seconds
            setInterval(refreshMessages, 5000);
        });
        
        // Load messages for selected user
        function loadMessages(username) {
            if (!username) return;
            
            // For supervisors, we need to get messages between the supervisor and the selected user
            fetch(`support_api.php?action=list&username=${encodeURIComponent(username)}&current_user=${encodeURIComponent(window.currentUser.username)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayMessages(data.messages);
                        // Mark messages as read
                        markMessagesAsRead(username);
                    }
                })
                .catch(error => {
                    console.error('Error loading messages:', error);
                });
        }
        
        // Display messages in chat area
        function displayMessages(messages) {
            const chatMessages = document.getElementById('chatMessages');
            chatMessages.innerHTML = '';
            
            if (messages.length === 0) {
                chatMessages.innerHTML = '<div class="no-messages"><p>No messages yet. Start the conversation!</p></div>';
                return;
            }
            
            messages.forEach(msg => {
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${msg.from_username === window.currentUser.username ? 'sent' : 'received'}`;
                
                const time = new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                
                messageDiv.innerHTML = `
                    <div class="message-content">
                        ${escapeHtml(msg.message)}
                    </div>
                    <div class="message-time">${time}</div>
                `;
                
                chatMessages.appendChild(messageDiv);
            });
            
            // Scroll to bottom
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
        
        // Send message
        function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            
            if (!message || !selectedUser) return;
            
            const payload = {
                action: 'send_supervisor',
                from_username: window.currentUser.username,
                to_username: selectedUser,
                message: message
            };
            
            fetch('support_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    input.value = '';
                    loadMessages(selectedUser);
                } else {
                    alert('Failed to send message: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error sending message:', error);
                alert('Failed to send message');
            });
        }
        
        // Mark messages as read
        function markMessagesAsRead(username) {
            fetch('support_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    action: 'mark_read',
                    with_username: username
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update unread badge
                    updateUnreadBadges();
                }
            });
        }
        
        // Refresh messages
        function refreshMessages() {
            if (selectedUser) {
                loadMessages(selectedUser);
            }
            updateUnreadBadges();
        }
        
        // Update unread badges
        function updateUnreadBadges() {
            // This would need to be implemented to show unread message counts
        }
        
        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>