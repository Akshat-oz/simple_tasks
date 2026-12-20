<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('admin');

$statusList = ['Pending', 'In Progress', 'Resolved'];
$categories = ['Taste', 'Quality', 'Hygiene', 'Quantity', 'Food Temperature', 'Foreign Object', 'Other'];

// ---------- Filters (GET) ----------
$q        = trim($_GET['q'] ?? '');
$status   = $_GET['status'] ?? 'all';
$category = $_GET['category'] ?? 'all';
if ($status !== 'all' && !in_array($status, $statusList, true)) { $status = 'all'; }
if ($category !== 'all' && !in_array($category, $categories, true)) { $category = 'all'; }

$sql = "SELECT c.complaint_id, c.complaint_category, c.meal_type, c.complaint_date,
               c.description, c.complaint_image, c.status, c.admin_response,
               u.name, u.student_id, u.hostel, u.room, u.phone
        FROM complaints c
        JOIN users u ON u.id = c.student_id
        WHERE 1=1";
$types  = '';
$params = [];

if ($q !== '') {
    $sql .= " AND (CONCAT('C-', c.complaint_id) LIKE ? OR u.name LIKE ? OR c.description LIKE ?)";
    $like = '%' . $q . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
if ($status !== 'all') {
    $sql .= ' AND c.status = ?';
    $types .= 's';
    $params[] = $status;
}
if ($category !== 'all') {
    $sql .= ' AND c.complaint_category = ?';
    $types .= 's';
    $params[] = $category;
}
$sql .= ' ORDER BY c.complaint_id DESC';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// ---------- Counters (filters se alag, hamesha total) ----------
$counts = ['Pending' => 0, 'In Progress' => 0, 'Resolved' => 0];
$res = $conn->query('SELECT status, COUNT(*) AS n FROM complaints GROUP BY status');
while ($r = $res->fetch_assoc()) {
    $counts[$r['status']] = (int)$r['n'];
}

$hasFilters = ($q !== '' || $status !== 'all' || $category !== 'all');

layout_top('admin', 'Manage Complaints', 'Manage Complaints', 'complaints', ['admin.css']);
?>

            <h2 class="mb-1">Student Complaints</h2>
            <p class="text-muted mb-4">Review each complaint, update its status and reply to the student.</p>

            <!-- ===== STATUS COUNTERS (database se) ===== -->
            <div class="row g-3 mb-4">
                <div class="col-sm-4">
                    <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box accent"><i class="bi bi-hourglass-split"></i></div>
                        <div>
                            <div class="mm-stat-value" id="countPending"><?= $counts['Pending'] ?></div>
                            <div class="mm-stat-label">Pending</div>
                        </div>
                    </div></div>
                </div>
                <div class="col-sm-4">
                    <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box"><i class="bi bi-tools"></i></div>
                        <div>
                            <div class="mm-stat-value" id="countInProgress"><?= $counts['In Progress'] ?></div>
                            <div class="mm-stat-label">In Progress</div>
                        </div>
                    </div></div>
                </div>
                <div class="col-sm-4">
                    <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                        <div class="mm-icon-box"><i class="bi bi-check-circle"></i></div>
                        <div>
                            <div class="mm-stat-value" id="countResolved"><?= $counts['Resolved'] ?></div>
                            <div class="mm-stat-label">Resolved</div>
                        </div>
                    </div></div>
                </div>
            </div>

            <!-- ===== SEARCH AND FILTERS (GET form: page reload hota hai) ===== -->
            <form method="get" action="complaints.php" class="row g-2 mb-3" id="filterForm">
                <div class="col-md-6 col-lg-4">
                    <label for="searchInput" class="visually-hidden">Search complaints</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control" id="searchInput" name="q"
                               value="<?= e($q) ?>" placeholder="Search ID, student or description">
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="statusFilter" class="visually-hidden">Filter by status</label>
                    <select class="form-select" id="statusFilter" name="status">
                        <option value="all">All status</option>
                        <?php foreach ($statusList as $s): ?>
                            <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-3">
                    <label for="categoryFilter" class="visually-hidden">Filter by category</label>
                    <select class="form-select" id="categoryFilter" name="category">
                        <option value="all">All categories</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-2"></i>Apply</button>
                    <a href="complaints.php" class="btn btn-outline-primary" id="clearFilters">
                        <i class="bi bi-x-circle me-2"></i>Clear filters
                    </a>
                </div>
            </form>

            <!-- ===== COMPLAINTS TABLE ===== -->
            <?php if ($rows): ?>
            <div class="card" id="tableCard">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Complaint ID</th><th>Student</th><th>Category</th><th>Meal</th>
                                <th>Date</th><th>Description</th><th>Status</th><th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="complaintTableBody">
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <td class="fw-semibold">C-<?= (int)$r['complaint_id'] ?></td>
                                <td><?= e($r['name']) ?></td>
                                <td><?= e($r['complaint_category']) ?></td>
                                <td><?= e($r['meal_type']) ?></td>
                                <td><?= e(date('d M Y', strtotime($r['complaint_date']))) ?></td>
                                <td><?= e(mb_strimwidth($r['description'], 0, 60, '...')) ?></td>
                                <td><?= badge($r['status']) ?></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary btn-view"
                                            data-bs-toggle="modal" data-bs-target="#detailsModal"
                                            data-id="<?= (int)$r['complaint_id'] ?>"
                                            data-status="<?= e($r['status']) ?>"
                                            data-category="<?= e($r['complaint_category']) ?>"
                                            data-meal="<?= e($r['meal_type']) ?>"
                                            data-date="<?= e(date('d M Y', strtotime($r['complaint_date']))) ?>"
                                            data-description="<?= e($r['description']) ?>"
                                            data-response="<?= e($r['admin_response'] ?? '') ?>"
                                            data-image="<?= e($r['complaint_image'] ? '../uploads/' . basename($r['complaint_image']) : '') ?>"
                                            data-name="<?= e($r['name']) ?>"
                                            data-student-id="<?= e($r['student_id']) ?>"
                                            data-hostel="<?= e(trim(($r['hostel'] ?? '') . ' / ' . ($r['room'] ?? ''), ' /')) ?>"
                                            data-phone="<?= e($r['phone'] ?? '') ?>">
                                        <i class="bi bi-eye me-1"></i>View
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white">
                    <small class="text-muted" id="resultInfo">Showing <?= count($rows) ?> complaint(s)</small>
                </div>
            </div>
            <?php else: ?>
            <div class="mm-empty" id="emptyState">
                <i class="bi bi-inbox"></i>
                <p class="mt-2 mb-0">
                    <?= $hasFilters ? 'No complaints match your search or filters.' : 'No complaints have been submitted yet.' ?>
                </p>
            </div>
            <?php endif; ?>
        
    <!-- ===== COMPLAINT DETAILS MODAL ===== -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsModalLabel">Complaint <span id="dId">C-0000</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="responseForm" action="complaint_update.php" method="post" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="complaint_id" id="complaintIdField" value="">

                    <div class="modal-body">
                        <div class="row g-4">

                            <!-- Left: complaint + student -->
                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted">Current status</span>
                                    <span id="dStatus" class="badge-status badge-pending">Pending</span>
                                </div>

                                <h6>Complaint information</h6>
                                <div class="row g-2 mb-3">
                                    <div class="col-4"><small class="text-muted d-block">Category</small><span id="dCategory" class="fw-medium">-</span></div>
                                    <div class="col-4"><small class="text-muted d-block">Meal</small><span id="dMeal" class="fw-medium">-</span></div>
                                    <div class="col-4"><small class="text-muted d-block">Date</small><span id="dDate" class="fw-medium">-</span></div>
                                </div>

                                <h6>Description</h6>
                                <p id="dDescription" class="mb-3">-</p>

                                <h6>Student information</h6>
                                <div class="row g-2">
                                    <div class="col-6"><small class="text-muted d-block">Name</small><span id="dStudentName" class="fw-medium">-</span></div>
                                    <div class="col-6"><small class="text-muted d-block">Student ID</small><span id="dStudentId" class="fw-medium">-</span></div>
                                    <div class="col-6"><small class="text-muted d-block">Hostel / Room</small><span id="dHostel" class="fw-medium">-</span></div>
                                    <div class="col-6"><small class="text-muted d-block">Phone</small><span id="dPhone" class="fw-medium">-</span></div>
                                </div>
                            </div>

                            <!-- Right: photo + admin response -->
                            <div class="col-md-6">
                                <h6>Uploaded photo</h6>
                                <img src="" alt="Photo uploaded by the student with the complaint" id="dImage" class="img-fluid rounded border mb-2 d-none">
                                <p id="dNoImage" class="text-muted small mb-3">No photo was uploaded with this complaint.</p>

                                <label for="adminResponse" class="form-label fw-semibold mt-2">Admin response</label>
                                <textarea class="form-control" id="adminResponse" name="admin_response" rows="5"
                                          placeholder="Write a reply for the student..."></textarea>
                                <div class="invalid-feedback">Please write a response before marking the complaint as resolved.</div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer flex-wrap">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-outline-primary" name="action" value="save_response">
                            <i class="bi bi-chat-left-text me-1"></i>Save Response
                        </button>
                        <button type="submit" class="btn btn-warning" name="action" value="in_progress" id="markProgressBtn">
                            <i class="bi bi-tools me-1"></i>Mark In Progress
                        </button>
                        <button type="submit" class="btn btn-primary" name="action" value="resolved" id="markResolvedBtn">
                            <i class="bi bi-check-circle me-1"></i>Mark Resolved
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php layout_bottom(['complaint-admin.js']); ?>
