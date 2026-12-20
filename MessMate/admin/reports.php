<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_once '../includes/inventory_helpers.php';
require_role('admin');

// ---- 1. Feedback: AVG() SQL se ----
$r = all_rows($conn, 'SELECT COUNT(*) AS n, AVG(taste) AS taste, AVG(quality) AS quality, AVG(hygiene) AS hygiene, AVG(quantity) AS quantity FROM feedback')[0];
$avgNum = [];
foreach (['taste', 'quality', 'hygiene', 'quantity'] as $k) { $avgNum[$k] = $r[$k] === null ? 0.0 : (float)$r[$k]; }
$fb = ['n' => (int)$r['n']];
foreach ($avgNum as $k => $v) { $fb[$k] = $fb['n'] ? number_format($v, 1) : '-'; }
$fbInsight = '';
if ($fb['n']) {
    $best = array_search(max($avgNum), $avgNum); $worst = array_search(min($avgNum), $avgNum);
    $fbInsight = 'Best rated: ' . ucfirst($best) . ' (' . number_format($avgNum[$best], 1) . '). '
               . 'Needs attention: ' . ucfirst($worst) . ' (' . number_format($avgNum[$worst], 1) . ').';
}

// ---- 2. Complaints: GROUP BY status ----
$cp = ['Pending' => 0, 'In Progress' => 0, 'Resolved' => 0, 'total' => 0];
foreach (all_rows($conn, 'SELECT status, COUNT(*) AS n FROM complaints GROUP BY status') as $row) {
    $cp[$row['status']] = (int)$row['n']; $cp['total'] += (int)$row['n'];
}
$rate = $cp['total'] ? (int)round($cp['Resolved'] / $cp['total'] * 100) : 0;
$cpInsight = 'Resolution rate: ' . $rate . '% (' . $cp['Resolved'] . ' of ' . $cp['total'] . ' complaints resolved).';

// ---- 3. Inventory: har item ek baar, apne main status se ----
$statusCount = ['In Stock' => 0, 'Low Stock' => 0, 'Out of Stock' => 0, 'Near Expiry' => 0, 'Expired' => 0];
$items = get_inventory($conn);
foreach ($items as $i) { $statusCount[$i['status']]++; }
$iv = [
    'total' => count($items),
    'low' => $statusCount['Low Stock'] + $statusCount['Out of Stock'],
    'near' => $statusCount['Near Expiry'],
    'expired' => $statusCount['Expired'],
];
$attention = count($items) - $statusCount['In Stock'];
$ivInsight = $attention . ' of ' . count($items) . ' items need attention (low stock, expiring soon or expired).';

// Charts ka data JS ko JSON me
$report = json_encode([
    'ratings' => ['labels' => ['Taste', 'Quality', 'Hygiene', 'Quantity'], 'values' => array_map(fn($v) => round($v, 1), array_values($avgNum))],
    'complaints' => [$cp['Pending'], $cp['In Progress'], $cp['Resolved']],
    'inventory' => $statusCount,
], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

layout_top('admin', 'Reports', 'Reports', 'reports', ['admin.css']);
?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Reports &amp; Basic Analytics</h2>
                    <p class="text-muted mb-0">A simple summary of feedback, complaints and inventory.</p>
                </div>
                <button type="button" class="btn btn-outline-primary" id="printBtn">
                    <i class="bi bi-printer me-2"></i>Print Report
                </button>
            </div>

            <!-- ===== FEEDBACK SUMMARY (numbers are filled by reports.js) ===== -->
            <h4 class="mb-3"><i class="bi bi-chat-dots text-accent me-2"></i>Feedback Summary</h4>
            <div class="row g-3 mb-2">
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Average Taste Rating</div>
                        <div class="mm-stat-value"><i class="bi bi-star-fill text-accent fs-5 me-1"></i><span id="fbTaste"><?= e($fb["taste"]) ?></span></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Average Quality Rating</div>
                        <div class="mm-stat-value"><i class="bi bi-star-fill text-accent fs-5 me-1"></i><span id="fbQuality"><?= e($fb["quality"]) ?></span></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Average Hygiene Rating</div>
                        <div class="mm-stat-value"><i class="bi bi-star-fill text-accent fs-5 me-1"></i><span id="fbHygiene"><?= e($fb["hygiene"]) ?></span></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Average Quantity Rating</div>
                        <div class="mm-stat-value"><i class="bi bi-star-fill text-accent fs-5 me-1"></i><span id="fbQuantity"><?= e($fb["quantity"]) ?></span></div>
                    </div></div>
                </div>
            </div>
            <p class="text-muted small mb-4">Based on <strong id="fbCount"><?= (int)$fb["n"] ?></strong> feedback entries. <span id="fbInsight"><?= e($fbInsight) ?></span></p>

            <!-- ===== COMPLAINT SUMMARY ===== -->
            <h4 class="mb-3"><i class="bi bi-exclamation-triangle text-accent me-2"></i>Complaint Summary</h4>
            <div class="row g-3 mb-2">
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Total Complaints</div>
                        <div class="mm-stat-value" id="cpTotal"><?= (int)$cp["total"] ?></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Pending</div>
                        <div class="mm-stat-value" id="cpPending"><?= (int)$cp["Pending"] ?></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">In Progress</div>
                        <div class="mm-stat-value" id="cpInProgress"><?= (int)$cp["In Progress"] ?></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Resolved</div>
                        <div class="mm-stat-value" id="cpResolved"><?= (int)$cp["Resolved"] ?></div>
                    </div></div>
                </div>
            </div>
            <p class="text-muted small mb-4" id="cpInsight"><?= e($cpInsight) ?></p>

            <!-- ===== INVENTORY SUMMARY ===== -->
            <h4 class="mb-3"><i class="bi bi-box-seam text-accent me-2"></i>Inventory Summary</h4>
            <div class="row g-3 mb-2">
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Total Items</div>
                        <div class="mm-stat-value" id="ivTotal"><?= (int)$iv["total"] ?></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Low Stock</div>
                        <div class="mm-stat-value" id="ivLow"><?= (int)$iv["low"] ?></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Near Expiry</div>
                        <div class="mm-stat-value" id="ivNear"><?= (int)$iv["near"] ?></div>
                    </div></div>
                </div>
                <div class="col-6 col-xl-3">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Expired</div>
                        <div class="mm-stat-value" id="ivExpired"><?= (int)$iv["expired"] ?></div>
                    </div></div>
                </div>
            </div>
            <p class="text-muted small mb-4" id="ivInsight"><?= e($ivInsight) ?></p>

            <!-- ===== CHARTS (Chart.js) ===== -->
            <h4 class="mb-3"><i class="bi bi-bar-chart text-accent me-2"></i>Charts</h4>
            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="card h-100"><div class="card-body">
                        <h5 class="mb-3">Average Ratings</h5>
                        <div class="chart-wrap"><canvas id="feedbackChart" aria-label="Bar chart of average ratings" role="img"></canvas></div>
                    </div></div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100"><div class="card-body">
                        <h5 class="mb-3">Complaint Status</h5>
                        <div class="chart-wrap"><canvas id="complaintChart" aria-label="Doughnut chart of complaint status" role="img"></canvas></div>
                    </div></div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100"><div class="card-body">
                        <h5 class="mb-3">Inventory Status</h5>
                        <div class="chart-wrap"><canvas id="inventoryChart" aria-label="Bar chart of inventory stock status" role="img"></canvas></div>
                    </div></div>
                </div>
            </div>
        
<?php layout_bottom(['https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js', 'reports.js'], 'window.MessMateReport = ' . $report . ';'); ?>
