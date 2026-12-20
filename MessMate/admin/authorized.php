<?php
// Authorized List: sirf is list ke hostel/mess students hi register kar sakte hain.
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('admin');

$hostels = ['Boys Hostel A', 'Boys Hostel B', 'Girls Hostel'];
$q      = trim($_GET['q'] ?? '');
$filter = $_GET['reg'] ?? 'all';
if (!in_array($filter, ['all', 'registered', 'pending', 'blocked'], true)) { $filter = 'all'; }

$where = ' WHERE 1=1'; $types = ''; $params = [];
if ($q !== '') {
    $where .= ' AND (h.name LIKE ? OR h.student_id LIKE ? OR h.phone LIKE ?)';
    $like = '%' . $q . '%'; $types .= 'sss'; array_push($params, $like, $like, $like);
}
if ($filter === 'registered') { $where .= ' AND h.user_id IS NOT NULL'; }
if ($filter === 'pending')    { $where .= " AND h.user_id IS NULL AND h.status = 'Allowed'"; }
if ($filter === 'blocked')    { $where .= " AND h.status = 'Blocked'"; }

$perPage = 10;
$total = (int)one_value($conn, 'SELECT COUNT(*) FROM hostel_students h' . $where, $types, $params);
$pages = max(1, (int)ceil($total / $perPage));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
$offset = ($page - 1) * $perPage;

