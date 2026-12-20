<?php require_once 'includes/public.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="MessMate - Smart Hostel Mess Management & Food Feedback System">
    <title>MessMate - Smart Hostel Mess Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- index.php is in the root folder, so paths start with css/ (no ../) -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg mm-navbar sticky-top">
        <div class="container">
            <a class="mm-logo" href="index.php">
                <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                <span class="mm-logo-text">MessMate</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-lg-auto mb-3 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="pages/menu.php">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="pages/about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="pages/contact.php">Contact</a></li>
                </ul>
                <div class="d-flex gap-2">
                    <?php nav_auth_buttons(''); ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <header class="mm-hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1>Smart Hostel<br>Mess Management.</h1>
                    <h2 class="text-accent mb-3">Better Food. Better Experience.</h2>
                    <p class="lead mb-4">
                        MessMate helps your hostel manage mess activities, daily menus, inventory
                        and student feedback, all in one simple platform.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="#todays-menu" class="btn btn-accent btn-lg">View Today's Menu</a>
                        <a href="pages/login.php" class="btn btn-outline-light btn-lg">Login / Get Started</a>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="mm-pill"><i class="bi bi-chat-dots-fill"></i> Food Feedback</span>
                        <span class="mm-pill"><i class="bi bi-exclamation-triangle-fill"></i> Food Complaints</span>
                        <span class="mm-pill"><i class="bi bi-journal-text"></i> Mess Menu</span>
                        <span class="mm-pill"><i class="bi bi-bar-chart-fill"></i> Basic Reports</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main>

        <!-- ===== QUICK FEATURES ===== -->
        <section class="mm-section" id="features">
            <div class="container">
                <div class="mm-section-title">
                    <h2>Everything your mess needs</h2>
                    <p>Students and administrators work from the same system.</p>
                </div>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100"><div class="card-body">
                            <div class="mm-icon-box mb-3"><i class="bi bi-journal-text"></i></div>
                            <h5>Daily Menu</h5>
                            <p class="text-muted mb-0">See today's and upcoming Breakfast, Lunch and Dinner menus.</p>
                        </div></div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100"><div class="card-body">
                            <div class="mm-icon-box mb-3"><i class="bi bi-star"></i></div>
                            <h5>Food Feedback</h5>
                            <p class="text-muted mb-0">Rate taste, quality, hygiene and quantity after every meal.</p>
                        </div></div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100"><div class="card-body">
                            <div class="mm-icon-box accent mb-3"><i class="bi bi-exclamation-triangle"></i></div>
                            <h5>Food Complaints</h5>
                            <p class="text-muted mb-0">Report a problem with a description and a photo.</p>
                        </div></div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100"><div class="card-body">
                            <div class="mm-icon-box mb-3"><i class="bi bi-box-seam"></i></div>
                            <h5>Smart Inventory</h5>
                            <p class="text-muted mb-0">Track stock levels, low stock and expiry dates.</p>
                        </div></div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100"><div class="card-body">
                            <div class="mm-icon-box mb-3"><i class="bi bi-clipboard-check"></i></div>
                            <h5>Complaint Tracking</h5>
                            <p class="text-muted mb-0">Follow each complaint from Pending to Resolved.</p>
                        </div></div>
                    </div>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100"><div class="card-body">
                            <div class="mm-icon-box accent mb-3"><i class="bi bi-bar-chart"></i></div>
                            <h5>Reports</h5>
                            <p class="text-muted mb-0">Simple summaries of ratings, complaints and stock.</p>
                        </div></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== TODAY'S MENU PREVIEW (dummy data; PHP/MySQL will fill this later) ===== -->
        <section class="mm-section mm-section-alt" id="todays-menu">
            <div class="container">
                <div class="mm-section-title">
                    <h2>Today's Menu</h2>
                    <p>A preview of what the mess is serving today.</p>
                </div>
                <div class="row g-4"><?php render_today_cards(get_menu_between($conn, date('Y-m-d'), date('Y-m-d'))); ?></div>
                <div class="text-center mt-4">
                    <a href="pages/menu.php" class="btn btn-outline-primary">View Full Menu</a>
                </div>
            </div>
        </section>

        <!-- ===== HOW IT WORKS (a real sequence, so numbers are used) ===== -->
        <section class="mm-section" id="how-it-works">
            <div class="container">
                <div class="mm-section-title">
                    <h2>How MessMate works</h2>
                    <p>Four simple steps for every student.</p>
                </div>
                <div class="row g-4 text-center">
                    <div class="col-sm-6 col-lg-3">
                        <div class="mm-step-number">1</div>
                        <h5>Register / Login</h5>
                        <p class="text-muted">Create your student account or sign in.</p>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="mm-step-number">2</div>
                        <h5>View Menu</h5>
                        <p class="text-muted">Check what is being served today.</p>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="mm-step-number">3</div>
                        <h5>Give Feedback or Report</h5>
                        <p class="text-muted">Rate your meal or report an issue.</p>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="mm-step-number">4</div>
                        <h5>Track Complaint</h5>
                        <p class="text-muted">See the status and the admin's reply.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== ABOUT ===== -->
        <section class="mm-section mm-section-alt" id="about">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8 text-center">
                        <h2 class="mb-3">About MessMate</h2>
                        <p class="text-muted">
                            Many hostels still manage stock, menus and food complaints on paper.
                            That makes it hard to spot low stock, expired items or repeated food problems.
                            MessMate brings inventory, menus, feedback and complaints into one place,
                            so students can be heard and administrators can act faster.
                        </p>
                        <a href="pages/about.php" class="btn btn-outline-primary">Learn more</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== CONTACT ===== -->
        <section class="mm-section" id="contact">
            <div class="container">
                <div class="mm-section-title">
                    <h2>Contact us</h2>
                    <p>Questions about the mess or your account? Send us a message.</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="mm-contact-item">
                            <div class="mm-icon-box"><i class="bi bi-geo-alt"></i></div>
                            <div><h6 class="mb-0">Address</h6>
                                <span class="text-muted">United Institute of Management, Naini, Prayagraj, UP</span></div>
                        </div>
                        <div class="mm-contact-item">
                            <div class="mm-icon-box"><i class="bi bi-envelope"></i></div>
                            <div><h6 class="mb-0">Email</h6>
                                <span class="text-muted">support@messmate.com</span></div>
                        </div>
                        <div class="mm-contact-item">
                            <div class="mm-icon-box"><i class="bi bi-telephone"></i></div>
                            <div><h6 class="mb-0">Phone</h6>
                                <span class="text-muted">+91 98765 43210</span></div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="card"><div class="card-body p-4">
                            <form action="pages/contact_process.php" method="post" class="needs-validation" novalidate>
<input type="hidden" name="from" value="home">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div style="position:absolute;left:-9999px;" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Full name</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Your name" required>
                                        <div class="invalid-feedback">Please enter your name.</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" placeholder="you@example.com" required>
                                        <div class="invalid-feedback">Please enter a valid email address.</div>
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="4"
                                                  placeholder="How can we help?" minlength="10" required></textarea>
                                        <div class="invalid-feedback">Please write at least 10 characters.</div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">Send Message</button>
                                    </div>
                                </div>
                            </form>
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
                    <a class="mm-logo mm-logo-light mb-3" href="index.php">
                        <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                        <span class="mm-logo-text">MessMate</span>
                    </a>
                    <p>Smart Hostel Mess Management &amp; Food Feedback System.</p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Quick Links</h6>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="pages/menu.php">Menu</a></li>
                        <li><a href="pages/about.php">About Us</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6>Portals</h6>
                    <ul>
                        <li><a href="pages/login.php">Student</a></li>
                        <li><a href="pages/login.php">Admin</a></li>
                        <li><a href="pages/contact.php">Contact</a></li>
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
    <script src="js/main.js"></script>
    <script src="js/validation.js"></script>
<?php public_flash(); ?>
</body>
</html>
