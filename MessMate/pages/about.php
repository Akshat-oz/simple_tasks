<?php require_once '../includes/public.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us - MessMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- This page is inside pages/, so paths start with ../ -->
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ===== NAVBAR (About Us link is active) ===== -->
    <nav class="navbar navbar-expand-lg mm-navbar sticky-top">
        <div class="container">
            <a class="mm-logo" href="../index.php">
                <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                <span class="mm-logo-text">MessMate</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-lg-auto mb-3 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <?php nav_auth_buttons('../'); ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== PAGE HEADER ===== -->
    <header class="mm-hero mm-hero-sm">
        <div class="container">
            <h1>About MessMate</h1>
            <p class="lead mb-0">A simple digital platform for hostel mess management and food feedback.</p>
        </div>
    </header>

    <main>

        <!-- ===== WHY MESSMATE: problem + solution ===== -->
        <section class="mm-section">
            <div class="container">
                <div class="row g-4 align-items-stretch">
                    <div class="col-lg-6">
                        <div class="card h-100"><div class="card-body p-4">
                            <div class="mm-icon-box accent mb-3"><i class="bi bi-exclamation-circle"></i></div>
                            <h4>The problem</h4>
                            <p class="text-muted">Many hostels still run the mess manually, which causes:</p>
                            <ul class="text-muted mb-0">
                                <li>Stock records that are hard to keep correct</li>
                                <li>Low-stock and expired items going unnoticed</li>
                                <li>Informal feedback with no proper ratings</li>
                                <li>Food complaints that are never tracked</li>
                                <li>No simple reports for the administration</li>
                            </ul>
                        </div></div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card h-100"><div class="card-body p-4">
                            <div class="mm-icon-box mb-3"><i class="bi bi-check2-circle"></i></div>
                            <h4>Our solution</h4>
                            <p class="text-muted">
                                MessMate brings inventory, menus, student feedback, food complaints and
                                basic reports into one easy-to-use web application.
                            </p>
                            <p class="text-muted mb-0">
                                Students can view menus, rate meals and track their complaints. Administrators
                                can manage stock, menus and complaints, and see simple reports, so problems
                                are noticed and fixed faster.
                            </p>
                        </div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== WHO USES IT: two roles ===== -->
        <section class="mm-section mm-section-alt">
            <div class="container">
                <div class="mm-section-title">
                    <h2>Built for two roles</h2>
                    <p>Each user sees only the tools they need.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card h-100"><div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="mm-icon-box"><i class="bi bi-mortarboard"></i></div>
                                <h4 class="mb-0">Student</h4>
                            </div>
                            <ul class="text-muted mb-0">
                                <li>View today's and upcoming menus</li>
                                <li>Rate taste, quality, hygiene and quantity</li>
                                <li>Report food complaints with a photo</li>
                                <li>Track complaint status and admin replies</li>
                            </ul>
                        </div></div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100"><div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="mm-icon-box accent"><i class="bi bi-shield-check"></i></div>
                                <h4 class="mb-0">Admin</h4>
                            </div>
                            <ul class="text-muted mb-0">
                                <li>Manage students and daily menus</li>
                                <li>Track inventory, low stock and expiry dates</li>
                                <li>Read student feedback and ratings</li>
                                <li>Update complaint status and reply</li>
                                <li>View basic reports</li>
                            </ul>
                        </div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== OBJECTIVES ===== -->
        <section class="mm-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="mm-section-title">
                            <h2>Project objectives</h2>
                        </div>
                        <ul class="list-unstyled">
                            <li class="d-flex gap-3 mb-3">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <span>Build a web-based system to manage inventory, menus, student feedback and complaints.</span>
                            </li>
                            <li class="d-flex gap-3 mb-3">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <span>Provide login with separate dashboards for students and admins.</span>
                            </li>
                            <li class="d-flex gap-3 mb-3">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <span>Track stock, expiry dates and daily meal information.</span>
                            </li>
                            <li class="d-flex gap-3 mb-3">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <span>Let students rate meals and report food-related issues.</span>
                            </li>
                            <li class="d-flex gap-3">
                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                <span>Give the admin one panel for students, inventory, menus, feedback, complaints and reports.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== TECHNOLOGIES ===== -->
        <section class="mm-section mm-section-alt">
            <div class="container text-center">
                <h2 class="mb-2">Technologies used</h2>
                <p class="text-muted mb-4">A three-tier web application: interface, logic and database.</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <span class="badge-status badge-available fs-6">HTML5</span>
                    <span class="badge-status badge-available fs-6">CSS3</span>
                    <span class="badge-status badge-available fs-6">JavaScript</span>
                    <span class="badge-status badge-available fs-6">Bootstrap 5</span>
                    <span class="badge-status badge-in-progress fs-6">PHP 8</span>
                    <span class="badge-status badge-in-progress fs-6">MySQL</span>
                    <span class="badge-status badge-pending fs-6">XAMPP</span>
                </div>
            </div>
        </section>

        <!-- ===== PROJECT TEAM (from the synopsis) ===== -->
        <section class="mm-section">
            <div class="container">
                <div class="mm-section-title">
                    <h2>Project team</h2>
                    <p>BCA minor project, United Institute of Management, Prayagraj. Guide: Mr. Jitendra Kumar.</p>
                </div>
                <div class="row g-4 justify-content-center">
                    <div class="col-sm-6 col-lg-4">
                        <div class="card h-100 text-center"><div class="card-body p-4">
                            <div class="mm-icon-box mx-auto mb-3"><i class="bi bi-person"></i></div>
                            <h5 class="mb-1">Prince Gupta</h5>
                            <p class="text-muted mb-0">Front-end<br>HTML5, CSS3, Bootstrap 5, JavaScript</p>
                        </div></div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card h-100 text-center"><div class="card-body p-4">
                            <div class="mm-icon-box mx-auto mb-3"><i class="bi bi-person"></i></div>
                            <h5 class="mb-1">Akshat Jaiswal</h5>
                            <p class="text-muted mb-0">Back-end<br>PHP 8, MySQL and application logic</p>
                        </div></div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="card h-100 text-center"><div class="card-body p-4">
                            <div class="mm-icon-box mx-auto mb-3"><i class="bi bi-person"></i></div>
                            <h5 class="mb-1">Abhay Pandey</h5>
                            <p class="text-muted mb-0">Documentation &amp; Database<br>MySQL via phpMyAdmin</p>
                        </div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== CALL TO ACTION ===== -->
        <section class="mm-hero mm-hero-sm text-center">
            <div class="container">
                <h2 class="mb-3">Ready to get started?</h2>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="register.php" class="btn btn-accent btn-lg">Create Account</a>
                    <a href="login.php" class="btn btn-outline-light btn-lg">Login</a>
                </div>
            </div>
        </section>
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="mm-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a class="mm-logo mm-logo-light mb-3" href="../index.php">
                        <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                        <span class="mm-logo-text">MessMate</span>
                    </a>
                    <p>Smart Hostel Mess Management &amp; Food Feedback System.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Quick Links</h6>
                    <ul>
                        <li><a href="../index.php">Home</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="about.php">About Us</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Portals</h6>
                    <ul>
                        <li><a href="login.php">Student</a></li>
                        <li><a href="login.php">Admin</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6>Contact</h6>
                    <ul>
                        <li><i class="bi bi-geo-alt me-2"></i>United Institute of Management, Prayagraj</li>
                        <li><i class="bi bi-envelope me-2"></i>support@messmate.com</li>
                    </ul>
                </div>
            </div>
            <div class="mm-footer-bottom text-center">
                &copy; <span id="currentYear">2026</span> MessMate. All rights reserved.
            </div>
        </div>
    </footer>

    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
<?php public_flash(); ?>
</body>
</html>
