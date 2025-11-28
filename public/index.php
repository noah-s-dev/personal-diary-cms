<?php
/**
 * Landing Page
 * Personal Diary CMS
 */

require_once '../config/config.php';

// Redirect to dashboard if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Your Personal Digital Diary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-icon {
            font-size: 3rem;
            color: #007bff;
            margin-bottom: 1rem;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }
        .hero-subtitle {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="bi bi-journal-text text-primary"></i> <?php echo APP_NAME; ?>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-primary px-3 ms-2" href="login.php">Sign In</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary text-white px-3 ms-2" href="register.php">Get Started</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">Your Personal Digital Diary</h1>
                    <p class="hero-subtitle">
                        Capture your thoughts, memories, and experiences in a secure, private space. 
                        Write, reflect, and grow with our intuitive diary management system.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="register.php" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-plus-circle"></i> Start Writing
                        </a>
                        <a href="login.php" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right"></i> Sign In
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="bi bi-journal-bookmark display-1 opacity-75"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-12">
                    <h2 class="h1 mb-3">Why Choose Our Diary CMS?</h2>
                    <p class="lead text-muted">Everything you need to maintain a meaningful digital diary</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-shield-lock feature-icon"></i>
                            <h4>Completely Private</h4>
                            <p class="text-muted">Your entries are encrypted and accessible only to you. No one else can read your personal thoughts.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-search feature-icon"></i>
                            <h4>Easy to Search</h4>
                            <p class="text-muted">Find any entry quickly with our powerful search and filtering system. Search by date, keywords, or content.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-phone feature-icon"></i>
                            <h4>Mobile Friendly</h4>
                            <p class="text-muted">Write and read your diary entries on any device. Responsive design ensures a great experience everywhere.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-calendar3 feature-icon"></i>
                            <h4>Date Organization</h4>
                            <p class="text-muted">Organize entries by date and view your writing history in chronological order. Never lose track of your journey.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-pencil-square feature-icon"></i>
                            <h4>Rich Writing Tools</h4>
                            <p class="text-muted">Clean, distraction-free writing interface with auto-save and formatting options to enhance your writing experience.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-bar-chart feature-icon"></i>
                            <h4>Writing Statistics</h4>
                            <p class="text-muted">Track your writing habits with detailed statistics. See your progress and maintain consistency in your journaling.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="h1 mb-4">Start Your Digital Journaling Journey</h2>
                    <p class="lead mb-4">
                        Whether you're documenting daily experiences, processing emotions, or tracking personal growth, 
                        our diary CMS provides the perfect platform for your thoughts.
                    </p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Secure user authentication</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Unlimited diary entries</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Advanced search and filtering</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Export your data anytime</li>
                        <li class="mb-2"><i class="bi bi-check-circle text-success me-2"></i> Responsive design for all devices</li>
                    </ul>
                    <a href="register.php" class="btn btn-primary btn-lg">
                        <i class="bi bi-arrow-right"></i> Get Started Today
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-journal-plus text-primary" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2">Write</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-search text-success" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2">Search</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-graph-up text-warning" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2">Track</h6>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center">
                                    <i class="bi bi-heart text-danger" style="font-size: 2rem;"></i>
                                    <h6 class="mt-2">Reflect</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container text-center">
            <h2 class="h1 mb-3">Ready to Start Writing?</h2>
            <p class="lead mb-4">Join thousands of users who trust our platform with their personal thoughts and memories.</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="register.php" class="btn btn-light btn-lg px-4">
                    <i class="bi bi-person-plus"></i> Create Account
                </a>
                <a href="login.php" class="btn btn-outline-light btn-lg px-4">
                    <i class="bi bi-box-arrow-in-right"></i> Sign In
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-journal-text"></i> <?php echo APP_NAME; ?></h5>
                    <p class="text-muted">Your personal digital diary platform. Secure, private, and easy to use.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">
                        <span>&copy; <?php echo date('Y'); ?> . </span>
                        <span class="text-muted">Developed by </span>
                        <a href="https://rivertheme.com" class="fw-bold text-decoration-none" target="_blank" rel="noopener">RiverTheme</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.card').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>

