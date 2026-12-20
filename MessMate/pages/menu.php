<?php require_once '../includes/public.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu - MessMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- This page is inside pages/, so paths start with ../ -->
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ===== NAVBAR (Menu link is active) ===== -->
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
                    <li class="nav-item"><a class="nav-link active" href="menu.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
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
            <h1>Mess Menu</h1>
            <p class="lead mb-0">See what is being served today and what is coming up this week.</p>
        </div>
    </header>

    <main>

        <!-- ===== TODAY'S MENU (dummy data: Friday) ===== -->
        <section class="mm-section pb-0">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                    <div>
                        <h2 class="mb-0">Today's Menu</h2>
                        <span class="text-muted"><i class="bi bi-calendar3 me-1"></i><?= e(date('l, j F Y')) ?></span>
                    </div>
                </div>

                <div class="row g-4"><?php render_today_cards(get_menu_between($conn, date('Y-m-d'), date('Y-m-d'))); ?></div>
            </div>
        </section>

        <!-- ===== WEEKLY MENU (tabs) ===== -->
        <section class="mm-section">
            <div class="container">
                <h2 class="mb-1">Weekly Menu</h2>
                <p class="text-muted mb-4">Pick a day to see its meals.</p>

                <?php render_week_tabs($conn); ?>

                <!-- Guest call-to-action -->
                <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2 mt-4 mb-0" role="alert">
                    <span><i class="bi bi-info-circle me-2"></i>Want to rate a meal or report a problem? Login to your student account.</span>
                    <a href="login.php" class="btn btn-primary btn-sm">Login</a>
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
