<?php
require_once 'session_init.php';
require_once 'connection.php';

echo "<h2>Password Change Test</h2>";

if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>Please login first</p>";
    echo "<a href='login.php'>Login</a>";
    exit;
}

if ($_POST) {
    $currentPassword = $_POST['current'] ?? '';
    $newPassword = $_POST['new'] ?? '';
    
    if ($currentPassword && $newPassword) {
        try {
            Database::setupConnection();
            
            $stmt = Database::$connection->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();
            
            echo "<p>Current password hash: " . substr($user['password_hash'], 0, 20) . "...</p>";
            
            // Check current password
            $passwordValid = false;
            if (strpos($user['password_hash'], 'PLAIN:') === 0) {
                $storedPassword = substr($user['password_hash'], 6);
                $passwordValid = ($currentPassword === $storedPassword);
                echo "<p>Password type: PLAIN</p>";
            } elseif (strpos($user['password_hash'], '$2y$') === 0) {
                $passwordValid = password_verify($currentPassword, $user['password_hash']);
                echo "<p>Password type: Bcrypt</p>";
            } else {
                $passwordValid = ($currentPassword === $user['password_hash']);
                echo "<p>Password type: Legacy plain</p>";
            }
            
            if ($passwordValid) {
                echo "<p style='color: green;'>✓ Current password correct</p>";
                
                // Always hash new passwords securely
                $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                $updateStmt = Database::$connection->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $updateStmt->bind_param("si", $newPasswordHash, $_SESSION['user_id']);
                
                if ($updateStmt->execute()) {
                    echo "<p style='color: green;'>✓ Password changed successfully!</p>";
                } else {
                    echo "<p style='color: red;'>✗ Failed to update password</p>";
                }
                $updateStmt->close();
            } else {
                echo "<p style='color: red;'>✗ Current password incorrect</p>";
            }
            
        } catch (Exception $e) {
            echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
        }
    }
}
?>
<form method="POST">
    <p>User ID: <?php echo $_SESSION['user_id']; ?></p>
    <p>Current Password: <input type="password" name="current" required></p>
    <p>New Password: <input type="password" name="new" required></p>
    <p><button type="submit">Test Password Change</button></p>
</form>

<p><a href="profile.php">Go to Profile Page</a></p>