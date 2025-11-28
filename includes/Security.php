<?php
/**
 * Security Helper Class
 * Additional security functions for Personal Diary CMS
 */

class Security {
    
    /**
     * Rate limiting for login attempts
     */
    public static function checkLoginAttempts($identifier) {
        $key = 'login_attempts_' . md5($identifier);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'last_attempt' => 0,
                'locked_until' => 0
            ];
        }
        
        $attempts = $_SESSION[$key];
        
        // Check if still locked
        if ($attempts['locked_until'] > time()) {
            $remaining = $attempts['locked_until'] - time();
            return [
                'allowed' => false,
                'message' => 'Too many failed attempts. Try again in ' . ceil($remaining / 60) . ' minutes.',
                'remaining_time' => $remaining
            ];
        }
        
        // Reset if lockout period has passed
        if ($attempts['locked_until'] > 0 && $attempts['locked_until'] <= time()) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'last_attempt' => 0,
                'locked_until' => 0
            ];
        }
        
        return ['allowed' => true];
    }
    
    /**
     * Record failed login attempt
     */
    public static function recordFailedLogin($identifier) {
        $key = 'login_attempts_' . md5($identifier);
        
        if (!isset($_SESSION[$key])) {
            $_SESSION[$key] = [
                'attempts' => 0,
                'last_attempt' => 0,
                'locked_until' => 0
            ];
        }
        
        $_SESSION[$key]['attempts']++;
        $_SESSION[$key]['last_attempt'] = time();
        
        // Lock account after max attempts
        if ($_SESSION[$key]['attempts'] >= MAX_LOGIN_ATTEMPTS) {
            $_SESSION[$key]['locked_until'] = time() + LOGIN_LOCKOUT_TIME;
        }
    }
    
    /**
     * Clear login attempts on successful login
     */
    public static function clearLoginAttempts($identifier) {
        $key = 'login_attempts_' . md5($identifier);
        unset($_SESSION[$key]);
    }
    
    /**
     * Validate and sanitize file uploads
     */
    public static function validateFileUpload($file) {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['valid' => false, 'message' => 'Invalid file upload'];
        }
        
        // Check for upload errors
        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                return ['valid' => false, 'message' => 'No file was uploaded'];
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['valid' => false, 'message' => 'File is too large'];
            default:
                return ['valid' => false, 'message' => 'Unknown upload error'];
        }
        
        // Check file size
        if ($file['size'] > MAX_FILE_SIZE) {
            return ['valid' => false, 'message' => 'File is too large'];
        }
        
        // Check file type
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif'
        ];
        
        if (!array_key_exists($mimeType, $allowedTypes)) {
            return ['valid' => false, 'message' => 'Invalid file type'];
        }
        
        // Check file extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ALLOWED_FILE_TYPES)) {
            return ['valid' => false, 'message' => 'Invalid file extension'];
        }
        
        return [
            'valid' => true,
            'mime_type' => $mimeType,
            'extension' => $extension,
            'safe_name' => self::generateSafeFilename($file['name'])
        ];
    }
    
    /**
     * Generate safe filename
     */
    public static function generateSafeFilename($originalName) {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $basename = pathinfo($originalName, PATHINFO_FILENAME);
        
        // Remove special characters and spaces
        $basename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $basename);
        $basename = preg_replace('/_+/', '_', $basename);
        $basename = trim($basename, '_');
        
        // Add timestamp to ensure uniqueness
        $timestamp = time();
        $random = bin2hex(random_bytes(4));
        
        return $basename . '_' . $timestamp . '_' . $random . '.' . $extension;
    }
    
    /**
     * Check session timeout
     */
    public static function checkSessionTimeout() {
        if (isset($_SESSION['login_time'])) {
            $sessionAge = time() - $_SESSION['login_time'];
            if ($sessionAge > SESSION_TIMEOUT) {
                session_unset();
                session_destroy();
                return false;
            }
            
            // Update last activity time
            $_SESSION['last_activity'] = time();
        }
        return true;
    }
    
    /**
     * Generate secure password
     */
    public static function generateSecurePassword($length = 12) {
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
        $password = '';
        
        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        
        return $password;
    }
    
    /**
     * Validate password strength
     */
    public static function validatePasswordStrength($password) {
        $errors = [];
        
        if (strlen($password) < PASSWORD_MIN_LENGTH) {
            $errors[] = 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long';
        }
        
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter';
        }
        
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter';
        }
        
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number';
        }
        
        if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            $errors[] = 'Password must contain at least one special character';
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'strength' => self::calculatePasswordStrength($password)
        ];
    }
    
    /**
     * Calculate password strength score
     */
    private static function calculatePasswordStrength($password) {
        $score = 0;
        $length = strlen($password);
        
        // Length score
        if ($length >= 8) $score += 1;
        if ($length >= 12) $score += 1;
        if ($length >= 16) $score += 1;
        
        // Character variety score
        if (preg_match('/[a-z]/', $password)) $score += 1;
        if (preg_match('/[A-Z]/', $password)) $score += 1;
        if (preg_match('/[0-9]/', $password)) $score += 1;
        if (preg_match('/[^a-zA-Z0-9]/', $password)) $score += 1;
        
        // Complexity score
        if (preg_match('/[a-z].*[A-Z]|[A-Z].*[a-z]/', $password)) $score += 1;
        if (preg_match('/[a-zA-Z].*[0-9]|[0-9].*[a-zA-Z]/', $password)) $score += 1;
        
        if ($score <= 3) return 'weak';
        if ($score <= 6) return 'medium';
        return 'strong';
    }
    
    /**
     * Log security events
     */
    public static function logSecurityEvent($event, $details = []) {
        $logEntry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'event' => $event,
            'user_id' => $_SESSION['user_id'] ?? null,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'details' => $details
        ];
        
        // In a production environment, this should write to a secure log file
        error_log('SECURITY EVENT: ' . json_encode($logEntry));
    }
    
    /**
     * Check for suspicious activity
     */
    public static function checkSuspiciousActivity() {
        $suspiciousPatterns = [
            'sql_injection' => '/(\bUNION\b|\bSELECT\b|\bINSERT\b|\bDELETE\b|\bDROP\b)/i',
            'xss_attempt' => '/(<script|javascript:|onload=|onerror=)/i',
            'path_traversal' => '/(\.\.|\/etc\/|\/var\/|\/usr\/)/i'
        ];
        
        $requestData = array_merge($_GET, $_POST, $_COOKIE);
        
        foreach ($requestData as $key => $value) {
            if (is_string($value)) {
                foreach ($suspiciousPatterns as $type => $pattern) {
                    if (preg_match($pattern, $value)) {
                        self::logSecurityEvent('suspicious_activity', [
                            'type' => $type,
                            'parameter' => $key,
                            'value' => $value
                        ]);
                        return true;
                    }
                }
            }
        }
        
        return false;
    }
}
?>

