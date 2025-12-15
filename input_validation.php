<?php
/**
 * Input validation and sanitization utilities
 */

/**
 * Sanitize user input to prevent XSS
 * @param string $input
 * @return string
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate and sanitize email
 * @param string $email
 * @return string|false
 */
function validateEmail($email) {
    $email = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : false;
}

/**
 * Validate and sanitize integer
 * @param mixed $input
 * @return int|false
 */
function validateInteger($input) {
    return filter_var($input, FILTER_VALIDATE_INT);
}

/**
 * Validate and sanitize string with length constraints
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
?>