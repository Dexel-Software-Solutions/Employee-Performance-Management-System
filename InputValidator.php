<?php

class InputValidator {
    /**
     * Sanitize and validate string input
     * @param string $input
     * @param int $maxLength
     * @return string|null
     */
    public static function sanitizeString($input, $maxLength = 255) {
        if (!is_string($input)) {
            return null;
        }
        
        // Remove whitespace
        $input = trim($input);
        
        // Check length
        if (strlen($input) > $maxLength) {
            return null;
        }
        
        // Remove HTML tags and special characters that could be used for XSS
        $input = strip_tags($input);
        
        // Encode HTML entities
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        
        return $input;
    }
    
    /**
     * Validate and sanitize email
     * @param string $email
     * @return string|null
     */
    public static function sanitizeEmail($email) {
        if (!is_string($email)) {
            return null;
        }
        
        $email = trim($email);
        
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return strtolower($email);
        }
        
        return null;
    }
    
    /**
     * Validate integer input
     * @param mixed $input
     * @param int $min
     * @param int $max
     * @return int|null
     */
    public static function sanitizeInteger($input, $min = null, $max = null) {
        // Handle boolean values
        if (is_bool($input)) {
            $input = $input ? 1 : 0;
        }
        
        if (!is_numeric($input)) {
            return null;
        }
        
        $int = intval($input);
        
        if ($min !== null && $int < $min) {
            return null;
        }
        
        if ($max !== null && $int > $max) {
            return null;
        }
        
        return $int;
    }
    
    /**
     * Sanitize text input (for longer text fields)
     * @param string $input
     * @param int $maxLength
     * @return string|null
     */
    public static function sanitizeText($input, $maxLength = 5000) {
        if (!is_string($input)) {
            return null;
        }
        
        // Remove whitespace
        $input = trim($input);
        
        // Check length
        if (strlen($input) > $maxLength) {
            return null;
        }
        
        // Remove potentially dangerous HTML tags but allow some formatting
        $allowedTags = '<p><br><strong><em><u><ol><ul><li>';
        $input = strip_tags($input, $allowedTags);
        
        // Prevent script tags and other dangerous content
        $input = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi', '', $input);
        $input = preg_replace('/on\w+\s*=/mi', '', $input);
        
        return $input;
    }
    
    /**
     * Validate and sanitize date
     * @param string $date
     * @param string $format
     * @return string|null
     */
    public static function sanitizeDate($date, $format = 'Y-m-d') {
        if (!is_string($date)) {
            return null;
        }
        
        $date = trim($date);
        $d = DateTime::createFromFormat($format, $date);
        
        if ($d && $d->format($format) === $date) {
            return $date;
        }
        
        return null;
    }
    
    /**
     * Sanitize username
     * @param string $username
     * @return string|null
     */
    public static function sanitizeUsername($username) {
        if (!is_string($username)) {
            return null;
        }
        
        $username = trim($username);
        
        // Check length (typically 3-50 characters)
        if (strlen($username) < 3 || strlen($username) > 50) {
            return null;
        }
        
        // Allow only alphanumeric characters, underscore, and hyphen
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $username)) {
            return null;
        }
        
        return $username;
    }
    
    /**
     * Sanitize password (just validate, don't return the password)
     * @param string $password
     * @return bool
     */
    public static function validatePassword($password) {
        if (!is_string($password)) {
            return false;
        }
        
        // Check minimum length
        if (strlen($password) < 6) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Prevent SQL injection by escaping special characters
     * @param string $input
     * @return string
     */
    public static function escapeSql($input) {
        // This is a fallback - prepared statements should be used instead
        if (Database::$connection) {
            return Database::$connection->real_escape_string($input);
        }
        
        // If no database connection, use basic escaping
        return addslashes($input);
    }
    
    /**
     * Comprehensive input validation for forms
     * @param array $data
     * @param array $rules
     * @return array
     */
    public static function validateForm($data, $rules) {
        $errors = [];
        $sanitized = [];
        
        foreach ($rules as $field => $rule) {
            $value = isset($data[$field]) ? $data[$field] : null;
            
            // Required field check
            if (isset($rule['required']) && $rule['required'] && ($value === null || $value === '')) {
                $errors[$field] = isset($rule['label']) ? $rule['label'] . ' is required' : 'Field is required';
                continue;
            }
            
            // Skip validation for empty optional fields
            if ($value === null || $value === '') {
                $sanitized[$field] = null;
                continue;
            }
            
            // Apply specific validation based on type
            switch ($rule['type']) {
                case 'string':
                    $maxLength = $rule['max_length'] ?? 255;
                    $result = self::sanitizeString($value, $maxLength);
                    if ($result === null) {
                        $errors[$field] = isset($rule['label']) ? $rule['label'] . ' contains invalid characters' : 'Invalid input';
                    } else {
                        $sanitized[$field] = $result;
                    }
                    break;
                    
                case 'email':
                    $result = self::sanitizeEmail($value);
                    if ($result === null) {
                        $errors[$field] = isset($rule['label']) ? $rule['label'] . ' is not valid' : 'Invalid email';
                    } else {
                        $sanitized[$field] = $result;
                    }
                    break;
                    
                case 'integer':
                    $min = $rule['min'] ?? null;
                    $max = $rule['max'] ?? null;
                    $result = self::sanitizeInteger($value, $min, $max);
                    if ($result === null) {
                        $errors[$field] = isset($rule['label']) ? $rule['label'] . ' is not valid' : 'Invalid number';
                    } else {
                        $sanitized[$field] = $result;
                    }
                    break;
                    
                case 'text':
                    $maxLength = $rule['max_length'] ?? 5000;
                    $result = self::sanitizeText($value, $maxLength);
                    if ($result === null) {
                        $errors[$field] = isset($rule['label']) ? $rule['label'] . ' contains invalid characters' : 'Invalid input';
                    } else {
                        $sanitized[$field] = $result;
                    }
                    break;
                    
                case 'date':
                    $format = $rule['format'] ?? 'Y-m-d';
                    $result = self::sanitizeDate($value, $format);
                    if ($result === null) {
                        $errors[$field] = isset($rule['label']) ? $rule['label'] . ' is not valid' : 'Invalid date';
                    } else {
                        $sanitized[$field] = $result;
                    }
                    break;
                    
                case 'username':
                    $result = self::sanitizeUsername($value);
                    if ($result === null) {
                        $errors[$field] = isset($rule['label']) ? $rule['label'] . ' is not valid' : 'Invalid username';
                    } else {
                        $sanitized[$field] = $result;
                    }
                    break;
                    
                default:
                    // For unknown types, just sanitize as string
                    $maxLength = $rule['max_length'] ?? 255;
                    $result = self::sanitizeString($value, $maxLength);
                    if ($result === null) {
                        $errors[$field] = 'Invalid input';
                    } else {
                        $sanitized[$field] = $result;
                    }
                    break;
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'data' => $sanitized
        ];
    }
}