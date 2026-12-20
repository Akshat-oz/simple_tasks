<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('admin');

$q      = trim($_GET['q'] ?? '');
$rating = $_GET['rating'] ?? 'all';
$meal   = $_GET['meal'] ?? 'all';
$date   = $_GET['date'] ?? '';
if (!in_array($rating, ['1', '2', '3', '4', '5'], true)) { $rating = 'all'; }
if (!in_array($meal, ['Breakfast', 'Lunch', 'Dinner'], true)) { $meal = 'all'; }
if ($date !== '' && !valid_date($date)) { $date = ''; }

$from = ' FROM feedback f JOIN users u ON u.id = f.student_id WHERE 1=1';
$types = ''; $params = [];
if ($q !== '') {
    $from .= ' AND (u.name LIKE ? OR f.comment LIKE ?)';
    $like = '%' . $q . '%'; $types .= 'ss'; array_push($params, $like, $like);
}
if ($rating !== 'all') { $from .= ' AND f.rating = ?'; $types .= 'i'; $params[] = (int)$rating; }
if ($meal !== 'all')   { $from .= ' AND f.meal_type = ?'; $types .= 's'; $params[] = $meal; }
if ($date !== '')      { $from .= ' AND f.feedback_date = ?'; $types .= 's'; $params[] = $date; }

// Averages (filters ke saath badalte hain)
$avg = all_rows($conn,
    'SELECT COUNT(*) AS n, AVG(f.taste) AS taste, AVG(f.quality) AS quality, AVG(f.hygiene) AS hygiene,
            AVG(f.quantity) AS quantity, AVG(f.rating) AS rating' . $from, $types, $params)[0];
$total = (int)$avg['n'];
function avg_text($v): string { return $v === null ? '-' : number_format((float)$v, 1); }

$perPage = 20;
$pages = max(1, (int)ceil($total / $perPage));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
$offset = ($page - 1) * $perPage;

$rows = all_rows($conn,
    'SELECT u.name, f.meal_type, f.feedback_date, f.taste, f.quality, f.hygiene, f.quantity, f.rating, f.comment' . $from .
    " ORDER BY f.feedback_date DESC, f.feedback_id DESC LIMIT $perPage OFFSET $offset", $types, $params);

function rating_cell($v): string {
    $low = $v <= 2 ? ' text-danger fw-semibold' : '';
    return '<td class="text-nowrap' . $low . '"><i class="bi bi-star-fill text-accent me-1"></i>' . (int)$v . '</td>';
}

layout_top('admin', 'Feedback', 'Feedback', 'feedback', ['admin.css']);
?>
            <h2 class="mb-1">Student Feedback</h2>
            <p class="text-muted mb-4">See how students rate the food. The averages follow your filters.</p>

            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label">Total Feedback</div>
                        <div class="mm-stat-value" id="avgCount"><?= $total ?></div>
                    </div></div>
                </div>
                <?php foreach ([['Avg. Taste', 'taste'], ['Avg. Quality', 'quality'], ['Avg. Hygiene', 'hygiene'], ['Avg. Quantity', 'quantity'], ['Avg. Overall', 'rating']] as [$label, $k]): ?>
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card h-100"><div class="card-body">
                        <div class="mm-stat-label"><?= e($label) ?></div>
                        <div class="mm-stat-value"><i class="bi bi-star-fill text-accent fs-5 me-1"></i><span><?= e(avg_text($avg[$k])) ?></span></div>
                    </div></div>
                </div>
                <?php endforeach; ?>
            </div>

            <form method="get" action="feedback.php" class="row g-2 mb-3" data-autosubmit>
                <div class="col-md-6 col-lg-4">
                    <label for="searchInput" class="visually-hidden">Search feedback</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control" id="searchInput" name="q" value="<?= e($q) ?>" placeholder="Search student or comment">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="ratingFilter" class="visually-hidden">Filter by overall rating</label>
                    <select class="form-select" id="ratingFilter" name="rating">
                        <option value="all">All ratings</option>
                        <?php foreach ([5, 4, 3, 2, 1] as $s): ?>
                            <option value="<?= $s ?>" <?= $rating === (string)$s ? 'selected' : '' ?>><?= $s ?> star<?= $s > 1 ? 's' : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-2">
                    <label for="mealFilter" class="visually-hidden">Filter by meal</label>
                    <select class="form-select" id="mealFilter" name="meal">
                        <option value="all">All meals</option>
                        <?php foreach (['Breakfast', 'Lunch', 'Dinner'] as $mt): ?>
                            <option value="<?= $mt ?>" <?= $meal === $mt ? 'selected' : '' ?>><?= $mt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-6 col-lg-2">
                    <label for="dateFilter" class="visually-hidden">Filter by date</label>
                    <input type="date" class="form-control" id="dateFilter" name="date" value="<?= e($date) ?>">
                </div>
                <div class="col-6 col-md-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i></button>
                    <a href="feedback.php" class="btn btn-outline-primary w-100" id="clearFilters"><i class="bi bi-x-circle me-2"></i>Clear</a>
                </div>
            </form>

            <?php if (!$rows): ?>
            <div class="mm-empty" id="emptyState">
                <i class="bi bi-chat-square-text"></i>
                <p class="mt-2 mb-0">No feedback matches your search or filters.</p>
            </div>
            <?php else: ?>
            <div class="card" id="tableCard">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Student</th><th>Meal</th><th>Date</th><th>Taste</th><th>Quality</th>
                                <th>Hygiene</th><th>Quantity</th><th>Overall</th><th>Comment</th>
                            </tr>
                        </thead>
                        <tbody id="feedbackTableBody">
                        <?php foreach ($rows as $f): ?>
                            <tr>
                                <td class="fw-semibold text-nowrap"><?= e($f['name']) ?></td>
                                <td><?= e($f['meal_type']) ?></td>
                                <td class="text-nowrap"><?= e(date('d M Y', strtotime($f['feedback_date']))) ?></td>
                                <?= rating_cell($f['taste']) ?><?= rating_cell($f['quality']) ?><?= rating_cell($f['hygiene']) ?><?= rating_cell($f['quantity']) ?>
                                <td class="text-nowrap">
                                    <span class="badge-status <?= $f['rating'] >= 4 ? 'badge-resolved' : ($f['rating'] == 3 ? 'badge-pending' : 'badge-expired') ?>">
                                        <i class="bi bi-star-fill me-1"></i><?= (int)$f['rating'] ?>
                                    </span>
                                </td>
                                <td><?= e($f['comment']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted" id="resultInfo">Showing <?= $offset + 1 ?>-<?= $offset + count($rows) ?> of <?= $total ?> feedback entries</small>
                    <?php render_pagination($page, $pages); ?>
                </div>
            </div>
            <?php endif; ?>
<?php layout_bottom(['admin-crud.js']); ?>
