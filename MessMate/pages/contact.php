<?php require_once '../includes/public.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - MessMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- This page is inside pages/, so paths start with ../ -->
    <link href="../css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ===== NAVBAR (Contact link is active) ===== -->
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
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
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
            <h1>Contact Us</h1>
            <p class="lead mb-0">Have a question about the mess or your account? We are happy to help.</p>
        </div>
    </header>

    <main class="mm-section">
        <div class="container">

            <!-- ===== CONTACT INFO CARDS ===== -->
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center"><div class="card-body p-4">
                        <div class="mm-icon-box mx-auto mb-3"><i class="bi bi-geo-alt"></i></div>
                        <h5>Address</h5>
                        <p class="text-muted mb-0">United Institute of Management, Naini, Prayagraj, UP</p>
                    </div></div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center"><div class="card-body p-4">
                        <div class="mm-icon-box mx-auto mb-3"><i class="bi bi-envelope"></i></div>
                        <h5>Email</h5>
                        <p class="text-muted mb-0">support@messmate.com</p>
                    </div></div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center"><div class="card-body p-4">
                        <div class="mm-icon-box accent mx-auto mb-3"><i class="bi bi-telephone"></i></div>
                        <h5>Phone</h5>
                        <p class="text-muted mb-0">+91 98765 43210</p>
                    </div></div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 text-center"><div class="card-body p-4">
                        <div class="mm-icon-box accent mx-auto mb-3"><i class="bi bi-clock"></i></div>
                        <h5>Office Hours</h5>
                        <p class="text-muted mb-0">Mon - Sat<br>10:00 AM - 5:00 PM</p>
                    </div></div>
                </div>
            </div>

            <!-- ===== CONTACT FORM ===== -->
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="mm-section-title">
                        <h2>Send us a message</h2>
                        <p>Fill in the form and the mess administration will get back to you.</p>
                    </div>

                    <div class="card"><div class="card-body p-4">
                        <form action="contact_process.php" method="post" class="needs-validation" novalidate>
<input type="hidden" name="from" value="contact">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div style="position:absolute;left:-9999px;" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">Full name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                           placeholder="Your name" required>
                                    <div class="invalid-feedback">Please enter your name.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           placeholder="you@example.com" required>
                                    <div class="invalid-feedback">Please enter a valid email address.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone <span class="text-muted">(optional)</span></label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                           placeholder="10-digit mobile number" pattern="[0-9]{10}">
                                    <div class="invalid-feedback">Enter a 10-digit phone number.</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="subject" class="form-label">Subject</label>
                                    <select class="form-select" id="subject" name="subject" required>
                                        <option value="" selected disabled>Select a subject</option>
                                        <option value="menu">Menu question</option>
                                        <option value="account">Account / login help</option>
                                        <option value="complaint">Complaint help</option>
                                        <option value="other">Other</option>
                                    </select>
                                    <div class="invalid-feedback">Please choose a subject.</div>
                                </div>
                                <div class="col-12">
                                    <label for="message" class="form-label">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="5"
                                              placeholder="How can we help?" minlength="10" required></textarea>
                                    <div class="invalid-feedback">Please write at least 10 characters.</div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-send me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div></div>
                </div>
            </div>
        </div>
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
    <script src="../js/validation.js"></script>
<?php public_flash(); ?>
</body>
</html>
