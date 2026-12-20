<?php
require_once '../includes/auth.php';
if (is_logged_in()) {
    header('Location: ../' . ($_SESSION['role'] === 'admin' ? 'admin' : 'student') . '/dashboard.php');
    exit;
}
$flash = flash_get();   // register_process.php ka error message
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MessMate - Create Account</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- This page is inside pages/, so paths start with ../ -->
    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/auth.css" rel="stylesheet">
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">

            <!-- ===== LEFT: VISUAL PANEL (hidden on phones/tablets) ===== -->
            <div class="col-lg-5 d-none d-lg-flex mm-auth-visual">
                <a class="mm-logo mm-logo-light mb-5" href="../index.php">
                    <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                    <span class="mm-logo-text">MessMate</span>
                </a>
                <h1>Join<br><span class="text-accent">MessMate.</span></h1>
                <p class="lead mt-3 mb-4">Create your student account and take part in making hostel food better.</p>

                <ul class="list-unstyled mb-0">
                    <li class="d-flex gap-3 mb-3"><i class="bi bi-check-circle-fill text-accent"></i> View daily and upcoming menus</li>
                    <li class="d-flex gap-3 mb-3"><i class="bi bi-check-circle-fill text-accent"></i> Rate taste, quality, hygiene and quantity</li>
                    <li class="d-flex gap-3 mb-3"><i class="bi bi-check-circle-fill text-accent"></i> Report food problems with a photo</li>
                    <li class="d-flex gap-3"><i class="bi bi-check-circle-fill text-accent"></i> Track every complaint until it is resolved</li>
                </ul>
            </div>

            <!-- ===== RIGHT: REGISTRATION FORM ===== -->
            <div class="col-lg-7 d-flex align-items-center bg-white">
                <div class="mm-auth-form mm-auth-form-wide">

                    <!-- Logo for small screens -->
                    <a class="mm-logo mb-4 d-lg-none" href="../index.php">
                        <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                        <span class="mm-logo-text">MessMate</span>
                    </a>

                    <a href="../index.php" class="text-decoration-none small d-inline-block mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Home
                    </a>

                    <h2 class="mb-1">Create Account</h2>
                    <p class="text-muted mb-3">Registration is open <strong>only for hostel / mess students</strong> authorized by the mess office.</p>
                    <div class="alert alert-info small" role="note">
                        <i class="bi bi-shield-check me-1"></i>
                        Enter your Student ID and the <strong>phone number registered with the hostel office</strong>.
                        Your name, hostel and room are filled in automatically from hostel records.
                    </div>

                    <form id="registerForm" action="register_process.php" method="post" class="needs-validation" data-custom="true" novalidate>
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                        <?php if ($flash): ?>
                            <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['msg']) ?></div>
                        <?php endif; ?>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="student_id" class="form-label">Student ID / Roll Number</label>
                                <div class="input-icon">
                                    <i class="bi bi-card-text"></i>
                                    <input type="text" class="form-control form-control-lg" id="student_id" name="student_id"
                                           placeholder="e.g. 2512105201197" autocomplete="off" required>
                                </div>
                                <div class="invalid-feedback">Please enter your student ID.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Registered Phone</label>
                                <div class="input-icon">
                                    <i class="bi bi-telephone"></i>
                                    <input type="tel" class="form-control form-control-lg" id="phone" name="phone"
                                           placeholder="Number given to hostel office" pattern="[0-9]{10}" autocomplete="tel" required>
                                </div>
                                <div class="invalid-feedback">Enter a valid 10-digit phone number.</div>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-icon">
                                    <i class="bi bi-envelope"></i>
                                    <input type="email" class="form-control form-control-lg" id="email" name="email"
                                           placeholder="you@example.com" autocomplete="email" required>
                                </div>
                                <div class="invalid-feedback">Please enter a valid email address.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-icon has-toggle">
                                    <i class="bi bi-lock"></i>
                                    <input type="password" class="form-control form-control-lg" id="password" name="password"
                                           placeholder="Min. 8 characters" minlength="8" autocomplete="new-password" required>
                                    <button type="button" class="toggle-password" data-target="password" aria-label="Show or hide password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">Password must be at least 8 characters.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <div class="input-icon has-toggle">
                                    <i class="bi bi-lock-fill"></i>
                                    <input type="password" class="form-control form-control-lg" id="confirm_password" name="confirm_password"
                                           placeholder="Re-enter password" autocomplete="new-password" required>
                                    <button type="button" class="toggle-password" data-target="confirm_password" aria-label="Show or hide confirm password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="invalid-feedback">Passwords must match.</div>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                    <label class="form-check-label text-muted" for="terms">
                                        I agree to the <a href="terms.php" target="_blank" rel="noopener" class="fw-semibold text-decoration-underline">terms and conditions<span class="visually-hidden"> (opens in a new tab)</span></a>.
                                    </label>
                                    <div class="invalid-feedback">You must agree before creating an account.</div>
                                </div>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="bi bi-person-plus me-2"></i>Verify &amp; Create Account
                                </button>
                            </div>
                        </div>
                    </form>

                    <p class="text-center text-muted mt-3 mb-0">
                        Already have an account?
                        <a href="login.php" class="fw-medium text-decoration-none">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="../js/validation.js"></script>
    <script src="../js/register.js"></script>
</body>
</html>
