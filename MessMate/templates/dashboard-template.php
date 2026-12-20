<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MessMate - Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Pages inside student/ or admin/ use ../css/ -->
    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/dashboard.css" rel="stylesheet">
</head>
<body>

    <!-- ===== SIDEBAR (STUDENT). Add class "active" to the current page's link. =====
         For ADMIN pages, replace the links with:
         Dashboard, Students, Inventory, Menu Management, Feedback, Complaints, Reports, Logout -->
    <aside class="mm-sidebar" id="sidebar" aria-label="Main menu">
        <a class="mm-logo mm-logo-light" href="dashboard.php">
            <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
            <span class="mm-logo-text">MessMate</span>
        </a>

        <nav class="nav flex-column">
            <a class="nav-link active" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a class="nav-link" href="menu.php"><i class="bi bi-journal-text"></i> Today's Menu</a>
            <a class="nav-link" href="feedback.php"><i class="bi bi-chat-dots"></i> Feedback</a>
            <a class="nav-link" href="complaints.php"><i class="bi bi-exclamation-triangle"></i> Complaints</a>
            <a class="nav-link" href="complaint-history.php"><i class="bi bi-clock-history"></i> Complaint History</a>
            <a class="nav-link" href="profile.php"><i class="bi bi-person"></i> Profile</a>
            <a class="nav-link nav-logout" href="../pages/login.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
        </nav>
    </aside>
    <div class="mm-sidebar-overlay" id="sidebarOverlay"></div>

    <!-- ===== MAIN AREA ===== -->
    <div class="mm-main">

        <!-- Top navbar -->
        <header class="mm-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Open menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1>Dashboard</h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light position-relative" type="button" aria-label="Notifications">
                    <i class="bi bi-bell"></i>
                </button>
                <div class="dropdown">
                    <a class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle"
                       href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="mm-avatar">S</span>
                        <span class="d-none d-sm-inline">Student</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="../pages/login.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page content -->
        <main class="mm-content">
            <h2 class="mb-1">Welcome back, Student!</h2>
            <p class="text-muted mb-4">Here is what is happening in your mess today.</p>

            <!-- Sample stat cards -->
            <div class="row g-3">
                <div class="col-sm-6 col-xl-3">
                    <div class="card"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box"><i class="bi bi-egg-fried"></i></div>
                        <div>
                            <div class="mm-stat-value">3</div>
                            <div class="mm-stat-label">Today's Meals</div>
                        </div>
                    </div></div>
                </div>
                <div class="col-sm-6 col-xl-3">
                    <div class="card"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box accent"><i class="bi bi-exclamation-triangle"></i></div>
                        <div>
                            <div class="mm-stat-value">2</div>
                            <div class="mm-stat-label">Active Complaints</div>
                        </div>
                    </div></div>
                </div>
            </div>

            <!-- Sample status badges -->
            <div class="mt-4 d-flex flex-wrap gap-2">
                <span class="badge-status badge-pending">Pending</span>
                <span class="badge-status badge-in-progress">In Progress</span>
                <span class="badge-status badge-resolved">Resolved</span>
                <span class="badge-status badge-low-stock">Low Stock</span>
                <span class="badge-status badge-expired">Expired</span>
                <span class="badge-status badge-available">Available</span>
            </div>
        </main>
    </div>

    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
</body>
</html>
