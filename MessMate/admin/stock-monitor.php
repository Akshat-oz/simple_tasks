<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_once '../includes/inventory_helpers.php';
require_role('admin');

[$low, $near, $expired] = monitor_lists(get_inventory($conn));

layout_top('admin', 'Stock & Expiry Monitor', 'Stock & Expiry Monitor', 'inventory', ['admin.css']);

function monitor_empty(string $msg): void {
    echo '<tr><td colspan="6" class="text-center text-muted py-4">' . e($msg) . '</td></tr>';
}
?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Stock &amp; Expiry Monitoring</h2>
                    <p class="text-muted mb-0">Items that need attention right now.</p>
                </div>
                <a href="inventory.php" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Inventory
                </a>
            </div>

            <?php if ($expired): ?>
                <div id="summaryAlert" class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-x-octagon-fill"></i>
                    <span><strong><?= count($expired) ?> item(s) have expired.</strong> Remove them from the kitchen and update the inventory.</span>
                </div>
            <?php elseif ($near || $low): ?>
                <div id="summaryAlert" class="alert alert-warning d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Some items need attention soon. Check the lists below.</span>
                </div>
            <?php else: ?>
                <div id="summaryAlert" class="alert alert-success d-flex align-items-center gap-2" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>All stock is in good condition.</span>
                </div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-start border-4 border-warning h-100"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box accent"><i class="bi bi-exclamation-diamond"></i></div>
                        <div><div class="mm-stat-value" id="lowCount"><?= count($low) ?></div><div class="mm-stat-label">Low Stock Items</div></div>
                    </div></div>
                </div>
                <div class="col-md-4">
                    <div class="card border-start border-4 border-warning h-100"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box accent"><i class="bi bi-hourglass-split"></i></div>
                        <div><div class="mm-stat-value" id="nearCount"><?= count($near) ?></div><div class="mm-stat-label">Near Expiry (within 7 days)</div></div>
                    </div></div>
                </div>
                <div class="col-md-4">
                    <div class="card border-start border-4 border-danger h-100"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box text-danger"><i class="bi bi-x-octagon"></i></div>
                        <div><div class="mm-stat-value" id="expiredCount"><?= count($expired) ?></div><div class="mm-stat-label">Expired Items</div></div>
                    </div></div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-x-octagon text-danger me-2"></i>Expired Items</h5>
                    <a href="inventory.php" class="text-decoration-none small fw-medium">Manage in inventory</a>
                </div>
                <div class="table-responsive"><table class="table mb-0">
                    <thead><tr><th>Item</th><th>Category</th><th>Quantity</th><th>Expired On</th><th>Status</th><th>Supplier</th></tr></thead>
                    <tbody>
                    <?php if (!$expired) monitor_empty('No expired items.'); ?>
                    <?php foreach ($expired as $i): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($i['item_name']) ?></td><td><?= e($i['category']) ?></td>
                            <td><?= e(fmt_qty($i['quantity'])) ?> <?= e($i['unit']) ?></td>
                            <td><?= e(date('d M Y', strtotime($i['expiry_date']))) ?></td>
                            <td><span class="badge-status badge-expired"><?= e(expiry_note($i['expiry_date'])) ?></span></td>
                            <td><?= e($i['supplier']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-hourglass-split text-warning me-2"></i>Near Expiry</h5>
                    <a href="inventory.php" class="text-decoration-none small fw-medium">Manage in inventory</a>
                </div>
                <div class="table-responsive"><table class="table mb-0">
                    <thead><tr><th>Item</th><th>Category</th><th>Quantity</th><th>Expiry Date</th><th>Time Left</th><th>Supplier</th></tr></thead>
                    <tbody>
                    <?php if (!$near) monitor_empty('Nothing is close to expiry.'); ?>
                    <?php foreach ($near as $i): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($i['item_name']) ?></td><td><?= e($i['category']) ?></td>
                            <td><?= e(fmt_qty($i['quantity'])) ?> <?= e($i['unit']) ?></td>
                            <td><?= e(date('d M Y', strtotime($i['expiry_date']))) ?></td>
                            <td><span class="badge-status badge-near-expiry"><?= e(expiry_note($i['expiry_date'])) ?></span></td>
                            <td><?= e($i['supplier']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            </div>

            <div class="card">
                <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-exclamation-diamond text-warning me-2"></i>Low Stock Items</h5>
                    <a href="inventory.php" class="text-decoration-none small fw-medium">Manage in inventory</a>
                </div>
                <div class="table-responsive"><table class="table mb-0">
                    <thead><tr><th>Item</th><th>Category</th><th>Quantity Left</th><th>Minimum Level</th><th>Supplier</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (!$low) monitor_empty('No low stock items. Great!'); ?>
                    <?php foreach ($low as $i): $out = (float)$i['quantity'] <= 0; ?>
                        <tr>
                            <td class="fw-semibold"><?= e($i['item_name']) ?></td><td><?= e($i['category']) ?></td>
                            <td><?= e(fmt_qty($i['quantity'])) ?> <?= e($i['unit']) ?></td>
                            <td><?= e(fmt_qty($i['min_stock'])) ?> <?= e($i['unit']) ?></td>
                            <td><?= e($i['supplier']) ?></td>
                            <td><?= badge($out ? 'Out of Stock' : 'Low Stock') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
            </div>
<?php layout_bottom(); ?>
