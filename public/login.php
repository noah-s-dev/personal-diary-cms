<?php
/**
 * User Login Page
 * Personal Diary CMS
 */

require_once '../config/config.php';
require_once '../includes/User.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$message = '';
$message_type = '';

// Check for registration success message
if (isset($_GET['registered']) && $_GET['registered'] == '1') {
    $message = 'Registration successful! Please log in with your credentials.';
    $message_type = 'success';
}

// Check for logout message
if (isset($_GET['logout']) && $_GET['logout'] == '1') {
    $message = 'You have been successfully logged out.';
    $message_type = 'success';
}

// Check for error messages
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'login_required':
            $message = 'Please log in to access this page.';
            $message_type = 'warning';
            break;
        case 'invalid_token':
            $message = 'Invalid logout token. Please try again.';
            $message_type = 'error';
            break;
        default:
            $message = 'An error occurred. Please try again.';
            $message_type = 'error';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please try again.';
        $message_type = 'error';
    } else {
        $user = new User();
        
        $username = sanitizeInput($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $result = $user->login($username, $password);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
        
        if ($result['success']) {
            // Redirect to dashboard or stored redirect URL after successful login
            $redirect_url = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
            unset($_SESSION['redirect_after_login']); // Clear the stored URL
            header('Location: ' . $redirect_url);
            exit();
        }
    }
}

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Enhanced Header -->
    <div class="login-header">
        <div class="container text-center">
            <div class="header-content">
                <h1 class="display-4 fw-bold text-white mb-3">
                    <i class="bi bi-journal-text text-warning"></i> <?php echo APP_NAME; ?>
                </h1>
                <p class="lead text-white-50">Your Personal Digital Diary</p>
            </div>
        </div>
    </div>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm mt-5">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">Welcome Back</h4>
                        <p class="mb-0 small">Sign in to <?php echo APP_NAME; ?></p>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">Username or Email</label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember_me" name="remember_me">
                                <label class="form-check-label" for="remember_me">
                                    Remember me
                                </label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Sign In</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <small class="text-muted">
                            Don't have an account? <a href="register.php">Create one here</a>
                        </small>
                    </div>
                </div>
                
                <!-- Back to home link -->
                <div class="text-center mt-4 mb-3">
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Home Page
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

