<?php
/**
 * Edit Diary Entry Page
 * Personal Diary CMS
 */

require_once '../config/config.php';
require_once '../includes/DiaryEntry.php';

// Require login
requireLogin();

$diary = new DiaryEntry();
$user_id = $_SESSION['user_id'];
$entry_id = intval($_GET['id'] ?? 0);

// Get the entry
$entry = $diary->getById($entry_id, $user_id);
if (!$entry) {
    header('Location: dashboard.php?error=entry_not_found');
    exit();
}

$message = '';
$message_type = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please try again.';
        $message_type = 'error';
    } else {
        $title = sanitizeInput($_POST['title'] ?? '');
        $content = sanitizeInput($_POST['content'] ?? '');
        $entry_date = sanitizeInput($_POST['entry_date'] ?? '');

        $result = $diary->update($entry_id, $user_id, $title, $content, $entry_date);
        $message = $result['message'];
        $message_type = $result['success'] ? 'success' : 'error';
        
        if ($result['success']) {
            // Update the entry data for display
            $entry['title'] = $title;
            $entry['content'] = $content;
            $entry['entry_date'] = $entry_date;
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
    <title>Edit Entry - <?php echo APP_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="bi bi-journal-text"></i> <?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="bi bi-house"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_entry.php">
                            <i class="bi bi-plus-circle"></i> New Entry
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['first_name']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person"></i> Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php?token=<?php echo $csrf_token; ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil"></i> Edit Diary Entry
                        </h4>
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
                                <label for="title" class="form-label">Entry Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($entry['title']); ?>" 
                                       placeholder="Give your entry a meaningful title..." required>
                            </div>

                            <div class="mb-3">
                                <label for="entry_date" class="form-label">Entry Date</label>
                                <input type="date" class="form-control" id="entry_date" name="entry_date" 
                                       value="<?php echo htmlspecialchars($entry['entry_date']); ?>" required>
                                <div class="form-text">The date this diary entry represents.</div>
                            </div>

                            <div class="mb-4">
                                <label for="content" class="form-label">Content</label>
                                <textarea class="form-control" id="content" name="content" rows="15" 
                                          placeholder="Write your thoughts, experiences, and reflections here..." required><?php echo htmlspecialchars($entry['content']); ?></textarea>
                                <div class="form-text">Express yourself freely - this is your private space.</div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <div>
                                    <a href="dashboard.php" class="btn btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                                    </a>
                                    <a href="view_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-outline-info">
                                        <i class="bi bi-eye"></i> View Entry
                                    </a>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-check-circle"></i> Update Entry
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Entry info -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-info-circle"></i> Entry Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Created:</strong> <?php echo formatDate($entry['created_at'], 'F j, Y g:i A'); ?></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Last Updated:</strong> <?php echo formatDate($entry['updated_at'], 'F j, Y g:i A'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Character count for content
        const contentTextarea = document.getElementById('content');
        const charCountDiv = document.createElement('div');
        charCountDiv.className = 'form-text text-end';
        charCountDiv.id = 'charCount';
        contentTextarea.parentNode.appendChild(charCountDiv);

        function updateCharCount() {
            const count = contentTextarea.value.length;
            charCountDiv.textContent = count + ' characters';
        }

        contentTextarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count

        // Auto-resize textarea
        contentTextarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });

        // Initial resize
        contentTextarea.style.height = 'auto';
        contentTextarea.style.height = contentTextarea.scrollHeight + 'px';

        // Warn about unsaved changes
        let originalContent = contentTextarea.value;
        let originalTitle = document.getElementById('title').value;
        let originalDate = document.getElementById('entry_date').value;

        window.addEventListener('beforeunload', function(e) {
            const currentContent = contentTextarea.value;
            const currentTitle = document.getElementById('title').value;
            const currentDate = document.getElementById('entry_date').value;
            
            if (currentContent !== originalContent || currentTitle !== originalTitle || currentDate !== originalDate) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // Remove warning when form is submitted
        document.querySelector('form').addEventListener('submit', function() {
            window.removeEventListener('beforeunload', arguments.callee);
        });
    </script>
</body>
</html>

