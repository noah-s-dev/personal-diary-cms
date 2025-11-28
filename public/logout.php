<?php
/**
 * User Logout Script
 * Personal Diary CMS
 */

require_once '../config/config.php';

// Verify CSRF token for logout (if provided)
if (isset($_GET['token']) && !verifyCSRFToken($_GET['token'])) {
    header('Location: login.php?error=invalid_token');
    exit();
}

// Clear all session variables
session_unset();

// Destroy the session
session_destroy();

// Redirect to login page with logout message
header('Location: login.php?logout=1');
exit();
?>
