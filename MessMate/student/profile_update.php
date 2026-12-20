<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: profile.php'); exit; }
csrf_check();

function fail(string $msg): void { redirect_flash('profile.php', 'danger', $msg); }
$uid = (int)$_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'profile') {
    $name   = trim($_POST['name'] ?? '');
    $email  = strtolower(trim($_POST['email'] ?? ''));
    $phone  = trim($_POST['phone'] ?? '');
    $hostel = trim($_POST['hostel'] ?? '');
    $room   = trim($_POST['room'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) { fail('Please enter your name.'); }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { fail('Please enter a valid email.'); }
    if (!preg_match('/^[0-9]{10}$/', $phone)) { fail('Phone number must be 10 digits.'); }
    if (!in_array($hostel, ['Boys Hostel A', 'Boys Hostel B', 'Girls Hostel'], true)) { fail('Please select a hostel.'); }
    if ($room === '' || mb_strlen($room) > 20) { fail('Please enter your room number.'); }

    // Email kisi aur ka to nahi?
    $taken = one_value($conn, 'SELECT id FROM users WHERE email = ? AND id <> ?', 'si', [$email, $uid]);
    if ($taken) { fail('This email is already used by another account.'); }

    // Student ID update nahi hota
    $stmt = $conn->prepare('UPDATE users SET name = ?, email = ?, phone = ?, hostel = ?, room = ? WHERE id = ?');
    $stmt->bind_param('sssssi', $name, $email, $phone, $hostel, $room, $uid);
    $stmt->execute();
    $_SESSION['name'] = $name;
    redirect_flash('profile.php', 'success', 'Profile updated.');
}

if ($action === 'password') {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_new_password'] ?? '';

    if (strlen($new) < 8) { fail('New password must be at least 8 characters.'); }
    if ($new !== $confirm) { fail('New passwords do not match.'); }

    $hash = one_value($conn, 'SELECT password FROM users WHERE id = ?', 'i', [$uid]);
    if (!$hash || !password_verify($current, $hash)) { fail('Current password is incorrect.'); }

    $newHash = password_hash($new, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE users SET password = ? WHERE id = ?');
    $stmt->bind_param('si', $newHash, $uid);
    $stmt->execute();
    redirect_flash('profile.php', 'success', 'Password changed successfully.');
}

fail('Invalid request.');
