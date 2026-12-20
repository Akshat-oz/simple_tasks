<?php
// AUTHORIZED REGISTRATION
// Sirf wahi student register kar sakta hai jo admin ki "Authorized List" (hostel_students table)
// me hai: Student ID + wahi registered phone number match hona chahiye.
// Name / hostel / room form se nahi, authorized list se aate hain (koi fake detail nahi daal sakta).
require_once '../includes/auth.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit;
}
csrf_check();

const REG_MAX_FAILS = 8;     // ek IP se itni galat koshish ke baad rok
const REG_LOCK_MIN  = 15;

function back(string $msg): void {
    flash_set('danger', $msg);
    header('Location: register.php');
    exit;
}

$student_id = strtolower(trim($_POST['student_id'] ?? ''));
$phone      = trim($_POST['phone'] ?? '');
$email      = strtolower(trim($_POST['email'] ?? ''));
$password   = $_POST['password'] ?? '';
$confirm    = $_POST['confirm_password'] ?? '';
$terms      = isset($_POST['terms']);

// ---- Basic validation ----
if ($student_id === '' || $phone === '' || $email === '') {
    back('Please fill all required fields.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
    back('Enter a valid email address.');
}
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    back('Phone number must be 10 digits.');
}
if (strlen($password) < 8) {
    back('Password must be at least 8 characters.');
}
if ($password !== $confirm) {
    back('Passwords do not match.');
}
if (!$terms) {
    back('You must agree to the terms and conditions.');
}

// ---- Brute-force rok: galat ID/phone guess karne walon ke liye (login_attempts table reuse) ----
$conn->query(
    'CREATE TABLE IF NOT EXISTS login_attempts (
        id INT AUTO_INCREMENT PRIMARY KEY, ident VARCHAR(120) NOT NULL, ip VARCHAR(45) NOT NULL,
        attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_ident_ip (ident, ip, attempted_at), INDEX idx_ip (ip, attempted_at))'
);
$ip = client_ip();
$stmt = $conn->prepare("SELECT COUNT(*) FROM login_attempts WHERE ident = 'register' AND ip = ? AND attempted_at > (NOW() - INTERVAL " . (int)REG_LOCK_MIN . " MINUTE)");
$stmt->bind_param('s', $ip);
$stmt->execute();
$fails = (int)$stmt->get_result()->fetch_row()[0];
$stmt->close();
if ($fails >= REG_MAX_FAILS) {
    back('Too many failed attempts. Please try again after ' . REG_LOCK_MIN . ' minutes.');
}

function reg_fail(mysqli $conn, string $ip, string $msg): void {
    $ins = $conn->prepare("INSERT INTO login_attempts (ident, ip) VALUES ('register', ?)");
    $ins->bind_param('s', $ip);
    $ins->execute();
    $ins->close();
    back($msg);
}

// ---- Authorized list check ----
$stmt = $conn->prepare('SELECT id, student_id, name, phone, hostel, room, status, user_id FROM hostel_students WHERE LOWER(student_id) = ? LIMIT 1');
$stmt->bind_param('s', $student_id);
$stmt->execute();
$auth = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Dono galtiyon par ek hi message (taaki koi guess na kar sake ki kaunsi ID list me hai)
$notAuthorized = 'Registration is only for hostel/mess students. Your Student ID and registered phone number do not match the hostel records. Please contact the mess office.';
if (!$auth || !hash_equals((string)$auth['phone'], $phone)) {
    reg_fail($conn, $ip, $notAuthorized);
}
if ($auth['status'] !== 'Allowed') {
    back('Your registration is blocked. Please contact the mess office.');
}
if ($auth['user_id'] !== null) {
    back('This Student ID is already registered. Please login.');
}

// ---- Duplicate email / ID check ----
$stmt = $conn->prepare('SELECT id FROM users WHERE email = ? OR LOWER(student_id) = ?');
$stmt->bind_param('ss', $email, $student_id);
$stmt->execute();
$dup = $stmt->get_result()->num_rows > 0;
$stmt->close();
if ($dup) {
    back('This email or Student ID is already registered.');
}

// ---- Account banao (details authorized list se) + list me judo (transaction) ----
$hash = password_hash($password, PASSWORD_DEFAULT);
try {
    $conn->begin_transaction();
    $stmt = $conn->prepare(
        "INSERT INTO users (name, student_id, email, phone, hostel, room, password, role, terms_accepted_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, 'student', NOW())"
    );
    $stmt->bind_param('sssssss', $auth['name'], $auth['student_id'], $email, $auth['phone'], $auth['hostel'], $auth['room'], $hash);
    $stmt->execute();
    $newId = (int)$conn->insert_id;
    $stmt->close();

    // user_id IS NULL wali shart se do log ek saath ek hi ID claim nahi kar sakte
    $upd = $conn->prepare("UPDATE hostel_students SET user_id = ? WHERE id = ? AND user_id IS NULL AND status = 'Allowed'");
    $upd->bind_param('ii', $newId, $auth['id']);
    $upd->execute();
    if ($upd->affected_rows !== 1) {
        throw new RuntimeException('already claimed');
    }
    $upd->close();
    $conn->commit();
} catch (Throwable $ex) {
    $conn->rollback();
    back('Could not create the account. This ID/email may already be registered.');
}

header('Location: login.php?registered=1');
exit;
