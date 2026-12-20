<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_once '../includes/inventory_helpers.php';
require_role('admin');

$categories = ['Grains', 'Pulses', 'Dairy', 'Vegetables', 'Oils', 'Spices', 'Grocery'];
$statuses   = ['In Stock', 'Low Stock', 'Out of Stock', 'Near Expiry', 'Expired'];

$q        = trim($_GET['q'] ?? '');
$category = $_GET['category'] ?? 'all';
$status   = $_GET['status'] ?? 'all';
$sort     = $_GET['sort'] ?? 'id';
$dir      = ($_GET['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
if ($category !== 'all' && !in_array($category, $categories, true)) { $category = 'all'; }
if ($status !== 'all' && !in_array($status, $statuses, true)) { $status = 'all'; }
if (!in_array($sort, ['id', 'name', 'category', 'quantity', 'expiry', 'status'], true)) { $sort = 'id'; }

// DB se search + category, phir status PHP me (kyunki status calculate hota hai)
$where = ' WHERE 1=1'; $types = ''; $params = [];
if ($q !== '') {
    $where .= " AND (item_name LIKE ? OR supplier LIKE ? OR CONCAT('INV-', LPAD(item_id, 3, '0')) LIKE ?)";
    $like = '%' . $q . '%'; $types .= 'sss'; array_push($params, $like, $like, $like);
}
if ($category !== 'all') { $where .= ' AND category = ?'; $types .= 's'; $params[] = $category; }

$items = get_inventory($conn, $where, $types, $params);
if ($status !== 'all') {
    $items = array_values(array_filter($items, fn($i) => $i['status'] === $status));
}

$severity = ['Expired' => 0, 'Out of Stock' => 1, 'Near Expiry' => 2, 'Low Stock' => 3, 'In Stock' => 4];
usort($items, function ($a, $b) use ($sort, $dir, $severity) {
    switch ($sort) {
        case 'name':     $r = strcasecmp($a['item_name'], $b['item_name']); break;
        case 'category': $r = strcasecmp($a['category'], $b['category']); break;
        case 'quantity': $r = (float)$a['quantity'] <=> (float)$b['quantity']; break;
        case 'expiry':   $r = strcmp($a['expiry_date'] ?? '9999-12-31', $b['expiry_date'] ?? '9999-12-31'); break;
        case 'status':   $r = $severity[$a['status']] <=> $severity[$b['status']]; break;
        default:         $r = $a['item_id'] <=> $b['item_id'];
    }
    return $dir === 'desc' ? -$r : $r;
});

$perPage = 10;
$total = count($items);
$pages = max(1, (int)ceil($total / $perPage));
$page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
$offset = ($page - 1) * $perPage;
$visible = array_slice($items, $offset, $perPage);

layout_top('admin', 'Inventory Management', 'Inventory', 'inventory', ['admin.css']);
?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Inventory Management</h2>
                    <p class="text-muted mb-0">Track stock levels, suppliers and expiry dates.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="stock-monitor.php" class="btn btn-outline-primary">
                        <i class="bi bi-activity me-2"></i>Stock &amp; Expiry Monitor
                    </a>
                    <button type="button" class="btn btn-primary" id="addItemBtn" data-bs-toggle="modal" data-bs-target="#itemModal"
                            data-row='{"purchase_date":"<?= e(date('Y-m-d')) ?>"}' data-title="Add Inventory Item" data-submit="Add Item">
                        <i class="bi bi-plus-lg me-2"></i>Add Item
                    </button>
                </div>
            </div>

            <form method="get" action="inventory.php" class="row g-2 mb-3" data-autosubmit>
                <input type="hidden" name="sort" value="<?= e($sort) ?>">
                <input type="hidden" name="dir" value="<?= e($dir) ?>">
                <div class="col-md-6 col-lg-5">
                    <label for="searchInput" class="visually-hidden">Search inventory</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" class="form-control" id="searchInput" name="q" value="<?= e($q) ?>" placeholder="Search by item, ID or supplier">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg-3">
                    <label for="categoryFilter" class="visually-hidden">Filter by category</label>
                    <select class="form-select" id="categoryFilter" name="category">
                        <option value="all">All categories</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= e($c) ?>" <?= $category === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3 col-lg-3">
                    <label for="statusFilter" class="visually-hidden">Filter by stock status</label>
                    <select class="form-select" id="statusFilter" name="status">
                        <option value="all">All stock status</option>
                        <?php foreach ($statuses as $st): ?>
                            <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>

            <?php if (!$visible): ?>
            <div class="mm-empty" id="emptyState">
                <i class="bi bi-box-seam"></i>
                <p class="mt-2 mb-0">No inventory items match your search.</p>
            </div>
            <?php else: ?>
            <div class="card" id="tableCard">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th><a class="fw-semibold text-reset text-decoration-none" href="<?= e(qs(['sort' => 'id', 'dir' => ($sort === 'id' && $dir === 'asc') ? 'desc' : 'asc', 'page' => 1])) ?>"><?= 'Item ID' ?> <i class="bi <?= $sort === 'id' ? ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up' ?>"></i></a></th>
                                <th><a class="fw-semibold text-reset text-decoration-none" href="<?= e(qs(['sort' => 'name', 'dir' => ($sort === 'name' && $dir === 'asc') ? 'desc' : 'asc', 'page' => 1])) ?>"><?= 'Item Name' ?> <i class="bi <?= $sort === 'name' ? ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up' ?>"></i></a></th>
                                <th><a class="fw-semibold text-reset text-decoration-none" href="<?= e(qs(['sort' => 'category', 'dir' => ($sort === 'category' && $dir === 'asc') ? 'desc' : 'asc', 'page' => 1])) ?>"><?= 'Category' ?> <i class="bi <?= $sort === 'category' ? ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up' ?>"></i></a></th>
                                <th><a class="fw-semibold text-reset text-decoration-none" href="<?= e(qs(['sort' => 'quantity', 'dir' => ($sort === 'quantity' && $dir === 'asc') ? 'desc' : 'asc', 'page' => 1])) ?>"><?= 'Quantity' ?> <i class="bi <?= $sort === 'quantity' ? ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up' ?>"></i></a></th>
                                <th>Unit</th>
                                <th>Supplier</th>
                                <th><a class="fw-semibold text-reset text-decoration-none" href="<?= e(qs(['sort' => 'expiry', 'dir' => ($sort === 'expiry' && $dir === 'asc') ? 'desc' : 'asc', 'page' => 1])) ?>"><?= 'Expiry Date' ?> <i class="bi <?= $sort === 'expiry' ? ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up' ?>"></i></a></th>
                                <th><a class="fw-semibold text-reset text-decoration-none" href="<?= e(qs(['sort' => 'status', 'dir' => ($sort === 'status' && $dir === 'asc') ? 'desc' : 'asc', 'page' => 1])) ?>"><?= 'Stock Status' ?> <i class="bi <?= $sort === 'status' ? ($dir === 'asc' ? 'bi-sort-up' : 'bi-sort-down') : 'bi-arrow-down-up' ?>"></i></a></th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventoryTableBody">
                        <?php foreach ($visible as $it):
                            $note = expiry_note($it['expiry_date']);
                            $row = [
                                'item_id' => (int)$it['item_id'], 'code' => item_code($it['item_id']), 'item_name' => $it['item_name'],
                                'category' => $it['category'], 'quantity' => fmt_qty($it['quantity']), 'unit' => $it['unit'],
                                'supplier' => $it['supplier'], 'purchase_date' => $it['purchase_date'], 'expiry_date' => $it['expiry_date'],
                                'min_stock' => fmt_qty($it['min_stock']), 'status' => $it['status'], 'status_class' => badge_class($it['status']),
                                'qty_text' => fmt_qty($it['quantity']) . ' ' . $it['unit'], 'min_text' => fmt_qty($it['min_stock']) . ' ' . $it['unit'],
                                'purchase_text' => $it['purchase_date'] ? date('d M Y', strtotime($it['purchase_date'])) : '-',
                                'expiry_text' => $it['expiry_date'] ? date('d M Y', strtotime($it['expiry_date'])) : 'No expiry',
                            ];
                            $json = row_json($row); ?>
                            <tr>
                                <td class="fw-semibold"><?= e(item_code($it['item_id'])) ?></td>
                                <td><?= e($it['item_name']) ?></td>
                                <td><?= e($it['category']) ?></td>
                                <td><?= e(fmt_qty($it['quantity'])) ?></td>
                                <td><?= e($it['unit']) ?></td>
                                <td><?= e($it['supplier']) ?></td>
                                <td>
                                    <?= $it['expiry_date'] ? e(date('d M Y', strtotime($it['expiry_date']))) : '<span class="text-muted">No expiry</span>' ?>
                                    <?php if ($note): ?><div class="small text-muted"><?= e($note) ?></div><?php endif; ?>
                                </td>
                                <td><?= badge($it['status']) ?></td>
                                <td class="text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewModal" data-row="<?= $json ?>" aria-label="View"><i class="bi bi-eye"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#itemModal" data-row="<?= $json ?>" data-title="Edit Inventory Item" data-submit="Save Changes" aria-label="Edit"><i class="bi bi-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-row="<?= $json ?>" aria-label="Delete"><i class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted" id="resultInfo">Showing <?= $offset + 1 ?>-<?= $offset + count($visible) ?> of <?= $total ?> items</small>
                    <?php render_pagination($page, $pages); ?>
                </div>
            </div>
            <?php endif; ?>

    <!-- ===== ADD / EDIT ITEM MODAL ===== -->
    <div class="modal fade" id="itemModal" tabindex="-1" aria-labelledby="itemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form id="itemForm" action="inventory_action.php" method="post" class="needs-validation" data-custom="true" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="item_id" value="">
                    <div class="modal-header">
                        <h5 class="modal-title" id="itemModalLabel">Add Inventory Item</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="item_name" class="form-label">Item Name</label>
                                <input type="text" class="form-control" id="item_name" name="item_name" placeholder="e.g. Basmati Rice" required>
                                <div class="invalid-feedback">Please enter the item name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="" selected disabled>Select category</option>
                                    <option value="Grains">Grains</option>
                                    <option value="Pulses">Pulses</option>
                                    <option value="Dairy">Dairy</option>
                                    <option value="Vegetables">Vegetables</option>
                                    <option value="Oils">Oils</option>
                                    <option value="Spices">Spices</option>
                                    <option value="Grocery">Grocery</option>
                                </select>
                                <div class="invalid-feedback">Please select a category.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" class="form-control" id="quantity" name="quantity" min="0" step="any" placeholder="0" required>
                                <div class="invalid-feedback">Enter a quantity (0 or more).</div>
                            </div>

                            <div class="col-md-6">
                                <label for="unit" class="form-label">Unit</label>
                                <select class="form-select" id="unit" name="unit" required>
                                    <option value="" selected disabled>Select unit</option>
                                    <option value="kg">kg</option>
                                    <option value="g">g</option>
                                    <option value="L">L</option>
                                    <option value="ml">ml</option>
                                    <option value="pcs">pcs</option>
                                    <option value="packets">packets</option>
                                </select>
                                <div class="invalid-feedback">Please select a unit.</div>
                            </div>

                            <div class="col-12">
                                <label for="supplier" class="form-label">Supplier</label>
                                <input type="text" class="form-control" id="supplier" name="supplier" placeholder="Supplier name" required>
                                <div class="invalid-feedback">Please enter the supplier.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="purchase_date" class="form-label">Purchase Date</label>
                                <input type="date" class="form-control" id="purchase_date" name="purchase_date" required>
                                <div class="invalid-feedback">Choose a valid purchase date.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="expiry_date" class="form-label">Expiry Date <span class="text-muted">(optional)</span></label>
                                <input type="date" class="form-control" id="expiry_date" name="expiry_date">
                                <div class="invalid-feedback">Expiry cannot be before the purchase date.</div>
                            </div>

                            <div class="col-md-4">
                                <label for="min_stock" class="form-label">Minimum Stock Level</label>
                                <input type="number" class="form-control" id="min_stock" name="min_stock" min="0" step="any" placeholder="0" required>
                                <div class="invalid-feedback">Enter the minimum level.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="saveItemBtn">Add Item</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <!-- ===== VIEW ITEM MODAL ===== -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewModalLabel">Item Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h4 data-view="item_name" class="mb-1">-</h4>
                    <span data-view-badge="status" class="badge-status mb-3 d-inline-block">In Stock</span>
                    <div class="row g-3">
                        <div class="col-6"><small class="text-muted d-block">Item ID</small><span data-view="code" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Category</small><span data-view="category" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Quantity</small><span data-view="qty_text" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Minimum Stock Level</small><span data-view="min_text" class="fw-medium">-</span></div>
                        <div class="col-12"><small class="text-muted d-block">Supplier</small><span data-view="supplier" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Purchase Date</small><span data-view="purchase_text" class="fw-medium">-</span></div>
                        <div class="col-6"><small class="text-muted d-block">Expiry Date</small><span data-view="expiry_text" class="fw-medium">-</span></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    
    <!-- ===== DELETE CONFIRMATION MODAL ===== -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="mm-icon-box mx-auto mb-3 text-danger"><i class="bi bi-trash"></i></div>
                    <h5 id="deleteModalLabel">Delete item?</h5>
                    <p class="text-muted mb-4"><strong data-view="item_name">This item</strong> will be removed from the inventory.</p>
                    <form action="inventory_action.php" method="post" class="d-flex justify-content-center gap-2">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="item_id" value="">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    
<?php layout_bottom(['admin-crud.js']); ?>
