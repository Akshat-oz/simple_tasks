<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_once '../includes/inventory_helpers.php';
require_role('admin');

$name = $_SESSION['name'] ?? 'Admin';

$students = (int)one_value($conn, "SELECT COUNT(*) FROM users WHERE role = 'student'");
$inventory = get_inventory($conn);
[$low, $near, $expired] = monitor_lists($inventory);
$todayFeedback = (int)one_value($conn, 'SELECT COUNT(*) FROM feedback WHERE feedback_date = CURDATE()');
$pending = (int)one_value($conn, "SELECT COUNT(*) FROM complaints WHERE status = 'Pending'");

$recent = all_rows($conn,
    'SELECT c.complaint_id, u.name, c.complaint_category, c.status
     FROM complaints c JOIN users u ON u.id = c.student_id ORDER BY c.complaint_id DESC LIMIT 4');

// Alerts: expired pehle, phir near expiry, phir low stock (duplicate item ek hi baar)
$alerts = []; $seen = [];
foreach ([['Expired', $expired], ['Near Expiry', $near], ['Low Stock', $low]] as [$label, $list]) {
    foreach ($list as $i) {
        if (isset($seen[$i['item_id']])) continue;
        $seen[$i['item_id']] = true;
        $alerts[] = [$i, $i['status'] === 'Out of Stock' ? 'Out of Stock' : $label];
    }
}
$alerts = array_slice($alerts, 0, 5);

$cards = [
    ['students.php', 'bi-people', '', $students, 'Total Students'],
    ['inventory.php', 'bi-box-seam', '', count($inventory), 'Total Inventory Items'],
    ['stock-monitor.php', 'bi-exclamation-diamond', 'accent', count($low), 'Low Stock Items'],
    ['stock-monitor.php', 'bi-hourglass-split', 'accent', count($near), 'Near Expiry Items'],
    ['feedback.php', 'bi-chat-dots', '', $todayFeedback, "Today's Feedback"],
    ['complaints.php', 'bi-exclamation-triangle', 'accent', $pending, 'Pending Complaints'],
];

layout_top('admin', 'Admin Dashboard', 'Admin Dashboard', 'dashboard');
?>
            <h2 class="mb-1">Welcome back, <?= e($name) ?>!</h2>
            <p class="text-muted mb-4">Overview of the hostel mess today.</p>

            <div class="row g-3 mb-4">
                <?php foreach ($cards as $c): ?>
                <div class="col-sm-6 col-xl-4">
                    <a href="<?= e($c[0]) ?>" class="text-decoration-none">
                        <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                            <div class="mm-icon-box <?= $c[2] ?>"><i class="bi <?= $c[1] ?>"></i></div>
                            <div>
                                <div class="mm-stat-value" data-count="<?= (int)$c[3] ?>">0</div>
                                <div class="mm-stat-label"><?= e($c[4]) ?></div>
                            </div>
                        </div></div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row g-3">
                <div class="col-xl-7">
                    <div class="card h-100">
                        <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Complaints</h5>
                            <a href="complaints.php" class="text-decoration-none small fw-medium">View all</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead><tr><th>ID</th><th>Student</th><th>Category</th><th>Status</th></tr></thead>
                                <tbody>
                                <?php if (!$recent): ?>
                                    <tr><td colspan="4" class="text-center text-muted py-4">No complaints yet.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($recent as $r): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e(cid($r['complaint_id'])) ?></td>
                                        <td><?= e($r['name']) ?></td>
                                        <td><?= e($r['complaint_category']) ?></td>
                                        <td><?= badge($r['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="card h-100">
                        <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Stock &amp; Expiry Alerts</h5>
                            <a href="stock-monitor.php" class="text-decoration-none small fw-medium">View all alerts</a>
                        </div>
                        <ul class="list-group list-group-flush">
                        <?php if (!$alerts): ?>
                            <li class="list-group-item py-3 text-muted">All stock is in good condition.</li>
                        <?php endif; ?>
                        <?php foreach ($alerts as [$i, $label]): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="fw-medium"><?= e($i['item_name']) ?></div>
                                    <small class="text-muted">
                                        <?= $label === 'Low Stock' || $label === 'Out of Stock'
                                            ? e(fmt_qty($i['quantity']) . ' ' . $i['unit'] . ' left')
                                            : e(expiry_note($i['expiry_date'])) ?>
                                    </small>
                                </div>
                                <?= badge($label) ?>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
<?php layout_bottom(['dashboard.js']); ?>
