<?php
require_once 'session_check.php';
require_once 'connection.php';

$user = checkUserSession(2); // Supervisor role
$user_id = $user['id'];

// Get user details with role
Database::setupConnection();
$stmt = Database::$connection->prepare("SELECT u.*, r.role_name FROM users u INNER JOIN roles r ON u.role_id = r.id WHERE u.id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_rs = $stmt->get_result();

if ($user_rs->num_rows == 0) {
    die("User not found!");
}

$user = $user_rs->fetch_assoc();

$message = "";

// Handle password change
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $currentPassword = $_POST["currentPassword"] ?? '';
    $newPassword = $_POST["newPassword"] ?? '';

    if (!empty($currentPassword) && !empty($newPassword)) {

        // Verify old password
        if (password_verify($currentPassword, $user["password_hash"])) {

            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);

            Database::iud("UPDATE users SET password_hash='$newHash', updated_at=NOW() WHERE id='$user_id'");

            $message = '<div class="alert alert-success">✅ Password changed successfully!</div>';

        } else {
            $message = '<div class="alert alert-danger">❌ Current password is incorrect.</div>';
        }

    } else {
        $message = '<div class="alert alert-warning">⚠️ Please fill both fields.</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Supervisor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="/styles.css" rel="stylesheet">
</head>
<body>
<div class="dashboard-container">
    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="logo">
                <i class="fas fa-user-shield me-2"></i>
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
                <h4>My Profile</h4>
            </div>
            <div class="nav-right">
                <button class="nav-notification">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">7</span>
                </button>
                <button class="support-btn btn btn-outline-primary ms-2">
                    <i class="fas fa-headset"></i>
                    <span class="d-none d-md-inline ms-1">Support</span>
                </button>
                <div class="user-profile">
                    <div class="user-info">
                        <p class="user-name"><?php echo htmlspecialchars($user['first_name']); ?></p>
                        <p class="user-role">Supervisor</p>
                    </div>
                    <img src="https://images.pexels.com/photos/927022/pexels-photo-927022.jpeg?auto=compress&cs=tinysrgb&w=100&h=100&dpr=1"
                        alt="Profile" class="profile-img" id="profileToggle">
                    <div class="profile-dropdown" id="profileDropdown">
                        <a href="supervisor-profile.php" class="active">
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
        <div class="content container mt-5">
        <?= $message; ?>

        <div class="dashboard-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="mb-0">
                    <i class="fas fa-user text-primary me-2"></i>My Profile
                </h3>
                <a href="supervisor-dashboard.php" class="btn btn-outline-primary profile-back-button">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            <div class="text-center mb-4">
                <?php $profileImage = !empty($user['profile_image']) ? $user['profile_image'] : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png'; ?>
                <img src="<?= htmlspecialchars($profileImage); ?>" 
                     alt="Profile" class="rounded-circle mb-3" 
                     style="width: 120px; height: 120px; object-fit: cover;">
                <h5><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h5>
                <div class="user-details">
                    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']); ?></p>
                    <p><strong>Role:</strong> Supervisor</p>
                    <p><strong>User ID:</strong> <?= htmlspecialchars($user['id']); ?></p>
                </div>
            </div>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['first_name']); ?>" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['last_name']); ?>" disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">NIC</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['nic']); ?>" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['email']); ?>" disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Ministry</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['ministry']); ?>" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['department']); ?>" disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">WhatsApp Number</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['whatsapp_number']); ?>" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Other Number</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['other_number']); ?>" disabled>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['role_name']); ?>" disabled>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <input type="text" class="form-control" value="<?= $user['status_id'] == 1 ? 'Active' : 'Inactive'; ?>" disabled>
                    </div>
                </div>

                <hr class="my-4">
                <h5 class="mb-3"><i class="fas fa-key text-warning me-2"></i>Change Password</h5>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="currentPassword" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="newPassword" class="form-control">
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

<?php include 'footer.php'; ?>
</body>
</html>
