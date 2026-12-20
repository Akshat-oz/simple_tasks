<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
admin_post_guard('menu-management.php');

function back(string $type, string $msg): void { redirect_flash('menu-management.php', $type, $msg); }

$action = $_POST['action'] ?? '';
$id = (int)($_POST['menu_id'] ?? 0);

if ($action === 'delete') {
    if ($id <= 0) { back('danger', 'Invalid request.'); }
    $stmt = $conn->prepare('DELETE FROM menu WHERE menu_id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    back('success', 'Menu deleted.');
}

if ($action === 'save') {
    $date  = $_POST['menu_date'] ?? '';
    $meal  = $_POST['meal_type'] ?? '';
    $food  = trim($_POST['food_items'] ?? '');
    $start = $_POST['start_time'] ?? '';
    $end   = $_POST['end_time'] ?? '';
    $avail = $_POST['availability'] ?? '';

    if (!valid_date($date)) { back('danger', 'Please choose a valid date.'); }
    if (!in_array($meal, ['Breakfast', 'Lunch', 'Dinner'], true)) { back('danger', 'Please select a meal type.'); }
    if (mb_strlen($food) < 3 || mb_strlen($food) > 1000) { back('danger', 'Please enter the food items.'); }
    if (!preg_match('/^\d{2}:\d{2}$/', $start) || !preg_match('/^\d{2}:\d{2}$/', $end)) { back('danger', 'Please choose valid times.'); }
    if ($end <= $start) { back('danger', 'End time must be after the start time.'); }
    if (!in_array($avail, ['Available', 'Unavailable'], true)) { back('danger', 'Invalid availability.'); }

    // Ek din me ek meal ka ek hi menu (edit karte waqt khud ko chhod ke)
    $dup = one_value($conn, 'SELECT menu_id FROM menu WHERE menu_date = ? AND meal_type = ? AND menu_id <> ?', 'ssi', [$date, $meal, $id]);
    if ($dup) { back('warning', "A $meal menu for this date already exists. Edit that one instead."); }

    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE menu SET menu_date=?, meal_type=?, food_items=?, start_time=?, end_time=?, availability=? WHERE menu_id=?');
        $stmt->bind_param('ssssssi', $date, $meal, $food, $start, $end, $avail, $id);
        $stmt->execute();
        back('success', 'Menu updated.');
    }
    $stmt = $conn->prepare('INSERT INTO menu (menu_date, meal_type, food_items, start_time, end_time, availability) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('ssssss', $date, $meal, $food, $start, $end, $avail);
    $stmt->execute();
    back('success', 'Menu added.');
}

back('danger', 'Invalid request.');
