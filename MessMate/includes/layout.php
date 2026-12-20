<?php
// Student aur Admin pages ka shared layout (head + sidebar + topbar).
// Use:
//   layout_top('student', 'Feedback', 'Feedback', 'feedback', ['student.css']);
//   ... page content ...
//   layout_bottom(['validation.js', 'feedback.js']);

require_once __DIR__ . '/auth.php';

function layout_nav(string $role): array {
    if ($role === 'admin') {
        return [
            'dashboard'  => ['dashboard.php', 'bi-speedometer2', 'Dashboard'],
            'students'   => ['students.php', 'bi-people', 'Students'],
            'authorized' => ['authorized.php', 'bi-shield-check', 'Authorized List'],
            'inventory'  => ['inventory.php', 'bi-box-seam', 'Inventory'],
            'menu'       => ['menu-management.php', 'bi-journal-text', 'Menu Management'],
            'feedback'   => ['feedback.php', 'bi-chat-dots', 'Feedback'],
            'complaints' => ['complaints.php', 'bi-exclamation-triangle', 'Complaints'],
            'reports'    => ['reports.php', 'bi-bar-chart', 'Reports'],
        ];
    }
    return [
        'dashboard'         => ['dashboard.php', 'bi-speedometer2', 'Dashboard'],
        'menu'              => ['menu.php', 'bi-journal-text', "Today's Menu"],
        'feedback'          => ['feedback.php', 'bi-chat-dots', 'Feedback'],
        'complaints'        => ['complaints.php', 'bi-exclamation-triangle', 'Complaints'],
        'complaint-history' => ['complaint-history.php', 'bi-clock-history', 'Complaint History'],
        'profile'           => ['profile.php', 'bi-person', 'Profile'],
    ];
}

function layout_top(string $role, string $title, string $h1, string $active, array $css = []): void {
    require_role($role);
    $name = $_SESSION['name'] ?? ucfirst($role);
    $initial = strtoupper(mb_substr($name, 0, 1));
    $label = $role === 'admin' ? 'Admin menu' : 'Student menu';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - MessMate</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="../css/style.css" rel="stylesheet">
    <link href="../css/dashboard.css" rel="stylesheet">
<?php foreach ($css as $c): ?>
    <link href="../css/<?= e($c) ?>" rel="stylesheet">
<?php endforeach; ?>
</head>
<body>

    <aside class="mm-sidebar" id="sidebar" aria-label="<?= e($label) ?>">
        <a class="mm-logo mm-logo-light" href="dashboard.php">
            <span class="mm-logo-icon"><i class="bi bi-egg-fried"></i></span>
            <span class="mm-logo-text">MessMate</span>
        </a>
        <nav class="nav flex-column">
<?php foreach (layout_nav($role) as $key => $item): ?>
            <a class="nav-link<?= $key === $active ? ' active' : '' ?>" href="<?= e($item[0]) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><i class="bi <?= e($item[1]) ?>"></i> <?= e($item[2]) ?></a>
<?php endforeach; ?>
            <a class="nav-link nav-logout" href="../pages/logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a>
        </nav>
    </aside>
    <div class="mm-sidebar-overlay" id="sidebarOverlay"></div>

    <div class="mm-main">
        <header class="mm-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light d-lg-none" id="sidebarToggle" type="button" aria-label="Open menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1><?= e($h1) ?></h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light position-relative" type="button" aria-label="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger rounded-circle">
                        <span class="visually-hidden">New notifications</span>
                    </span>
                </button>
                <div class="dropdown">
                    <a class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle"
                       href="#" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="mm-avatar"><?= e($initial) ?></span>
                        <span class="d-none d-sm-inline"><?= e($name) ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
<?php if ($role === 'student'): ?>
                        <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
<?php else: ?>
                        <li><span class="dropdown-item-text text-muted small">Signed in as <?= e($name) ?></span></li>
                        <li><hr class="dropdown-divider"></li>
<?php endif; ?>
                        <li><a class="dropdown-item" href="../pages/logout.php"><i class="bi bi-box-arrow-left me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="mm-content">
<?php
}

