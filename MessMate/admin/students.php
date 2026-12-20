<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('admin');

$hostels = ['Boys Hostel A', 'Boys Hostel B', 'Girls Hostel'];
$q      = trim($_GET['q'] ?? '');
$hostel = $_GET['hostel'] ?? 'all';
$status = $_GET['status'] ?? 'all';
if ($hostel !== 'all' && !in_array($hostel, $hostels, true)) { $hostel = 'all'; }
if (!in_array($status, ['all', 'Active', 'Disabled'], true)) { $status = 'all'; }

$where = " WHERE role = 'student'"; $types = ''; $params = [];
if ($q !== '') {
    $where .= ' AND (name LIKE ? OR student_id LIKE ? OR email LIKE ?)';
    $like = '%' . $q . '%'; $types .= 'sss'; array_push($params, $like, $like, $like);
}
if ($hostel !== 'all') { $where .= ' AND hostel = ?'; $types .= 's'; $params[] = $hostel; }
if ($status !== 'all') { $where .= ' AND status = ?'; $types .= 's'; $params[] = $status; }

$perPage = 10;
$total = (int)one_value($conn, 'SELECT COUNT(*) FROM users' . $where, $types, $params);
$pages = max(1, (int)ceil($total / $perPage));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
$offset = ($page - 1) * $perPage;

$students = all_rows($conn,
    'SELECT id, student_id, name, email, phone, hostel, room, status, created_at FROM users' . $where .
    ' ORDER BY created_at DESC, id DESC LIMIT ' . $perPage . ' OFFSET ' . $offset, $types, $params);

