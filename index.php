<?php
require_once 'session_init.php';

// Check if user is already logged in
if (isset($_SESSION['user_id']) && isset($_SESSION['role_id'])) {
    $role_id = (int)$_SESSION['role_id'];
    switch($role_id) {
        case 1: header("Location: admin-dashboard.php"); break;
        case 2: header("Location: supervisor-dashboard.php"); break;
        case 3: header("Location: employee-dashboard.php"); break;
        default: session_destroy(); header("Location: login.php"); break;
    }
} else {
    header("Location: login.php");
}
exit;
?>