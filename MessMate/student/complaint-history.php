<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('student');

$status = $_GET['status'] ?? 'all';
if (!in_array($status, ['Pending', 'In Progress', 'Resolved'], true)) { $status = 'all'; }

$sql = 'SELECT complaint_id, complaint_category, meal_type, complaint_date, description, status, admin_response
        FROM complaints WHERE student_id = ?';
$types = 'i'; $params = [(int)$_SESSION['user_id']];
if ($status !== 'all') { $sql .= ' AND status = ?'; $types .= 's'; $params[] = $status; }
$sql .= ' ORDER BY complaint_id DESC';
$rows = all_rows($conn, $sql, $types, $params);

// "View Details" button: modal ka data data-* attributes me jata hai
function view_button(array $r): string {
    return '<button type="button" class="btn btn-sm btn-outline-primary btn-view" data-bs-toggle="modal" data-bs-target="#detailsModal"'
        . ' data-id="' . e(cid($r['complaint_id'])) . '"'
        . ' data-status="' . e($r['status']) . '"'
        . ' data-status-class="' . e(badge_class($r['status'])) . '"'
        . ' data-category="' . e($r['complaint_category']) . '"'
        . ' data-meal="' . e($r['meal_type']) . '"'
        . ' data-date="' . e(date('d M Y', strtotime($r['complaint_date']))) . '"'
        . ' data-description="' . e($r['description']) . '"'
        . ' data-response="' . e($r['admin_response'] ?? '') . '">'
        . '<i class="bi bi-eye me-1"></i>View Details</button>';
}

layout_top('student', 'Complaint History', 'Complaint History', 'complaint-history');
?>
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <h2 class="mb-1">My Complaints</h2>
                    <p class="text-muted mb-0">Track the status of every complaint you have submitted.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <form method="get" action="complaint-history.php" id="filterForm">
                        <label for="statusFilter" class="visually-hidden">Filter by status</label>
                        <select class="form-select" id="statusFilter" name="status">
                            <option value="all">All statuses</option>
                            <?php foreach (['Pending', 'In Progress', 'Resolved'] as $s): ?>
                                <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <noscript><button class="btn btn-outline-primary mt-2" type="submit">Apply</button></noscript>
                    </form>
                    <a href="complaints.php" class="btn btn-primary"><i class="bi bi-plus-circle me-2"></i>New Complaint</a>
                </div>
            </div>

            <?php if (!$rows): ?>
            <div class="mm-empty" id="emptyState">
                <i class="bi bi-inbox"></i>
                <p class="mt-2 mb-0"><?= $status === 'all' ? 'You have not submitted any complaints yet.' : 'No complaints found for this status.' ?></p>
            </div>
            <?php else: ?>

            <div class="card d-none d-md-block">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Complaint ID</th><th>Category</th><th>Meal</th><th>Date</th>
                                <th>Description</th><th>Status</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="complaintTableBody">
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td class="fw-semibold"><?= e(cid($r['complaint_id'])) ?></td>
                                <td><?= e($r['complaint_category']) ?></td>
                                <td><?= e($r['meal_type']) ?></td>
                                <td><?= e(date('d M Y', strtotime($r['complaint_date']))) ?></td>
                                <td><?= e(mb_strimwidth($r['description'], 0, 50, '...')) ?></td>
                                <td><?= badge($r['status']) ?></td>
                                <td><?= view_button($r) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-md-none" id="complaintCards">
                <?php foreach ($rows as $r): ?>
                <div class="card mb-2"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong><?= e(cid($r['complaint_id'])) ?></strong><?= badge($r['status']) ?>
                    </div>
                    <div class="text-muted small mb-2"><?= e($r['complaint_category']) ?> &middot; <?= e($r['meal_type']) ?> &middot; <?= e(date('d M Y', strtotime($r['complaint_date']))) ?></div>
                    <p class="mb-2"><?= e(mb_strimwidth($r['description'], 0, 80, '...')) ?></p>
                    <?= view_button($r) ?>
                </div></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

    <!-- ===== COMPLAINT DETAILS MODAL ===== -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel">Complaint <span id="detailId">C-0000</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Status</span>
                        <span id="detailStatus" class="badge-status badge-pending">Pending</span>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-4"><small class="text-muted d-block">Category</small><span id="detailCategory" class="fw-medium">-</span></div>
                        <div class="col-4"><small class="text-muted d-block">Meal</small><span id="detailMeal" class="fw-medium">-</span></div>
                        <div class="col-4"><small class="text-muted d-block">Date</small><span id="detailDate" class="fw-medium">-</span></div>
                    </div>
                    <h6>Description</h6>
                    <p id="detailDescription" class="mb-3">-</p>
                    <h6>Admin Response</h6>
                    <div class="p-3 rounded border bg-light" id="detailResponse">-</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

<?php layout_bottom(['complaint-history.js']); ?>
