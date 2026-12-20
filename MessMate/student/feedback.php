<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('student');

$history = all_rows($conn,
    'SELECT feedback_date, meal_type, rating, comment FROM feedback WHERE student_id = ? ORDER BY feedback_id DESC LIMIT 20',
    'i', [(int)$_SESSION['user_id']]);

layout_top('student', 'Feedback', 'Feedback', 'feedback', ['student.css']);
?>
            <h2 class="mb-1">Rate Your Meal</h2>
            <p class="text-muted mb-4">Your feedback helps the mess improve food quality.</p>

            <!-- ===== FEEDBACK FORM ===== -->
            <div class="card mb-4">
                <div class="card-body p-4">
                    <form id="feedbackForm" action="feedback_process.php" method="post" class="needs-validation" data-custom="true" novalidate>
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

                        <div class="row g-3 mb-4">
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
                                <label for="feedback_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="feedback_date" name="feedback_date" required>
                                <div class="invalid-feedback">Please choose a valid date.</div>
                            </div>
                        </div>

                        <!-- Star ratings: 5 radio buttons per group, value 1 to 5 -->
                        <div class="row g-3 mb-3">

                            <div class="col-sm-6 mm-rating-group">
                                <span class="form-label d-block">Taste</span>
                                <div class="mm-stars" role="radiogroup" aria-label="Taste rating">
                                    <input type="radio" id="taste5" name="taste" value="5" required><label for="taste5" title="5 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="taste4" name="taste" value="4"><label for="taste4" title="4 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="taste3" name="taste" value="3"><label for="taste3" title="3 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="taste2" name="taste" value="2"><label for="taste2" title="2 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="taste1" name="taste" value="1"><label for="taste1" title="1 star"><i class="bi bi-star-fill"></i></label>
                                </div>
                                <div class="invalid-feedback">Please rate the taste.</div>
                            </div>

                            <div class="col-sm-6 mm-rating-group">
                                <span class="form-label d-block">Food Quality</span>
                                <div class="mm-stars" role="radiogroup" aria-label="Food quality rating">
                                    <input type="radio" id="quality5" name="quality" value="5" required><label for="quality5" title="5 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quality4" name="quality" value="4"><label for="quality4" title="4 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quality3" name="quality" value="3"><label for="quality3" title="3 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quality2" name="quality" value="2"><label for="quality2" title="2 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quality1" name="quality" value="1"><label for="quality1" title="1 star"><i class="bi bi-star-fill"></i></label>
                                </div>
                                <div class="invalid-feedback">Please rate the food quality.</div>
                            </div>

                            <div class="col-sm-6 mm-rating-group">
                                <span class="form-label d-block">Hygiene</span>
                                <div class="mm-stars" role="radiogroup" aria-label="Hygiene rating">
                                    <input type="radio" id="hygiene5" name="hygiene" value="5" required><label for="hygiene5" title="5 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="hygiene4" name="hygiene" value="4"><label for="hygiene4" title="4 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="hygiene3" name="hygiene" value="3"><label for="hygiene3" title="3 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="hygiene2" name="hygiene" value="2"><label for="hygiene2" title="2 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="hygiene1" name="hygiene" value="1"><label for="hygiene1" title="1 star"><i class="bi bi-star-fill"></i></label>
                                </div>
                                <div class="invalid-feedback">Please rate the hygiene.</div>
                            </div>

                            <div class="col-sm-6 mm-rating-group">
                                <span class="form-label d-block">Quantity</span>
                                <div class="mm-stars" role="radiogroup" aria-label="Quantity rating">
                                    <input type="radio" id="quantity5" name="quantity" value="5" required><label for="quantity5" title="5 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quantity4" name="quantity" value="4"><label for="quantity4" title="4 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quantity3" name="quantity" value="3"><label for="quantity3" title="3 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quantity2" name="quantity" value="2"><label for="quantity2" title="2 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="quantity1" name="quantity" value="1"><label for="quantity1" title="1 star"><i class="bi bi-star-fill"></i></label>
                                </div>
                                <div class="invalid-feedback">Please rate the quantity.</div>
                            </div>

                            <div class="col-12 mm-rating-group">
                                <span class="form-label d-block fw-semibold">Overall Rating</span>
                                <div class="mm-stars" role="radiogroup" aria-label="Overall rating">
                                    <input type="radio" id="rating5" name="rating" value="5" required><label for="rating5" title="5 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="rating4" name="rating" value="4"><label for="rating4" title="4 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="rating3" name="rating" value="3"><label for="rating3" title="3 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="rating2" name="rating" value="2"><label for="rating2" title="2 stars"><i class="bi bi-star-fill"></i></label>
                                    <input type="radio" id="rating1" name="rating" value="1"><label for="rating1" title="1 star"><i class="bi bi-star-fill"></i></label>
                                </div>
                                <div class="invalid-feedback">Please give an overall rating.</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="comment" class="form-label">Comment</label>
                            <textarea class="form-control" id="comment" name="comment" rows="4"
                                      placeholder="Tell us what was good or what can be improved..." minlength="5" required></textarea>
                            <div class="invalid-feedback">Please write a short comment (at least 5 characters).</div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-send me-2"></i>Submit Feedback
                        </button>
                    </form>
                </div>
            </div>

            <!-- ===== PREVIOUS FEEDBACK ===== -->
            <h4 class="mb-3">Previous Feedback</h4>

            <?php if (!$history): ?>
                <div class="card"><div class="card-body text-muted">You have not submitted any feedback yet.</div></div>
            <?php else: ?>
            <div class="card d-none d-md-block">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead><tr><th>Date</th><th>Meal</th><th>Rating</th><th>Comment</th></tr></thead>
                        <tbody>
                        <?php foreach ($history as $f): ?>
                            <tr>
                                <td><?= e(date('d M Y', strtotime($f['feedback_date']))) ?></td>
                                <td><?= e($f['meal_type']) ?></td>
                                <td><i class="bi bi-star-fill text-accent"></i> <?= (int)$f['rating'] ?></td>
                                <td><?= e($f['comment']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-md-none">
                <?php foreach ($history as $f): ?>
                <div class="card mb-2"><div class="card-body">
                    <div class="d-flex justify-content-between"><strong><?= e($f['meal_type']) ?></strong><span><i class="bi bi-star-fill text-accent"></i> <?= (int)$f['rating'] ?></span></div>
                    <small class="text-muted"><?= e(date('d M Y', strtotime($f['feedback_date']))) ?></small>
                    <p class="mb-0 mt-2"><?= e($f['comment']) ?></p>
                </div></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

<?php layout_bottom(['validation.js', 'feedback.js']); ?>
