<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('student');

// Complaint submit hone ke baad number dikhane ke liye
$newId = $_SESSION['new_complaint'] ?? null;
unset($_SESSION['new_complaint']);

layout_top('student', 'Complaints', 'Complaints', 'complaints', ['student.css']);
?>
            <h2 class="mb-1">Report a Food Problem</h2>
            <p class="text-muted mb-4">Tell us what went wrong. The mess administration will review it.</p>

            <div class="row g-4">

                <!-- ===== COMPLAINT FORM ===== -->
                <div class="col-lg-8">
                    <div class="card"><div class="card-body p-4">

                        <form id="complaintForm" action="complaint_process.php" method="post" enctype="multipart/form-data" class="needs-validation" data-custom="true" novalidate>
                            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label for="complaint_category" class="form-label">Complaint Category</label>
                                    <select class="form-select" id="complaint_category" name="complaint_category" required>
                                        <option value="" selected disabled>Select category</option>
                                        <option value="Taste">Taste</option>
                                        <option value="Quality">Quality</option>
                                        <option value="Hygiene">Hygiene</option>
                                        <option value="Quantity">Quantity</option>
                                        <option value="Food Temperature">Food Temperature</option>
                                        <option value="Foreign Object">Foreign Object</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a category.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="meal_type" class="form-label">Meal</label>
                                    <select class="form-select" id="meal_type" name="meal_type" required>
                                        <option value="" selected disabled>Select meal</option>
                                        <option value="Breakfast">Breakfast</option>
                                        <option value="Lunch">Lunch</option>
                                        <option value="Dinner">Dinner</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a meal.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="complaint_date" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="complaint_date" name="complaint_date" required>
                                    <div class="invalid-feedback">Please choose a valid date.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="complaint_image" class="form-label">Photo <span class="text-muted">(optional)</span></label>
                                    <input type="file" class="form-control" id="complaint_image" name="complaint_image" accept="image/*">
                                    <div class="invalid-feedback" id="imageError">Please choose a valid image.</div>
                                </div>

                                <!-- Image preview (hidden until a photo is chosen) -->
                                <div class="col-12 d-none" id="previewBox">
                                    <div class="d-flex align-items-start gap-3">
                                        <img src="" alt="Preview of the selected complaint photo" class="mm-image-preview" id="previewImg">
                                        <button type="button" class="btn btn-outline-danger btn-sm" id="removeImage">
                                            <i class="bi bi-trash me-1"></i>Remove
                                        </button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="5"
                                              placeholder="Describe the problem clearly..." minlength="10" required></textarea>
                                    <div class="invalid-feedback">Please describe the problem (at least 10 characters).</div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-send me-2"></i>Submit Complaint
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div></div>
                </div>

                <!-- ===== TIPS ===== -->
                <div class="col-lg-4">
                    <div class="card"><div class="card-body p-4">
                        <div class="mm-icon-box accent mb-3"><i class="bi bi-lightbulb"></i></div>
                        <h5>Tips for a good complaint</h5>
                        <ul class="text-muted mb-3">
                            <li>Choose the right category and meal.</li>
                            <li>Write what you saw, not only how you felt.</li>
                            <li>Add a clear photo if you can (max 2 MB).</li>
                        </ul>
                        <a href="complaint-history.php" class="btn btn-outline-primary w-100">
                            <i class="bi bi-clock-history me-2"></i>View My Complaints
                        </a>
                    </div></div>
                </div>
            </div>
        

            <!-- ===== SUCCESS MODAL ===== -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-3">
                <div class="modal-body">
                    <div class="mm-icon-box mx-auto mb-3"><i class="bi bi-check-lg"></i></div>
                    <h4 id="successModalLabel">Complaint Submitted</h4>
                    <p class="text-muted mb-1">Your complaint number is</p>
                    <p class="fs-4 fw-bold text-brand" id="newComplaintId"><?= e($newId ? cid($newId) : "") ?></p>
                    <p class="text-muted">You can track its status in Complaint History.</p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        <a href="complaint-history.php" class="btn btn-primary">Complaint History</a>
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php
$inline = $newId ? "new bootstrap.Modal(document.getElementById('successModal')).show();" : '';
layout_bottom(['complaints.js'], $inline);
?>
