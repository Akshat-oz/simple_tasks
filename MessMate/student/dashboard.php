<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_once '../includes/menu_helpers.php';
require_role('student');

$uid  = (int)$_SESSION['user_id'];
$name = $_SESSION['name'] ?? 'Student';

$todayMenu = get_menu_between($conn, date('Y-m-d'), date('Y-m-d'));
$mealsToday = count($todayMenu);
$feedbackCount = (int)one_value($conn, 'SELECT COUNT(*) FROM feedback WHERE student_id = ?', 'i', [$uid]);
$active   = (int)one_value($conn, "SELECT COUNT(*) FROM complaints WHERE student_id = ? AND status IN ('Pending','In Progress')", 'i', [$uid]);
$resolved = (int)one_value($conn, "SELECT COUNT(*) FROM complaints WHERE student_id = ? AND status = 'Resolved'", 'i', [$uid]);

// Recent activity: feedback + complaints milake latest 4
$activity = all_rows($conn,
    "(SELECT 'feedback' AS kind, CONCAT('You rated ', meal_type, ' ', rating, ' star(s)') AS msg, created_at AS act_time
        FROM feedback WHERE student_id = ?)
     UNION ALL
     (SELECT 'complaint', CONCAT('Complaint #C-', complaint_id, IF(status='Resolved',' was marked Resolved',' submitted'), ' (', complaint_category, ')'), created_at
        FROM complaints WHERE student_id = ?)
     ORDER BY act_time DESC LIMIT 4", 'ii', [$uid, $uid]);

$recentComplaints = all_rows($conn,
    'SELECT complaint_id, complaint_category, status FROM complaints WHERE student_id = ? ORDER BY complaint_id DESC LIMIT 3', 'i', [$uid]);

layout_top('student', 'Student Dashboard', 'Dashboard', 'dashboard');
?>
            <h2 class="mb-1">Welcome back, <?= e($name) ?>!</h2>
            <p class="text-muted mb-4">Here is what is happening in your mess today.</p>

            <div class="row g-3 mb-4">
                <?php
                $cards = [
                    ['bi-egg-fried', '', $mealsToday, "Today's Meals"],
                    ['bi-chat-dots', '', $feedbackCount, 'Feedback Submitted'],
                    ['bi-exclamation-triangle', 'accent', $active, 'Active Complaints'],
                    ['bi-check-circle', '', $resolved, 'Resolved Complaints'],
                ];
                foreach ($cards as $c): ?>
                <div class="col-sm-6 col-xl-3">
                    <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box <?= $c[1] ?>"><i class="bi <?= $c[0] ?>"></i></div>
                        <div>
                            <div class="mm-stat-value" data-count="<?= (int)$c[2] ?>">0</div>
                            <div class="mm-stat-label"><?= e($c[3]) ?></div>
                        </div>
                    </div></div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Today's Menu</h4>
                <a href="menu.php" class="text-decoration-none fw-medium">View full menu</a>
            </div>
            <div class="row g-3 mb-4"><?php render_today_cards($todayMenu); ?></div>

            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="card h-100">
                        <div class="card-header bg-white border-0 pt-3"><h5 class="mb-0">Recent Activity</h5></div>
                        <ul class="list-group list-group-flush">
                        <?php if (!$activity): ?>
                            <li class="list-group-item py-3 text-muted">No activity yet. Give feedback or report a problem to get started.</li>
                        <?php endif; ?>
                        <?php foreach ($activity as $a): ?>
                            <li class="list-group-item d-flex gap-3 py-3">
                                <div class="mm-icon-box <?= $a['kind'] === 'complaint' ? 'accent' : '' ?>">
                                    <i class="bi <?= $a['kind'] === 'complaint' ? 'bi-exclamation-triangle' : 'bi-chat-dots' ?>"></i>
                                </div>
                                <div>
                                    <div class="fw-medium"><?= e($a['msg']) ?></div>
                                    <small class="text-muted"><?= e(time_ago($a['act_time'])) ?></small>
                                </div>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card h-100">
                        <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Complaint Status</h5>
                            <a href="complaint-history.php" class="text-decoration-none small fw-medium">View all</a>
                        </div>
                        <ul class="list-group list-group-flush">
                        <?php if (!$recentComplaints): ?>
                            <li class="list-group-item py-3 text-muted">You have not reported any complaints.</li>
                        <?php endif; ?>
                        <?php foreach ($recentComplaints as $c): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <div>
                                    <div class="fw-medium">#<?= e(cid($c['complaint_id'])) ?></div>
                                    <small class="text-muted"><?= e($c['complaint_category']) ?></small>
                                </div>
                                <?= badge($c['status']) ?>
                            </li>
                        <?php endforeach; ?>
                        </ul>
                        <div class="card-body pt-0">
                            <a href="complaints.php" class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle me-2"></i>Report a Problem
                            </a>
                        </div>
                    </div>
                </div>
            </div>
<?php layout_bottom(['dashboard.js']); ?>
