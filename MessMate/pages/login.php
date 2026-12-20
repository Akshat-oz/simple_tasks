<?php
require_once '../includes/auth.php';
// Pehle se login hai to seedha dashboard
if (is_logged_in()) {
    header('Location: ../' . ($_SESSION['role'] === 'admin' ? 'admin' : 'student') . '/dashboard.php');
    exit;
}
$flash = flash_get();   // login_process.php / require_role ka message

// Bahut galat koshishon ke baad form kuch der ke liye band (asli rok login_process.php me hai)
$lockedUntil = (int)($_SESSION['login_locked_until'] ?? 0);
$locked = $lockedUntil > time();
if (!$locked) { unset($_SESSION['login_locked_until']); }
$minsLeft = max(1, (int)ceil(($lockedUntil - time()) / 60));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MessMate - Login</title>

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
            <div class="col-lg-6 d-none d-lg-flex mm-auth-visual">
                <a class="mm-logo mm-logo-light mb-5" href="../index.php">
                    <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                    <span class="mm-logo-text">MessMate</span>
                </a>
                <h1>Better Food.<br><span class="text-accent">Better Experience.</span></h1>
                <p class="lead mt-3 mb-4">
                    A simple digital platform for managing hostel mess activities, sharing food
                    feedback and reporting food-related issues.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="mm-pill"><i class="bi bi-chat-dots-fill"></i> Food Feedback</span>
                    <span class="mm-pill"><i class="bi bi-exclamation-triangle-fill"></i> Food Complaints</span>
                    <span class="mm-pill"><i class="bi bi-journal-text"></i> Mess Menu</span>
                    <span class="mm-pill"><i class="bi bi-bar-chart-fill"></i> Basic Reports</span>
                </div>
            </div>

            <!-- ===== RIGHT: LOGIN FORM ===== -->
            <div class="col-lg-6 d-flex align-items-center bg-white">
                <div class="mm-auth-form">

                    <!-- Logo for small screens (the left panel is hidden there) -->
                    <a class="mm-logo mb-4 d-lg-none" href="../index.php">
                        <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
                        <span class="mm-logo-text">MessMate</span>
                    </a>

                    <a href="../index.php" class="text-decoration-none small d-inline-block mb-3">
                        <i class="bi bi-arrow-left me-1"></i>Back to Home
                    </a>

                    <h2 class="mb-1">Welcome Back!</h2>
                    <p class="text-muted mb-4">Sign in to access your mess management dashboard.</p>

                    <form action="login_process.php" method="post" id="loginForm" class="needs-validation" data-custom="true" novalidate>
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                        <?php if ($flash): ?>
                            <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['msg']) ?></div>
                        <?php endif; ?>
                        <?php if ($locked && !$flash): ?>
                            <div class="alert alert-warning" role="alert">
                                <i class="bi bi-lock me-2"></i>Login is locked. Try again in about <?= (int)$minsLeft ?> minute(s).
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="role" class="form-label">Login As</label>
                            <div class="input-icon">
                                <i class="bi bi-person-badge"></i>
                                <select class="form-select form-select-lg" id="role" name="role" required>
                                    <option value="" selected disabled>Select your role</option>
                                    <option value="student">Student</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                            <div class="invalid-feedback">Please select your role.</div>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Email / Student ID</label>
                            <div class="input-icon">
                                <i class="bi bi-envelope"></i>
                                <input type="text" class="form-control form-control-lg" id="username" name="username"
                                       placeholder="Enter your email or ID" autocomplete="username" required>
                            </div>
                            <div class="invalid-feedback">Please enter your email or student ID.</div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-icon has-toggle">
                                <i class="bi bi-lock"></i>
                                <input type="password" class="form-control form-control-lg" id="password" name="password"
                                       placeholder="Enter your password" autocomplete="current-password" required>
                                <button type="button" class="toggle-password" data-target="password" aria-label="Show or hide password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="invalid-feedback">Please enter your password.</div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label text-muted" for="remember">Remember me</label>
                            </div>
                            <a href="#" id="forgotLink" class="text-decoration-none fw-medium">Forgot Password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100"<?= $locked ? ' disabled' : '' ?>>
                            <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                        </button>
                    </form>

                    <p class="text-center text-muted mt-3 mb-0">
                        Don't have an account?
                        <a href="register.php" class="fw-medium text-decoration-none">Register</a>
                    </p>


                    <!--
                    <div class="mm-divider">Secure Access</div>

                    <div class="mm-help-box">
                        <div class="mm-icon-box"><i class="bi bi-headset"></i></div>
                        <div>
                            <div class="fw-semibold">Need help signing in?</div>
                            <small class="text-muted">Contact your mess administrator for account support.</small>
                        </div>
                    </div>-->
                </div>
            </div>
        </div>
    </div>

    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
    <script src="../js/validation.js"></script>
    <script src="../js/login.js"></script>
</body>
</html>
