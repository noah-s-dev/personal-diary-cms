<?php
/**
 * View Diary Entry Page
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

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($entry['title']); ?> - <?php echo APP_NAME; ?></title>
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
                <!-- Entry actions -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <a href="dashboard.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Dashboard
                    </a>
                    <div class="btn-group">
                        <a href="edit_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-outline-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <button type="button" class="btn btn-outline-danger" 
                                onclick="confirmDelete(<?php echo $entry['id']; ?>, '<?php echo htmlspecialchars($entry['title']); ?>')">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                        <button type="button" class="btn btn-outline-info" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    </div>
                </div>

                <!-- Entry content -->
                <article class="card diary-entry">
                    <div class="card-header diary-entry-header">
                        <h1 class="diary-entry-title h3"><?php echo htmlspecialchars($entry['title']); ?></h1>
                        <div class="diary-entry-date">
                            <i class="bi bi-calendar3"></i> <?php echo formatDate($entry['entry_date'], 'l, F j, Y'); ?>
                            <span class="ms-3">
                                <i class="bi bi-clock"></i> Written at <?php echo formatDate($entry['created_at'], 'g:i A'); ?>
                            </span>
                            <?php if ($entry['updated_at'] != $entry['created_at']): ?>
                                <span class="ms-3 text-muted">
                                    <i class="bi bi-pencil-square"></i> Updated <?php echo formatDate($entry['updated_at'], 'M j, Y g:i A'); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="diary-entry-content">
                            <?php echo nl2br(htmlspecialchars($entry['content'])); ?>
                        </div>
                    </div>
                    <div class="card-footer diary-entry-actions">
                        <div class="row align-items-center">
                            <div class="col">
                                <small class="text-muted">
                                    <i class="bi bi-file-text"></i> <?php echo str_word_count($entry['content']); ?> words
                                    <span class="ms-3">
                                        <i class="bi bi-type"></i> <?php echo strlen($entry['content']); ?> characters
                                    </span>
                                </small>
                            </div>
                            <div class="col-auto">
                                <div class="btn-group btn-group-sm">
                                    <a href="edit_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-outline-secondary" onclick="shareEntry()">
                                        <i class="bi bi-share"></i> Share
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Navigation to other entries -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="bi bi-arrow-left-right"></i> Navigate Entries</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <a href="dashboard.php" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-list"></i> View All Entries
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="add_entry.php" class="btn btn-outline-success w-100">
                                    <i class="bi bi-plus-circle"></i> Write New Entry
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete confirmation modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete the entry "<span id="deleteEntryTitle"></span>"?</p>
                    <p class="text-muted small">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="delete_entry.php" style="display: inline;">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        <input type="hidden" name="entry_id" id="deleteEntryId">
                        <button type="submit" class="btn btn-danger">Delete Entry</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Share modal -->
    <div class="modal fade" id="shareModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Share Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Your diary entries are private and secure. Sharing options:</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" onclick="copyToClipboard()">
                            <i class="bi bi-clipboard"></i> Copy Text to Clipboard
                        </button>
                        <button class="btn btn-outline-info" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print Entry
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(entryId, entryTitle) {
            document.getElementById('deleteEntryId').value = entryId;
            document.getElementById('deleteEntryTitle').textContent = entryTitle;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }

        function shareEntry() {
            new bootstrap.Modal(document.getElementById('shareModal')).show();
        }

        function copyToClipboard() {
            const title = "<?php echo htmlspecialchars($entry['title']); ?>";
            const date = "<?php echo formatDate($entry['entry_date'], 'F j, Y'); ?>";
            const content = "<?php echo htmlspecialchars($entry['content']); ?>";
            
            const text = `${title}\n${date}\n\n${content}`;
            
            navigator.clipboard.writeText(text).then(function() {
                alert('Entry copied to clipboard!');
            }, function(err) {
                console.error('Could not copy text: ', err);
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = text;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('Entry copied to clipboard!');
            });
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 'e':
                        e.preventDefault();
                        window.location.href = 'edit_entry.php?id=<?php echo $entry['id']; ?>';
                        break;
                    case 'p':
                        e.preventDefault();
                        window.print();
                        break;
                }
            }
        });
    </script>
</body>
</html>

