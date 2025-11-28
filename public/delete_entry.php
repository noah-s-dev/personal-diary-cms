<?php
/**
 * Delete Diary Entry Script
 * Personal Diary CMS
 */

require_once '../config/config.php';
require_once '../includes/DiaryEntry.php';

// Require login
requireLogin();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit();
}

// Verify CSRF token
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    header('Location: dashboard.php?error=invalid_request');
    exit();
}

$diary = new DiaryEntry();
$user_id = $_SESSION['user_id'];
$entry_id = intval($_POST['entry_id'] ?? 0);

// Attempt to delete the entry
$result = $diary->delete($entry_id, $user_id);

if ($result['success']) {
    header('Location: dashboard.php?success=entry_deleted');
} else {
    header('Location: dashboard.php?error=delete_failed');
}
exit();
?>

