<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_once '../includes/menu_helpers.php';
require_role('admin');

$q    = trim($_GET['q'] ?? '');
$meal = $_GET['meal'] ?? 'all';
$date = $_GET['date'] ?? '';
if (!in_array($meal, ['Breakfast', 'Lunch', 'Dinner'], true)) { $meal = 'all'; }
if ($date !== '' && !valid_date($date)) { $date = ''; }

$where = ' WHERE 1=1'; $types = ''; $params = [];
if ($q !== '')        { $where .= ' AND food_items LIKE ?'; $types .= 's'; $params[] = '%' . $q . '%'; }
if ($meal !== 'all')  { $where .= ' AND meal_type = ?';     $types .= 's'; $params[] = $meal; }
if ($date !== '')     { $where .= ' AND menu_date = ?';     $types .= 's'; $params[] = $date; }

$perPage = 15;
$total = (int)one_value($conn, 'SELECT COUNT(*) FROM menu' . $where, $types, $params);
$pages = max(1, (int)ceil($total / $perPage));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
$offset = ($page - 1) * $perPage;

$menus = all_rows($conn,
    'SELECT * FROM menu' . $where . " ORDER BY menu_date DESC, FIELD(meal_type,'Breakfast','Lunch','Dinner') LIMIT $perPage OFFSET $offset",
    $types, $params);
$today = date('Y-m-d');

layout_top('admin', 'Menu Management', 'Menu Management', 'menu', ['admin.css']);
?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Daily Menus</h2>
                    <p class="text-muted mb-0">Plan Breakfast, Lunch and Dinner for each day.</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#menuModal"
                        data-row='{"availability":"Available","menu_date":"<?= e($today) ?>"}' data-title="Add Menu" data-submit="Add Menu" id="addMenuBtn">
                    <i class="bi bi-plus-lg me-2"></i>Add Menu
                </button>
            </div>

            <form method="get" action="menu-management.php" class="row g-2 mb-3" data-autosubmit>
                <div class="col-md-6 col-lg-4">
                    <label for="searchInput" class="visually-hidden">Search food items</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control" id="searchInput" name="q" value="<?= e($q) ?>" placeholder="Search food items">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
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
                <div class="col-6 col-md-3 col-lg-3">
                    <label for="dateFilter" class="visually-hidden">Filter by date</label>
                    <input type="date" class="form-control" id="dateFilter" name="date" value="<?= e($date) ?>">
                </div>
                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-funnel me-2"></i>Apply</button>
                    <a href="menu-management.php" class="btn btn-outline-primary" id="clearFilters"><i class="bi bi-x-circle me-2"></i>Clear filters</a>
                </div>
            </form>

            <?php if (!$menus): ?>
            <div class="mm-empty" id="emptyState">
                <i class="bi bi-journal-x"></i>
                <p class="mt-2 mb-0">No menus match your search or filters.</p>
            </div>
            <?php else: ?>
            <div class="card" id="tableCard">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>Date</th><th>Meal Type</th><th>Food Items</th><th>Time</th><th>Availability</th><th>Actions</th></tr>
                        </thead>
                        <tbody id="menuTableBody">
                        <?php foreach ($menus as $m):
                            $row = [
                                'menu_id' => (int)$m['menu_id'], 'menu_date' => $m['menu_date'], 'meal_type' => $m['meal_type'],
                                'food_items' => $m['food_items'], 'start_time' => substr($m['start_time'], 0, 5),
                                'end_time' => substr($m['end_time'], 0, 5), 'availability' => $m['availability'],
                                'label' => $m['meal_type'] . ' menu of ' . date('d M Y', strtotime($m['menu_date'])),
                            ];
                            $json = row_json($row); ?>
                            <tr>
                                <td><?= e(date('d M Y', strtotime($m['menu_date']))) ?>
                                    <?php if ($m['menu_date'] === $today): ?><span class="badge text-bg-warning ms-1">Today</span><?php endif; ?></td>
                                <td class="fw-semibold"><?= e($m['meal_type']) ?></td>
                                <td><?= e(implode(', ', split_items($m['food_items']))) ?></td>
                                <td class="text-nowrap"><?= e(fmt_time($m['start_time'])) ?> - <?= e(fmt_time($m['end_time'])) ?></td>
                                <td><?= badge($m['availability']) ?></td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#menuModal" data-row="<?= $json ?>" data-title="Edit Menu" data-submit="Save Changes" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-row="<?= $json ?>" aria-label="Delete"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted" id="resultInfo">Showing <?= $offset + 1 ?>-<?= $offset + count($menus) ?> of <?= $total ?> menus</small>
                    <?php render_pagination($page, $pages); ?>
                </div>
            </div>
            <?php endif; ?>

    <!-- ===== ADD / EDIT MENU MODAL ===== -->
    <div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="menuForm" action="menu_action.php" method="post" class="needs-validation" data-custom="true" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="menu_id" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="menuModalLabel">Add Menu</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="menu_date" class="form-label">Date</label>
                                <input type="date" class="form-control" id="menu_date" name="menu_date" required>
                                <div class="invalid-feedback">Please choose a date.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="meal_type" class="form-label">Meal Type</label>
                                <select class="form-select" id="meal_type" name="meal_type" required>
                                    <option value="" selected disabled>Select meal</option>
                                    <option value="Breakfast">Breakfast</option>
                                    <option value="Lunch">Lunch</option>
                                    <option value="Dinner">Dinner</option>
                                </select>
                                <div class="invalid-feedback">Please select a meal type.</div>
                            </div>

                            <div class="col-12">
                                <label for="food_items" class="form-label">Food Items</label>
                                <textarea class="form-control" id="food_items" name="food_items" rows="3"
                                          placeholder="Separate items with commas, e.g. Dal Tadka, Jeera Rice, Roti"
                                          minlength="3" required></textarea>
                                <div class="invalid-feedback">Please enter the food items.</div>
                            </div>

                            <div class="col-6">
                                <label for="start_time" class="form-label">Meal Time (from)</label>
                                <input type="time" class="form-control" id="start_time" name="start_time" required>
                                <div class="invalid-feedback">Choose a start time.</div>
                            </div>

                            <div class="col-6">
                                <label for="end_time" class="form-label">Meal Time (to)</label>
                                <input type="time" class="form-control" id="end_time" name="end_time" required>
                                <div class="invalid-feedback">End time must be after the start time.</div>
                            </div>

                            <div class="col-12">
                                <label for="availability" class="form-label">Availability</label>
                                <select class="form-select" id="availability" name="availability" required>
                                    <option value="Available" selected>Available</option>
                                    <option value="Unavailable">Unavailable</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveMenuBtn">Add Menu</button>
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
                    <h5 id="deleteModalLabel">Delete menu?</h5>
                    <p class="text-muted mb-4">The <strong data-view="label">menu</strong> will be removed.</p>
                    <form action="menu_action.php" method="post" class="d-flex justify-content-center gap-2">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="menu_id" value="">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
<?php layout_bottom(['admin-crud.js']); ?>
