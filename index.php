<?php
/**
 * Personal Diary CMS - Root Entry Point
 * This file checks system readiness and redirects accordingly
 */

// Check if database is set up
function isDatabaseReady() {
    try {
        $db = new PDO("mysql:host=localhost", "root", "");
        $stmt = $db->query("SHOW DATABASES LIKE 'personal_diary_cms'");
        return $stmt->rowCount() > 0;
    } catch (Exception $e) {
        return false;
    }
}

// Check if config files exist
function isConfigReady() {
    return file_exists('config/config.php') && file_exists('config/database.php');
}

// If everything is ready, redirect to the application
if (isConfigReady() && isDatabaseReady()) {
    if (!headers_sent()) {
        header("Location: public/");
        exit();
    } else {
        echo '<script>window.location.href = "public/";</script>';
        echo '<meta http-equiv="refresh" content="0;url=public/">';
        echo '<p>Redirecting to <a href="public/">Personal Diary CMS</a>...</p>';
        exit();
    }
}

// If not ready, show setup page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Diary CMS - Setup Required</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .setup-card { max-width: 800px; margin: 50px auto; }
        .status-item { margin: 10px 0; }
        .status-ok { color: #28a745; }
        .status-error { color: #dc3545; }
        .status-warning { color: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card setup-card shadow">
            <div class="card-header bg-primary text-white">
                <h1 class="h3 mb-0">
                    <i class="bi bi-journal-text"></i> Personal Diary CMS Setup
                </h1>
            </div>
            <div class="card-body">
                <h2 class="h4 mb-3">System Status Check</h2>
                
                <div class="status-item">
                    <strong>Configuration Files:</strong>
                    <?php if (isConfigReady()): ?>
                        <span class="status-ok">✓ Ready</span>
                    <?php else: ?>
                        <span class="status-error">✗ Missing</span>
                    <?php endif; ?>
                </div>
                
                <div class="status-item">
                    <strong>Database:</strong>
                    <?php if (isDatabaseReady()): ?>
                        <span class="status-ok">✓ Ready</span>
                    <?php else: ?>
                        <span class="status-warning">⚠ Not Set Up</span>
                    <?php endif; ?>
                </div>
                
                <?php if (!isConfigReady()): ?>
                    <div class="alert alert-danger">
                        <h5>Configuration Issue</h5>
                        <p>Required configuration files are missing. Please ensure the following files exist:</p>
                        <ul>
                            <li><code>config/config.php</code></li>
                            <li><code>config/database.php</code></li>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <?php if (!isDatabaseReady()): ?>
                    <div class="alert alert-warning">
                        <h5>Database Setup Required</h5>
                        <p>Your database needs to be set up before the application can run.</p>
                        <h6>Option 1: Manual Setup</h6>
                        <ol>
                            <li>Open phpMyAdmin or your MySQL client</li>
                            <li>Create a new database named <code>personal_diary_cms</code></li>
                            <li>Import the SQL file: <code>sql/setup.sql</code></li>
                        </ol>
                        <h6>Option 2: Direct SQL Execution</h6>
                        <p>Run the following command in your MySQL client:</p>
                        <pre><code>source C:/xampp/htdocs/personal-diary-cms/sql/setup.sql</code></pre>
                    </div>
                <?php endif; ?>
                
                <?php if (isConfigReady() && isDatabaseReady()): ?>
                    <div class="alert alert-success">
                        <h5>System Ready!</h5>
                        <p>Your Personal Diary CMS is ready to use.</p>
                        <a href="public/" class="btn btn-success">Launch Application</a>
                    </div>
                <?php else: ?>
                    <div class="mt-3">
                        <a href="test.php" class="btn btn-info">Run System Test</a>
                        <a href="public/" class="btn btn-outline-primary">Try Application Anyway</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
