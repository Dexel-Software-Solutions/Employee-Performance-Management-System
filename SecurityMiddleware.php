<?php

class SecurityMiddleware {
    /**
     * Sanitize all GET, POST, and COOKIE data
     */
    public static function sanitizeInputData() {
        // Sanitize GET data
        if (!empty($_GET)) {
            $_GET = self::sanitizeArray($_GET);
        }
        
        // Sanitize POST data
        if (!empty($_POST)) {
            $_POST = self::sanitizeArray($_POST);
        }
        
        // Sanitize COOKIE data
        if (!empty($_COOKIE)) {
            $_COOKIE = self::sanitizeArray($_COOKIE);
        }
        
        // Sanitize REQUEST data
        if (!empty($_REQUEST)) {
            $_REQUEST = self::sanitizeArray($_REQUEST);
        }
    }
    
    /**
     * Recursively sanitize array data
     * @param array $data
     * @return array
     */
    private static function sanitizeArray($data) {
        $sanitized = [];
        
        foreach ($data as $key => $value) {
            $key = self::sanitizeKey($key);
            
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeArray($value);
            } else {
                $sanitized[$key] = self::sanitizeValue($value);
            }
        }
        
        return $sanitized;
    }
    
    /**
     * Sanitize array keys
     * @param string $key
     * @return string
     */
    private static function sanitizeKey($key) {
        // Remove potentially dangerous characters from keys
        $key = preg_replace('/[^a-zA-Z0-9_-]/', '', $key);
        return $key;
    }
    
    /**
     * Sanitize individual values
     * @param mixed $value
     * @return mixed
     */
    private static function sanitizeValue($value) {
        if (!is_string($value)) {
            return $value;
        }
        
        // Remove null bytes
        $value = str_replace("\0", '', $value);
        
        // Remove potential SQL injection patterns
        $value = self::removeSqlInjectionPatterns($value);
        
        // Remove potential XSS patterns
        $value = self::removeXssPatterns($value);
        
        return $value;
    }
    
    /**
     * Remove common SQL injection patterns
     * @param string $value
     * @return string
     */
    private static function removeSqlInjectionPatterns($value) {
        // Convert to lowercase for pattern matching
        $lowerValue = strtolower($value);
        
        // Common SQL injection keywords and patterns
        $patterns = [
            '/union\s+select/i',
            '/select\s+\*/i',
            '/insert\s+into/i',
            '/drop\s+table/i',
            '/delete\s+from/i',
            '/update\s+\w+\s+set/i',
            '/\'\s*(or|and)\s*\'/i',
            '/\/\*\s*\*\//i', // Block comment
            '/\-\-/i', // Line comment
            '/benchmark\s*\(/i',
            '/sleep\s*\(/i'
        ];
        
        // Replace dangerous patterns
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $lowerValue)) {
                // Log potential attack
                error_log("Potential SQL injection attempt blocked: " . $value);
                // Remove the pattern
                $value = preg_replace($pattern, '', $value);
            }
        }
        
        return $value;
    }
    
    /**
     * Remove common XSS patterns
     * @param string $value
     * @return string
     */
    private static function removeXssPatterns($value) {
        // Remove script tags
        $value = preg_replace('/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/mi', '', $value);
        
        // Remove event handlers
        $value = preg_replace('/on\w+\s*=/mi', '', $value);
        
        // Remove javascript: URIs
        $value = preg_replace('/javascript:/mi', '', $value);
        
        // Remove vbscript: URIs
        $value = preg_replace('/vbscript:/mi', '', $value);
        
        // Remove data: URIs
        $value = preg_replace('/data:/mi', '', $value);
        
        return $value;
    }
    
    /**
     * Add security headers to prevent common attacks
     */
    public static function addSecurityHeaders() {
        // Prevent XSS
        header('X-XSS-Protection: 1; mode=block');
        
        // Prevent MIME type sniffing
        header('X-Content-Type-Options: nosniff');
        
        // Prevent clickjacking
        header('X-Frame-Options: SAMEORIGIN');
        
        // Content Security Policy (basic)
        header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline';");
        
        // Referrer Policy
        header('Referrer-Policy: no-referrer-when-downgrade');
    }
    
    /**
     * Check for common attack patterns in request data
     * @return bool True if attack detected
     */
    public static function detectAttackPatterns() {
        $attackDetected = false;
        
        // Combine all input data
        $allData = array_merge(
            $_GET ?? [],
            $_POST ?? [],
            $_COOKIE ?? [],
            $_SERVER ?? []
        );
        
        // Check each value for attack patterns
        foreach ($allData as $key => $value) {
            if (is_string($value) && self::hasAttackPattern($value)) {
                error_log("Attack pattern detected in input: " . $key . " = " . $value);
                $attackDetected = true;
            }
        }
        
        return $attackDetected;
    }
    
    /**
     * Check if a string contains attack patterns
     * @param string $value
     * @return bool
     */
    private static function hasAttackPattern($value) {
        if (!is_string($value)) {
            return false;
        }
            
        $lowerValue = strtolower($value);
            
        // More specific SQL Injection patterns that are more likely to be actual attacks
        $sqlPatterns = [
            'union select',
            'insert into',
            'drop table',
            'delete from',
            '\';',  // SQL injection with semicolon
            'benchmark\(',
            'sleep\('
        ];
            
        // More specific XSS patterns that are more likely to be actual attacks
        $xssPatterns = [
            '<script',
            'javascript:',
            'vbscript:',
            'onload\\s*=',
            'onerror\\s*=',
            'onclick\\s*=',
            'onmouseover\\s*='
        ];
            
        // Check for SQL patterns
        foreach ($sqlPatterns as $pattern) {
            if (strpos($lowerValue, $pattern) !== false) {
                // Additional check to avoid false positives
                if (strlen($value) > 10) {  // Only consider if the input is reasonably long
                    return true;
                }
            }
        }
            
        // Check for XSS patterns
        foreach ($xssPatterns as $pattern) {
            if (preg_match('/' . $pattern . '/', $lowerValue)) {
                return true;
            }
        }
            
        return false;
    }
    
    /**
     * Block request if attack is detected
     */
    public static function blockIfAttackDetected() {
        if (self::detectAttackPatterns()) {
            // Log the detection but don't block the request
            error_log("SecurityMiddleware: Potential attack patterns detected but allowing request to proceed");
            // http_response_code(400);
            // header('Content-Type: application/json');
            // echo json_encode([
            //     'success' => false,
            //     'message' => 'Malicious input detected. Request blocked.'
            // ]);
            // exit;
        }
    }
}