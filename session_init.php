<?php
if (session_status() == PHP_SESSION_NONE) {
    // Load configuration
    require_once 'config.php';
    
    // Set secure session configuration
    ini_set('session.cookie_httponly', SESSION_HTTP_ONLY);
    ini_set('session.use_only_cookies', 1);
    
    // Set secure flag if configured
    if (SESSION_SECURE) {
        ini_set('session.cookie_secure', 1);
    }
    
    session_start();
}
?>