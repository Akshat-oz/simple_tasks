<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
admin_post_guard('inventory.php');

function back(string $type, string $msg): void { redirect_flash('inventory.php', $type, $msg); }

$action = $_POST['action'] ?? '';
$id = (int)($_POST['item_id'] ?? 0);

if ($action === 'delete') {
    if ($id <= 0) { back('danger', 'Invalid request.'); }
    $stmt = $conn->prepare('DELETE FROM inventory WHERE item_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    back('success', 'Item deleted.');
}

if ($action === 'save') {
    $name     = trim($_POST['item_name'] ?? '');
    $category = $_POST['category'] ?? '';
    $unit     = $_POST['unit'] ?? '';
    $supplier = trim($_POST['supplier'] ?? '');
    $purchase = $_POST['purchase_date'] ?? '';
    $expiry   = trim($_POST['expiry_date'] ?? '');
    $qtyRaw   = $_POST['quantity'] ?? '';
    $minRaw   = $_POST['min_stock'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) { back('danger', 'Please enter the item name.'); }
    if (!in_array($category, ['Grains', 'Pulses', 'Dairy', 'Vegetables', 'Oils', 'Spices', 'Grocery'], true)) { back('danger', 'Please select a category.'); }
    if (!in_array($unit, ['kg', 'g', 'L', 'ml', 'pcs', 'packets'], true)) { back('danger', 'Please select a unit.'); }
    if ($supplier === '' || mb_strlen($supplier) > 100) { back('danger', 'Please enter the supplier.'); }
    if (!is_numeric($qtyRaw) || (float)$qtyRaw < 0) { back('danger', 'Enter a quantity (0 or more).'); }
    if (!is_numeric($minRaw) || (float)$minRaw < 0) { back('danger', 'Enter the minimum stock level.'); }
    if (!valid_date($purchase)) { back('danger', 'Choose a valid purchase date.'); }
    if ($expiry !== '' && !valid_date($expiry)) { back('danger', 'Choose a valid expiry date.'); }
    if ($expiry !== '' && $expiry < $purchase) { back('danger', 'Expiry cannot be before the purchase date.'); }

    $qty = (float)$qtyRaw; $min = (float)$minRaw;
    $exp = $expiry === '' ? null : $expiry;

    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE inventory SET item_name=?, category=?, quantity=?, unit=?, supplier=?, purchase_date=?, expiry_date=?, min_stock=? WHERE item_id=?');
        $stmt->bind_param('ssdssssdi', $name, $category, $qty, $unit, $supplier, $purchase, $exp, $min, $id);
        $stmt->execute();
        back('success', 'Item updated.');
    }
    $stmt = $conn->prepare('INSERT INTO inventory (item_name, category, quantity, unit, supplier, purchase_date, expiry_date, min_stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssdssssd', $name, $category, $qty, $unit, $supplier, $purchase, $exp, $min);
    $stmt->execute();
    back('success', 'Item added.');
}

back('danger', 'Invalid request.');
