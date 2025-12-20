<?php
/**
 * Input validation and sanitization utilities
 * Uses the InputValidator class for comprehensive protection
 */

require_once 'InputValidator.php';

/**
 * Sanitize user input to prevent XSS
 * @param string $input
 * @return string
 */
function sanitizeInput($input) {
    return InputValidator::sanitizeString($input);
}

/**
 * Validate and sanitize email
 * @param string $email
 * @return string|false
 */
function validateEmail($email) {
    $result = InputValidator::sanitizeEmail($email);
    return $result ? $result : false;
}

/**
 * Validate and sanitize integer
 * @param mixed $input
 * @return int|false
 */
function validateInteger($input) {
    $result = InputValidator::sanitizeInteger($input);
    return $result !== null ? $result : false;
}

/**
 * Validate and sanitize string with length constraints
 * @param string $input
 * @param int $minLength
 * @param int $maxLength
 * @return string|false
 */
function validateString($input, $minLength = 1, $maxLength = 255) {
    $result = InputValidator::sanitizeString($input, $maxLength);
    if ($result === null) return false;
    
    $length = strlen($result);
    if ($length < $minLength) return false;
    
    return $result;
}

/**
 * Validate date format
 * @param string $date
 * @param string $format
 * @return string|false
 */
function validateDate($date, $format = 'Y-m-d') {
    $result = InputValidator::sanitizeDate($date, $format);
    return $result ? $result : false;
}

/**
 * Validate time format
 * @param string $time
 * @param string $format
 * @return string|false
 */
function validateTime($time, $format = 'H:i') {
    // Using date validation for time as well
    $result = InputValidator::sanitizeDate($time, $format);
    return $result ? $result : false;
}

/**
 * Validate form data using comprehensive rules
 * @param array $data
 * @param array $rules
 * @return array
 */
function validateFormData($data, $rules) {
    return InputValidator::validateForm($data, $rules);
}
?>