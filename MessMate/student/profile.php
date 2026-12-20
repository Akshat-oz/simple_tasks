<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('student');

$u = all_rows($conn, 'SELECT name, student_id, email, phone, hostel, room, status, created_at, last_login FROM users WHERE id = ?', 'i', [(int)$_SESSION['user_id']])[0] ?? null;
if (!$u) { header('Location: ../pages/logout.php'); exit; }

layout_top('student', 'Profile', 'Profile', 'profile', ['student.css']);
?>
            <div class="row g-4">

                <!-- ===== PROFILE SUMMARY ===== -->
                <div class="col-lg-4">
                    <div class="card text-center"><div class="card-body p-4">
                        <div class="mm-avatar-lg" id="profileInitial" aria-hidden="true"><?= e(strtoupper(mb_substr($u['name'], 0, 1))) ?></div>
                        <h4 class="mb-1" data-field="name"><?= e($u['name']) ?></h4>
                        <p class="text-muted mb-2">Student ID: <span data-field="student_id"><?= e($u['student_id']) ?></span></p>
                        <span class="badge-status <?= e(badge_class($u['status'])) ?> mb-3"><?= e($u['status']) ?> Student</span>
                        <div class="text-muted small mb-3">
                            <i class="bi bi-building me-1"></i><span data-field="hostel"><?= e($u['hostel']) ?></span>,
                            Room <span data-field="room"><?= e($u['room']) ?></span>
                        </div>
                        <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="bi bi-pencil-square me-2"></i>Edit Profile
                        </button>
                    </div></div>
                </div>

                <div class="col-lg-8">

                    <!-- ===== PERSONAL INFORMATION ===== -->
                    <div class="card mb-4">
                        <div class="card-header bg-white border-0 pt-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Personal Information</h5>
                            <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="bi bi-pencil me-1"></i>Edit
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-sm-6"><small class="text-muted d-block">Full Name</small><span class="fw-medium" data-field="name"><?= e($u['name']) ?></span></div>
                                <div class="col-sm-6"><small class="text-muted d-block">Student ID</small><span class="fw-medium" data-field="student_id"><?= e($u['student_id']) ?></span></div>
                                <div class="col-sm-6"><small class="text-muted d-block">Email</small><span class="fw-medium" data-field="email"><?= e($u['email']) ?></span></div>
                                <div class="col-sm-6"><small class="text-muted d-block">Phone</small><span class="fw-medium" data-field="phone"><?= e($u['phone']) ?></span></div>
                                <div class="col-sm-6"><small class="text-muted d-block">Hostel</small><span class="fw-medium" data-field="hostel"><?= e($u['hostel']) ?></span></div>
                                <div class="col-sm-6"><small class="text-muted d-block">Room Number</small><span class="fw-medium" data-field="room"><?= e($u['room']) ?></span></div>
                            </div>
                        </div>
                    </div>

                    <!-- ===== ACCOUNT INFORMATION ===== -->
                    <div class="card">
                        <div class="card-header bg-white border-0 pt-3"><h5 class="mb-0">Account Information</h5></div>
                        <div class="card-body">
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <small class="text-muted d-block">Account Status</small>
                                    <?= badge($u['status']) ?>
                                </div>
                                <div class="col-sm-6"><small class="text-muted d-block">Role</small><span class="fw-medium">Student</span></div>
                                <div class="col-sm-6"><small class="text-muted d-block">Registered On</small><span class="fw-medium"><?= e(date('d M Y', strtotime($u['created_at']))) ?></span></div>
                                <div class="col-sm-6"><small class="text-muted d-block">Last Login</small><span class="fw-medium"><?= $u['last_login'] ? e(date('d M Y, g:i A', strtotime($u['last_login']))) : 'First login' ?></span></div>
                            </div>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#passwordModal" id="changePasswordBtn">
                                <i class="bi bi-key me-2"></i>Change Password
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        

    <!-- ===== EDIT PROFILE MODAL ===== -->
    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="editProfileForm" action="profile_update.php" method="post" class="needs-validation" data-custom="true" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="profile">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProfileLabel">Edit Profile</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="edit_name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="edit_name" name="name" value="<?= e($u['name']) ?>" required>
                                <div class="invalid-feedback">Please enter your name.</div>
                            </div>
                            <div class="col-12">
                                <label for="edit_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit_email" name="email" value="<?= e($u['email']) ?>" required>
                                <div class="invalid-feedback">Please enter a valid email.</div>
                            </div>
                            <div class="col-12">
                                <label for="edit_phone" class="form-label">Phone</label>
                                <input type="tel" class="form-control" id="edit_phone" name="phone" value="<?= e($u['phone']) ?>" pattern="[0-9]{10}" required>
                                <div class="invalid-feedback">Enter a 10-digit phone number.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_hostel" class="form-label">Hostel</label>
                                <select class="form-select" id="edit_hostel" name="hostel" required>
                                    <option value="Boys Hostel A"<?= $u['hostel'] === 'Boys Hostel A' ? ' selected' : '' ?>>Boys Hostel A</option>
                                    <option value="Boys Hostel B"<?= $u['hostel'] === 'Boys Hostel B' ? ' selected' : '' ?>>Boys Hostel B</option>
                                    <option value="Girls Hostel"<?= $u['hostel'] === 'Girls Hostel' ? ' selected' : '' ?>>Girls Hostel</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_room" class="form-label">Room Number</label>
                                <input type="text" class="form-control" id="edit_room" name="room" value="<?= e($u['room']) ?>" required>
                                <div class="invalid-feedback">Please enter your room number.</div>
                            </div>
                            <div class="col-12">
                                <small class="text-muted"><i class="bi bi-info-circle me-1"></i>Student ID cannot be changed.</small>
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

    <!-- ===== CHANGE PASSWORD MODAL ===== -->
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="passwordForm" action="profile_update.php" method="post" class="needs-validation" data-custom="true" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="password">
                    <div class="modal-header">
                        <h5 class="modal-title" id="passwordLabel">Change Password</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" autocomplete="current-password" required>
                            <div class="invalid-feedback">Please enter your current password.</div>
                        </div>
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" minlength="8" autocomplete="new-password" required>
                            <div class="invalid-feedback">New password must be at least 8 characters.</div>
                        </div>
                        <div class="mb-1">
                            <label for="confirm_new_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_new_password" name="confirm_new_password" autocomplete="new-password" required>
                            <div class="invalid-feedback">Passwords must match.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php layout_bottom(['validation.js', 'profile.js']); ?>
