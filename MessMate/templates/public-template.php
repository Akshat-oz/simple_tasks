<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MessMate - Page Title</title>

    <!-- Bootstrap 5 + Bootstrap Icons + Poppins font (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Our own CSS (use ../css/ for pages inside a folder, css/ for index.php) -->
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ===== NAVBAR (copy to every public page) ===== -->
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
                    <li class="nav-item"><a class="nav-link active" href="../index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="menu.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <a class="btn btn-outline-primary" href="login.php">Login</a>
                    <a class="btn btn-primary" href="register.php">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== PAGE CONTENT GOES HERE ===== -->
    <header class="mm-hero">
        <div class="container">
            <h1>Better Food.<br><span class="text-accent">Better Experience.</span></h1>
            <p class="lead mt-3 mb-4">Sample hero. This block shows the shared look of MessMate.</p>
            <div class="d-flex flex-wrap gap-2">
                <span class="mm-pill"><i class="bi bi-chat-dots-fill"></i> Food Feedback</span>
                <span class="mm-pill"><i class="bi bi-exclamation-triangle-fill"></i> Food Complaints</span>
            </div>
        </div>
    </header>

    <main class="mm-section">
        <div class="container">
            <div class="mm-section-title">
                <h2>Section Title</h2>
                <p>One short line that explains the section.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-icon-box mb-3"><i class="bi bi-journal-text"></i></div>
                        <h5>Daily Menu</h5>
                        <p class="text-muted mb-0">Sample feature card.</p>
                    </div></div>
                </div>
            </div>
        </div>
    </main>

    <!-- ===== FOOTER (copy to every public page) ===== -->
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

    <!-- Toast area -->
    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>
