<?php require_once '../includes/public.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terms and Conditions - MessMate</title>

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
            <h1>Terms and Conditions</h1>
            <p class="lead mb-0">Please read these terms before creating a MessMate account.</p>
        </div>
    </header>

    <main>

        <section class="mm-section">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-9">
                        <div class="alert alert-warning" role="alert">
                            <i class="bi bi-info-circle me-2"></i>These are sample terms written for a college project. They are not legal advice.
                        </div>
                        <div class="card"><div class="card-body p-4 p-md-5">
                            <p class="text-muted small mb-0">Last updated: October 2026</p>
                            <h5 class="mt-4 mb-2">1. Accepting these terms</h5>
                            <p class="text-muted mb-0">By creating an account or using MessMate, you agree to these terms. If you do not agree, please do not register.</p>
                            <h5 class="mt-4 mb-2">2. What MessMate is</h5>
                            <p class="text-muted mb-0">MessMate is a hostel mess management system. Students can view the menu, give food feedback and report problems. Admins manage students, inventory, menus and complaints.</p>
                            <h5 class="mt-4 mb-2">3. Who can register</h5>
                            <p class="text-muted mb-0">Only students of this hostel may create a student account. You must give correct details (name, student ID, email, phone, hostel and room). Admin accounts are created by the hostel administration only.</p>
                            <h5 class="mt-4 mb-2">4. Your account and password</h5>
                            <p class="text-muted mb-0">Keep your password private and do not share your account. You are responsible for all activity under your account. Tell the admin at once if you think someone else is using it.</p>
                            <h5 class="mt-4 mb-2">5. Feedback and complaints</h5>
                            <p class="text-muted mb-0">Feedback and complaints must be honest and respectful. Do not use abusive, false or misleading language. Admins may reply to a complaint or change its status.</p>
                            <h5 class="mt-4 mb-2">6. Photo uploads</h5>
                            <p class="text-muted mb-0">You may attach one photo to a complaint. It must be an image (JPG, PNG, WEBP or GIF) of 2 MB or less, and it must show only the food or mess issue. Do not upload private photos of other people.</p>
                            <h5 class="mt-4 mb-2">7. Menu and availability</h5>
                            <p class="text-muted mb-0">The mess menu can change without notice because of supply, festivals or other reasons. An item marked Unavailable will not be served.</p>
                            <h5 class="mt-4 mb-2">8. Your information and privacy</h5>
                            <p class="text-muted mb-0">MessMate stores your name, student ID, email, phone, hostel, room, feedback and complaints. This is used only to run the mess service. Passwords are stored in a scrambled (hashed) form and are never shown to anyone.</p>
                            <h5 class="mt-4 mb-2">9. What you must not do</h5>
                            <p class="text-muted mb-0">Do not try to log in to another person's account, break into the system, upload harmful files, or send spam through the contact form.</p>
                            <h5 class="mt-4 mb-2">10. Disabling or removing accounts</h5>
                            <p class="text-muted mb-0">The admin may disable or remove an account that breaks these terms or gives false details.</p>
                            <h5 class="mt-4 mb-2">11. Limits of responsibility</h5>
                            <p class="text-muted mb-0">MessMate is provided as is. We try to keep it running and accurate, but we are not responsible for short breaks in service or mistakes in the displayed information.</p>
                            <h5 class="mt-4 mb-2">12. Changes to these terms</h5>
                            <p class="text-muted mb-0">These terms may be updated from time to time. Continuing to use MessMate after a change means you accept the new terms.</p>
                            <h5 class="mt-4 mb-2">13. Contact</h5>
                            <p class="text-muted mb-0">Questions about these terms? Use the <a href="contact.php">Contact page</a>.</p>

                            <hr class="my-4">
                            <a href="register.php" class="btn btn-primary"><i class="bi bi-arrow-left me-2"></i>Back to Sign Up</a>
                        </div></div>
                    </div>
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