function layout_bottom(array $scripts = [], string $inline = ''): void {
    $flash = flash_get();
    $f = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;
    ?>
        </main>
    </div>

    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/main.js"></script>
<?php foreach ($scripts as $s): ?>
    <script src="<?= e(strpos($s, 'http') === 0 ? $s : '../js/' . $s) ?>"></script>
<?php endforeach; ?>
<?php if ($inline !== ''): ?>
    <script><?= $inline ?></script>
<?php endif; ?>
<?php if ($flash): ?>
    <script>showToast(<?= json_encode($flash['msg'], $f) ?>, <?= json_encode($flash['type'], $f) ?>);</script>
<?php endif; ?>
</body>
</html>
<?php
}

// ---- Badge helpers ----
function badge_class(string $status): string {
    $map = [
        'Pending' => 'badge-pending', 'In Progress' => 'badge-in-progress', 'Resolved' => 'badge-resolved',
        'Available' => 'badge-available', 'Unavailable' => 'badge-unavailable',
        'Active' => 'badge-resolved', 'Disabled' => 'badge-expired',
        'In Stock' => 'badge-in-stock', 'Low Stock' => 'badge-low-stock', 'Out of Stock' => 'badge-out-of-stock',
        'Near Expiry' => 'badge-near-expiry', 'Expired' => 'badge-expired',
    ];
    return $map[$status] ?? '';
}

function badge(string $status): string {
    return '<span class="badge-status ' . badge_class($status) . '">' . e($status) . '</span>';
}

// Complaint ID jaise "C-1031"
function cid($id): string { return 'C-' . (int)$id; }

// POST handler helper
function redirect_flash(string $to, string $type, string $msg): void {
    flash_set($type, $msg);
    header('Location: ' . $to);
    exit;
}

// "2 days ago" jaisa text
function time_ago(string $datetime): string {
    $diff = time() - strtotime($datetime);
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hour(s) ago';
    if ($diff < 172800) return 'Yesterday, ' . date('g:i A', strtotime($datetime));
    return floor($diff / 86400) . ' days ago';
}

// Ek value wala query helper: one_value($conn, "SELECT COUNT(*) FROM x WHERE a=?", 'i', [5])
function one_value(mysqli $conn, string $sql, string $types = '', array $params = []) {
    $stmt = $conn->prepare($sql);
    if ($params) { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $row = $stmt->get_result()->fetch_row();
    $stmt->close();
    return $row ? $row[0] : null;
}

function all_rows(mysqli $conn, string $sql, string $types = '', array $params = []): array {
    $stmt = $conn->prepare($sql);
    if ($params) { $stmt->bind_param($types, ...$params); }
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
}

// ---- Admin list pages ke helpers ----

// Current GET query string, kuch keys badal ke (filters + pagination ke liye)
function qs(array $override = []): string {
    $q = array_merge($_GET, $override);
    foreach ($q as $k => $v) { if ($v === '' || $v === null) unset($q[$k]); }
    return $q ? '?' . http_build_query($q) : '?';
}

function render_pagination(int $page, int $pages): void {
    if ($pages <= 1) return; ?>
    <nav aria-label="Pages"><ul class="pagination pagination-sm mb-0">
        <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>"><a class="page-link" href="<?= e(qs(['page' => $page - 1])) ?>">Previous</a></li>
        <?php for ($p = 1; $p <= $pages; $p++): ?>
            <li class="page-item<?= $p === $page ? ' active' : '' ?>"><a class="page-link" href="<?= e(qs(['page' => $p])) ?>"><?= $p ?></a></li>
        <?php endfor; ?>
        <li class="page-item<?= $page >= $pages ? ' disabled' : '' ?>"><a class="page-link" href="<?= e(qs(['page' => $page + 1])) ?>">Next</a></li>
    </ul></nav>
<?php }

// Row ko JSON bana ke data-row attribute ke liye
function row_json(array $row): string {
    return e(json_encode($row, JSON_UNESCAPED_UNICODE));
}

// POST handlers ke liye: sirf POST + admin + CSRF
function admin_post_guard(string $backTo): void {
    require_role('admin');
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . $backTo); exit; }
    csrf_check();
}

function valid_date(string $d): bool {
    $x = DateTime::createFromFormat('Y-m-d', $d);
    return $x && $x->format('Y-m-d') === $d;
}