$rows = all_rows($conn,
    'SELECT h.id, h.student_id, h.name, h.phone, h.hostel, h.room, h.status, h.user_id, h.added_at
     FROM hostel_students h' . $where . ' ORDER BY h.added_at DESC, h.id DESC LIMIT ' . $perPage . ' OFFSET ' . $offset, $types, $params);

$cAll  = (int)one_value($conn, 'SELECT COUNT(*) FROM hostel_students');
$cReg  = (int)one_value($conn, 'SELECT COUNT(*) FROM hostel_students WHERE user_id IS NOT NULL');
$cWait = (int)one_value($conn, "SELECT COUNT(*) FROM hostel_students WHERE user_id IS NULL AND status = 'Allowed'");

layout_top('admin', 'Authorized List', 'Authorized List', 'authorized', ['admin.css']);
?>
            <h2 class="mb-1">Authorized Hostel Students</h2>
            <p class="text-muted mb-4">Only students in this list can create an account. They verify with Student ID + the phone number you enter here.</p>

            <div class="row g-3 mb-4">
                <div class="col-4"><div class="card p-3 text-center"><div class="fs-4 fw-semibold"><?= $cAll ?></div><small class="text-muted">In list</small></div></div>
                <div class="col-4"><div class="card p-3 text-center"><div class="fs-4 fw-semibold"><?= $cReg ?></div><small class="text-muted">Registered</small></div></div>
                <div class="col-4"><div class="card p-3 text-center"><div class="fs-4 fw-semibold"><?= $cWait ?></div><small class="text-muted">Not yet registered</small></div></div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-7">
                    <div class="card h-100"><div class="card-body">
                        <h5 class="mb-3"><i class="bi bi-person-plus me-2"></i>Add one student</h5>
                        <form action="authorized_action.php" method="post" class="row g-2">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="add">
                            <div class="col-md-6"><input type="text" class="form-control" name="student_id" placeholder="Student ID / Roll No" maxlength="30" required></div>
                            <div class="col-md-6"><input type="text" class="form-control" name="name" placeholder="Full name" maxlength="100" required></div>
                            <div class="col-md-6"><input type="tel" class="form-control" name="phone" placeholder="Phone (10 digits)" pattern="[0-9]{10}" required></div>
                            <div class="col-md-3">
                                <select class="form-select" name="hostel" required>
                                    <option value="" selected disabled>Hostel</option>
                                    <?php foreach ($hostels as $h): ?><option value="<?= e($h) ?>"><?= e($h) ?></option><?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3"><input type="text" class="form-control" name="room" placeholder="Room" maxlength="20" required></div>
                            <div class="col-12"><button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg me-1"></i>Add to list</button></div>
                        </form>
                    </div></div>
                </div>
                <div class="col-lg-5">
                    <div class="card h-100"><div class="card-body">
                        <h5 class="mb-2"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Import CSV</h5>
                        <p class="small text-muted mb-2">Columns (with header row): <code>student_id,name,phone,hostel,room</code>. Existing IDs are skipped. Hostel must be one of: <?= e(implode(', ', $hostels)) ?>.</p>
                        <form action="authorized_action.php" method="post" enctype="multipart/form-data">
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <input type="hidden" name="action" value="import">
                            <input type="file" class="form-control mb-2" name="csv" accept=".csv,text/csv" required>
                            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-upload me-1"></i>Import</button>
                        </form>
                    </div></div>
                </div>
            </div>

            <form method="get" action="authorized.php" class="row g-2 mb-3" data-autosubmit>
                <div class="col-md-7 col-lg-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search by name, ID or phone" aria-label="Search authorized students">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
                <div class="col-md-5 col-lg-3">
                    <select class="form-select" name="reg" aria-label="Filter">
                        <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All</option>
                        <option value="registered" <?= $filter === 'registered' ? 'selected' : '' ?>>Registered</option>
                        <option value="pending" <?= $filter === 'pending' ? 'selected' : '' ?>>Not yet registered</option>
                        <option value="blocked" <?= $filter === 'blocked' ? 'selected' : '' ?>>Blocked</option>
                    </select>
                </div>
            </form>

            <?php if (!$rows): ?>
            <div class="mm-empty"><i class="bi bi-shield-check"></i><p class="mt-2 mb-0">No students in the list yet. Add one above or import a CSV.</p></div>
            <?php else: ?>
            <div class="card">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead><tr><th>Student ID</th><th>Name</th><th>Phone</th><th>Hostel / Room</th><th>Account</th><th>Access</th><th>Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($rows as $r):
                            $json = row_json(['id' => (int)$r['id'], 'student_id' => $r['student_id'], 'name' => $r['name'], 'phone' => $r['phone'], 'hostel' => $r['hostel'], 'room' => $r['room']]); ?>
                            <tr>
                                <td class="fw-semibold"><?= e($r['student_id']) ?></td>
                                <td><?= e($r['name']) ?></td>
                                <td><?= e($r['phone']) ?></td>
                                <td><?= e(trim($r['hostel'] . ' / ' . $r['room'], ' /')) ?></td>
                                <td><?= $r['user_id'] ? '<span class="badge-status badge-resolved">Registered</span>' : '<span class="badge-status badge-pending">Not yet</span>' ?></td>
                                <td><?= $r['status'] === 'Allowed' ? '<span class="badge-status badge-resolved">Allowed</span>' : '<span class="badge-status badge-expired">Blocked</span>' ?></td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal" data-row="<?= $json ?>" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <form action="authorized_action.php" method="post" class="d-inline">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="<?= $r['status'] === 'Allowed' ? 'Block' : 'Allow' ?>" aria-label="<?= $r['status'] === 'Allowed' ? 'Block' : 'Allow' ?>">
                                            <i class="bi <?= $r['status'] === 'Allowed' ? 'bi-slash-circle' : 'bi-check-circle' ?>"></i>
                                        </button>
                                    </form>
                                    <form action="authorized_action.php" method="post" class="d-inline" onsubmit="return confirm('Remove this student from the authorized list? Their existing account (if any) is not deleted.');">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove" aria-label="Remove"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">Showing <?= $offset + 1 ?>-<?= $offset + count($rows) ?> of <?= $total ?></small>
                    <?php render_pagination($page, $pages); ?>
                </div>
            </div>
            <?php endif; ?>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
            <form action="authorized_action.php" method="post">
                <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="">
                <div class="modal-header"><h5 class="modal-title" id="editModalLabel">Edit authorized student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                <div class="modal-body"><div class="row g-3">
                    <div class="col-12"><label class="form-label">Student ID</label><input type="text" class="form-control" name="student_id" readonly></div>
                    <div class="col-12"><label class="form-label">Full name</label><input type="text" class="form-control" name="name" maxlength="100" required></div>
                    <div class="col-12"><label class="form-label">Phone</label><input type="tel" class="form-control" name="phone" pattern="[0-9]{10}" required></div>
                    <div class="col-md-6"><label class="form-label">Hostel</label>
                        <select class="form-select" name="hostel" required><?php foreach ($hostels as $h): ?><option value="<?= e($h) ?>"><?= e($h) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-6"><label class="form-label">Room</label><input type="text" class="form-control" name="room" maxlength="20" required></div>
                </div></div>
                <div class="modal-footer"><button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button></div>
            </form>
        </div></div>
    </div>
<?php
layout_bottom([], <<<'JS'
document.getElementById('editModal').addEventListener('show.bs.modal', function (ev) {
    var row = JSON.parse(ev.relatedTarget.getAttribute('data-row'));
    var f = this.querySelector('form');
    ['id', 'student_id', 'name', 'phone', 'hostel', 'room'].forEach(function (k) { f.elements[k].value = row[k]; });
});
JS);