layout_top('admin', 'Manage Students', 'Manage Students', 'students', ['admin.css']);
?>
            <h2 class="mb-1">Students</h2>
            <p class="text-muted mb-4">View, edit, disable or remove registered students.</p>

            <form method="get" action="students.php" class="row g-2 mb-3" data-autosubmit>
                <div class="col-md-6 col-lg-5">
                    <label for="searchInput" class="visually-hidden">Search students</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control" id="searchInput" name="q" value="<?= e($q) ?>" placeholder="Search by name, ID or email">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-3">
                    <label for="hostelFilter" class="visually-hidden">Filter by hostel</label>
                    <select class="form-select" id="hostelFilter" name="hostel">
                        <option value="all">All hostels</option>
                        <?php foreach ($hostels as $h): ?>
                            <option value="<?= e($h) ?>" <?= $hostel === $h ? 'selected' : '' ?>><?= e($h) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="statusFilter" class="visually-hidden">Filter by status</label>
                    <select class="form-select" id="statusFilter" name="status">
                        <option value="all">All status</option>
                        <option value="Active" <?= $status === 'Active' ? 'selected' : '' ?>>Active</option>
                        <option value="Disabled" <?= $status === 'Disabled' ? 'selected' : '' ?>>Disabled</option>
                    </select>
                </div>
            </form>

            <?php if (!$students): ?>
            <div class="mm-empty" id="emptyState">
                <i class="bi bi-people"></i>
                <p class="mt-2 mb-0">No students match your search.</p>
            </div>
            <?php else: ?>
            <div class="card" id="tableCard">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Student ID</th><th>Name</th><th>Email</th><th>Hostel</th>
                                <th>Room</th><th>Status</th><th>Registered</th><th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="studentTableBody">
                        <?php foreach ($students as $s):
                            $row = [
                                'id' => (int)$s['id'], 'student_id' => $s['student_id'], 'name' => $s['name'],
                                'email' => $s['email'], 'phone' => $s['phone'], 'hostel' => $s['hostel'], 'room' => $s['room'],
                                'status' => $s['status'], 'status_class' => badge_class($s['status']),
                                'hostel_room' => trim(($s['hostel'] ?? '') . ' / ' . ($s['room'] ?? ''), ' /'),
                                'date' => date('d M Y', strtotime($s['created_at'])),
                            ];
                            $json = row_json($row); ?>
                            <tr>
                                <td class="fw-semibold"><?= e($s['student_id']) ?></td>
                                <td><?= e($s['name']) ?></td>
                                <td><?= e($s['email']) ?></td>
                                <td><?= e($s['hostel']) ?></td>
                                <td><?= e($s['room']) ?></td>
                                <td><?= badge($s['status']) ?></td>
                                <td><?= e(date('d M Y', strtotime($s['created_at']))) ?></td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewModal" data-row="<?= $json ?>" title="View" aria-label="View"><i class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal" data-row="<?= $json ?>" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <form action="student_action.php" method="post" class="d-inline">
                                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="toggle">
                                        <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="<?= $s['status'] === 'Active' ? 'Disable' : 'Enable' ?>" aria-label="<?= $s['status'] === 'Active' ? 'Disable' : 'Enable' ?>">
                                            <i class="bi <?= $s['status'] === 'Active' ? 'bi-person-slash' : 'bi-person-check' ?>"></i>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-row="<?= $json ?>" title="Delete" aria-label="Delete"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted" id="tableInfo">Showing <?= $offset + 1 ?>-<?= $offset + count($students) ?> of <?= $total ?> students</small>
                    <?php render_pagination($page, $pages); ?>
                </div>
            </div>
            <?php endif; ?>

    <!-- ===== VIEW STUDENT MODAL ===== -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Student Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 data-view="name" class="mb-1">-</h4>
                    <span data-view-badge="status" class="badge-status mb-3 d-inline-block">Active</span>
                    <div class="row g-3">
                        <div class="col-6"><small class="text-muted d-block">Student ID</small><span data-view="student_id" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Phone</small><span data-view="phone" class="fw-medium">-</span></div>
                        <div class="col-12"><small class="text-muted d-block">Email</small><span data-view="email" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Hostel / Room</small><span data-view="hostel_room" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Registered On</small><span data-view="date" class="fw-medium">-</span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    
    <!-- ===== EDIT STUDENT MODAL ===== -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editForm" action="student_action.php" method="post" class="needs-validation" data-custom="true" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel">Edit Student</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="edit_student_id" class="form-label">Student ID</label>
                                <input type="text" class="form-control" id="edit_student_id" name="student_id" readonly>
                            </div>
                            <div class="col-12">
                                <label for="edit_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="edit_name" name="name" required>
                                <div class="invalid-feedback">Please enter the name.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit_email" name="email" required>
                                <div class="invalid-feedback">Enter a valid email.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="edit_phone" name="phone" pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Enter a 10-digit number.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_hostel" class="form-label">Hostel</label>
                                <select class="form-select" id="edit_hostel" name="hostel" required>
                                    <option value="Boys Hostel A">Boys Hostel A</option>
                                    <option value="Boys Hostel B">Boys Hostel B</option>
                                    <option value="Girls Hostel">Girls Hostel</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_room" class="form-label">Room</label>
                                <input type="text" class="form-control" id="edit_room" name="room" required>
                                <div class="invalid-feedback">Enter the room number.</div>
                            </div>
                            <div class="col-12">
                                <label for="edit_status" class="form-label">Account Status</label>
                                <select class="form-select" id="edit_status" name="status" required>
                                    <option value="Active">Active</option>
                                    <option value="Disabled">Disabled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <!-- ===== DELETE CONFIRMATION MODAL ===== -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mm-icon-box mx-auto mb-3 text-danger"><i class="bi bi-trash"></i></div>
                    <h5 id="deleteModalLabel">Delete student?</h5>
                    <p class="text-muted mb-4">
                        <strong data-view="name" id="deleteName">This student</strong> will be removed permanently.
                        You can also use the Disable button to keep the record.
                    </p>
                    <form action="student_action.php" method="post" class="d-flex justify-content-center gap-2">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
<?php layout_bottom(['admin-crud.js']); ?>
