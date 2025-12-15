<?php
/**
 * Authentication and utility functions for the application
 */

/**
 * Read JSON input from request body
 * @return array
 */
function readJsonInput() {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (strpos($contentType, 'application/json') !== false) {
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        return is_array($data) ? $data : [];
    }
    return $_POST ?: [];
}

/**
 * Send JSON response with optional HTTP status code
 * @param array $data
 * @param int $statusCode
 */
function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Send successful JSON response with data
 * @param array $data
 */
function jsonOk($data = []) {
    sendJsonResponse(['success' => true] + $data);
}

/**
 * Require authenticated user with optional role check
 * @param int|null $requiredRole
 * @return array User data
 */
function requireAuth($requiredRole = null) {
    require_once 'session_check.php';
    return checkUserSession($requiredRole);
}

/**
 * Validate and sanitize email address
 * @param string $email
 * @return string|false
 */
function validateEmail($email) {
    $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

/**
 * Validate and sanitize string input
 * @param string $input
 * @param int $minLength
 * @param int $maxLength
 * @return string|false
 */
function validateString($input, $minLength = 1, $maxLength = 255) {
    $input = trim($input);
    $length = strlen($input);
    
    if ($length < $minLength || $length > $maxLength) {
        return false;
    }
    
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate and sanitize integer input
 * @param mixed $input
 * @return int|false
 */
function validateInteger($input) {
    return filter_var($input, FILTER_VALIDATE_INT);
}

/**
 * Validate date format
 * @param string $date
 * @param string $format
 * @return string|false
 */
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date ? $date : false;
}

/**
 * Validate time format
 * @param string $time
 * @param string $format
 * @return string|false
 */
function validateTime($time, $format = 'H:i') {
    $d = DateTime::createFromFormat($format, $time);
    return $d && $d->format($format) === $time ? $time : false;
}

/**
 * Hash password securely
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password against hash
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Log security events
 * @param string $event
 * @param string $details
 */
function logSecurityEvent($event, $details = '') {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $logFile = $logDir . '/security.log';
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    $logEntry = "[$timestamp] [$ip] [$userAgent] $event: $details\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Sanitize output to prevent XSS
 * @param string $input
 * @return string
 */
function sanitizeOutput($input) {
    return htmlspecialchars($input, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Generate CSRF token
 * @return string
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 * @param string $token
 * @return bool
 */
function validateCsrfToken($token) {
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}
?>