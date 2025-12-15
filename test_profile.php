<?php
require_once 'session_init.php';
require_once 'connection.php';

echo "<h2>Profile Test</h2>";

// Check session
if (isset($_SESSION['user_id'])) {
    echo "<p style='color: green;'>✓ Session active</p>";
    echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
    echo "<p>Role ID: " . $_SESSION['role_id'] . "</p>";
    echo "<p>Name: " . ($_SESSION['first_name'] ?? 'N/A') . "</p>";
    echo "<p>Email: " . ($_SESSION['email'] ?? 'N/A') . "</p>";
    
    // Test database connection
    try {
        Database::setupConnection();
        $stmt = Database::$connection->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($user = $result->fetch_assoc()) {
            echo "<p style='color: green;'>✓ Database user found</p>";
            echo "<p>DB Name: " . htmlspecialchars($user['first_name']) . "</p>";
            echo "<p>DB Email: " . htmlspecialchars($user['email']) . "</p>";
        } else {
            echo "<p style='color: red;'>✗ User not found in database</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
    }
    
    echo "<br><a href='profile.php'>Go to Profile Page</a>";
} else {
    echo "<p style='color: red;'>✗ No session found</p>";
    echo "<a href='login.php'>Login First</a>";
}
?>