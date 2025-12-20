<?php
function checkUserSession($requiredRole = null) {
    require_once 'session_init.php';
    require_once 'maintenance_check.php';
    
    // Check if session exists
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id'])) {
        redirectToLogin();
    }
    
    // Check maintenance mode (skip for admin users)
    if ($requiredRole !== 1) { // Skip maintenance check for admin users
        checkMaintenance();
    }
    
    // Check session timeout (30 minutes default)
    $timeout = 30 * 60; // 30 minutes in seconds
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
        logout(); // This will redirect to login
    }
    
    // Update last activity time
    $_SESSION['last_activity'] = time();
    
    // Check role if required
    if ($requiredRole !== null && $_SESSION['role_id'] != $requiredRole) {
        redirectToLogin();
    }
    
    $firstName = $_SESSION['first_name'] ?? 'User';
    
    // If first_name looks like an email, use username instead
    if (filter_var($firstName, FILTER_VALIDATE_EMAIL)) {
        $firstName = $_SESSION['username'] ?? 'User';
    }
    
    return [
        'id' => (int)$_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? '',
        'role_id' => (int)$_SESSION['role_id'],
        'first_name' => htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'),
        'last_name' => htmlspecialchars($_SESSION['last_name'] ?? '', ENT_QUOTES, 'UTF-8'),
        'email' => htmlspecialchars($_SESSION['email'] ?? '', ENT_QUOTES, 'UTF-8')
    ];
}

function redirectToLogin() {
    if (!headers_sent()) {
        header("Location: login.php");
    } else {
        echo "<script>window.location.href='login.php';</script>";
    }
    exit;
}

function logout() {
    require_once 'session_init.php';
    
    $_SESSION = array();
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-3600, '/');
    }
    
    setcookie('remembered_username', '', time() - 3600, '/');
    setcookie('remembered_role', '', time() - 3600, '/');
    
    session_destroy();
    
    redirectToLogin();
}
?>