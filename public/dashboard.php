<?php
/**
 * Dashboard Page
 * Personal Diary CMS
 */

require_once '../config/config.php';
require_once '../includes/DiaryEntry.php';

// Require login
requireLogin();

$diary = new DiaryEntry();
$user_id = $_SESSION['user_id'];

// Get search and filter parameters
$search = sanitizeInput($_GET['search'] ?? '');
$date_from = sanitizeInput($_GET['date_from'] ?? '');
$date_to = sanitizeInput($_GET['date_to'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));

// Get diary entries
$entries_data = $diary->getAllByUser($user_id, $page, ENTRIES_PER_PAGE, $search, $date_from, $date_to);
$entries = $entries_data['entries'];
$total_pages = $entries_data['total_pages'];
$total_entries = $entries_data['total'];

// Get statistics
$stats = $diary->getStats($user_id);

$csrf_token = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?php echo APP_NAME; ?></title>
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
                        <a class="nav-link active" href="dashboard.php">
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
        <!-- Welcome message -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="welcome-section">
                    <h1 class="h2">Welcome back, <?php echo htmlspecialchars($_SESSION['first_name']); ?>! 👋</h1>
                    <p>Ready to capture today's thoughts and memories?</p>
                </div>
            </div>
        </div>

        <!-- Statistics cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-number"><?php echo $stats['total_entries']; ?></div>
                        <div class="stat-label">Total Entries</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-number"><?php echo $stats['month_entries']; ?></div>
                        <div class="stat-label">This Month</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-number"><?php echo $stats['week_entries']; ?></div>
                        <div class="stat-label">This Week</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="stat-number">
                            <?php 
                            if ($stats['first_entry']) {
                                $days = (new DateTime())->diff(new DateTime($stats['first_entry']))->days;
                                echo $days;
                            } else {
                                echo '0';
                            }
                            ?>
                        </div>
                        <div class="stat-label">Days Writing</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card search-box">
                    <div class="card-body">
                        <form method="GET" action="">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="search" class="form-label">Search</label>
                                    <input type="text" class="form-control" id="search" name="search" 
                                           placeholder="Search in title and content..." 
                                           value="<?php echo htmlspecialchars($search); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="date_from" class="form-label">From Date</label>
                                    <input type="date" class="form-control" id="date_from" name="date_from" 
                                           value="<?php echo htmlspecialchars($date_from); ?>">
                                </div>
                                <div class="col-md-3">
                                    <label for="date_to" class="form-label">To Date</label>
                                    <input type="date" class="form-control" id="date_to" name="date_to" 
                                           value="<?php echo htmlspecialchars($date_to); ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">&nbsp;</label>
                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-search"></i> Search
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php if ($search || $date_from || $date_to): ?>
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
                                            <i class="bi bi-x-circle"></i> Clear Filters
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add new entry button -->
        <div class="row mb-3">
            <div class="col-12">
                <a href="add_entry.php" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Write New Entry
                </a>
            </div>
        </div>

        <!-- Diary entries -->
        <div class="row">
            <div class="col-12">
                <?php if (empty($entries)): ?>
                    <div class="card">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-journal-x display-1 text-muted"></i>
                            <h4 class="mt-3">No diary entries found</h4>
                            <p class="text-muted">
                                <?php if ($search || $date_from || $date_to): ?>
                                    Try adjusting your search criteria or <a href="dashboard.php">view all entries</a>.
                                <?php else: ?>
                                    Start writing your first diary entry to get started!
                                <?php endif; ?>
                            </p>
                            <a href="add_entry.php" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> Write Your First Entry
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($entries as $entry): ?>
                        <div class="card diary-entry fade-in">
                            <div class="card-header diary-entry-header">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h5 class="diary-entry-title"><?php echo htmlspecialchars($entry['title']); ?></h5>
                                        <div class="diary-entry-date">
                                            <i class="bi bi-calendar3"></i> <?php echo formatDate($entry['entry_date'], 'F j, Y'); ?>
                                            <span class="ms-2">
                                                <i class="bi bi-clock"></i> <?php echo formatDate($entry['created_at'], 'g:i A'); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="btn-group btn-group-sm">
                                            <a href="view_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-outline-primary">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="edit_entry.php?id=<?php echo $entry['id']; ?>" class="btn btn-outline-secondary">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-danger" 
                                                    onclick="confirmDelete(<?php echo $entry['id']; ?>, '<?php echo htmlspecialchars($entry['title']); ?>')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="diary-entry-content">
                                    <?php echo nl2br(htmlspecialchars(truncateText($entry['content'], 300))); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav aria-label="Diary entries pagination" class="mt-4">
                            <ul class="pagination justify-content-center">
                                <?php if ($page > 1): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>&date_from=<?php echo urlencode($date_from); ?>&date_to=<?php echo urlencode($date_to); ?>">
                                            <i class="bi bi-chevron-left"></i> Previous
                                        </a>
                                    </li>
                                <?php endif; ?>

                                <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&date_from=<?php echo urlencode($date_from); ?>&date_to=<?php echo urlencode($date_to); ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>

                                <?php if ($page < $total_pages): ?>
                                    <li class="page-item">
                                        <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>&date_from=<?php echo urlencode($date_from); ?>&date_to=<?php echo urlencode($date_to); ?>">
                                            Next <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(entryId, entryTitle) {
            document.getElementById('deleteEntryId').value = entryId;
            document.getElementById('deleteEntryTitle').textContent = entryTitle;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
</body>
</html>

