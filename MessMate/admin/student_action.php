<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
admin_post_guard('students.php');

function back(string $type, string $msg): void { redirect_flash('students.php', $type, $msg); }

$id = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
if ($id <= 0) { back('danger', 'Invalid request.'); }

// Sirf student accounts par kaam (admin account safe)
$exists = one_value($conn, "SELECT id FROM users WHERE id = ? AND role = 'student'", 'i', [$id]);
if (!$exists) { back('danger', 'Student not found.'); }

if ($action === 'toggle') {
    $stmt = $conn->prepare("UPDATE users SET status = IF(status = 'Active', 'Disabled', 'Active') WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    back('success', 'Student status updated.');
}

if ($action === 'delete') {
    // feedback aur complaints ON DELETE CASCADE se saath me delete ho jate hain
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'student'");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    back('success', 'Student deleted.');
}

if ($action === 'update') {
    $name   = trim($_POST['name'] ?? '');
    $email  = strtolower(trim($_POST['email'] ?? ''));
    $phone  = trim($_POST['phone'] ?? '');
    $hostel = trim($_POST['hostel'] ?? '');
    $room   = trim($_POST['room'] ?? '');
    $status = $_POST['status'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) { back('danger', 'Please enter the name.'); }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { back('danger', 'Enter a valid email.'); }
    if (!preg_match('/^[0-9]{10}$/', $phone)) { back('danger', 'Phone must be 10 digits.'); }
    if (!in_array($hostel, ['Boys Hostel A', 'Boys Hostel B', 'Girls Hostel'], true)) { back('danger', 'Select a hostel.'); }
    if ($room === '' || mb_strlen($room) > 20) { back('danger', 'Enter the room number.'); }
    if (!in_array($status, ['Active', 'Disabled'], true)) { back('danger', 'Invalid status.'); }
    if (one_value($conn, 'SELECT id FROM users WHERE email = ? AND id <> ?', 'si', [$email, $id])) {
        back('danger', 'This email is already used by another account.');
    }

    // student_id yahan update nahi hota
    $stmt = $conn->prepare('UPDATE users SET name=?, email=?, phone=?, hostel=?, room=?, status=? WHERE id=?');
    $stmt->bind_param('ssssssi', $name, $email, $phone, $hostel, $room, $status, $id);
    $stmt->execute();
    back('success', 'Student updated.');
}

back('danger', 'Invalid request.');
