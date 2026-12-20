<?php
require_once '../includes/auth.php';
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}
csrf_check();

// Login attempts ki limit
const MAX_FAILS_PER_USER = 5;    // ek hi ID + ek hi IP se itni galat koshish
const MAX_FAILS_PER_IP   = 20;   // ek IP se (koi bhi ID) itni galat koshish
const LOCK_MINUTES       = 15;   // itni der baad dobara try kar sakte hain

function back(string $msg): void {
    flash_set('danger', $msg);   // URL me message nahi, session flash (fake message link se bachav)
    header('Location: login.php');
    exit;
}

// Lock lagne par: message + form disable karne ka flag (server hi asli rok hai, ye sirf UI ke liye)
function lock_out(): void {
    $_SESSION['login_locked_until'] = time() + LOCK_MINUTES * 60;
    back('Too many failed attempts. Please try again after ' . LOCK_MINUTES . ' minutes.');
}

$role     = $_POST['role'] ?? '';
$username = strtolower(trim($_POST['username'] ?? ''));
$password = $_POST['password'] ?? '';

if (!in_array($role, ['student', 'admin'], true) || $username === '' || $password === '') {
    back('Please fill all fields.');
}

// Table pehli baar apne aap ban jati hai (dobara SQL import karne ki zarurat nahi)
$conn->query(
    'CREATE TABLE IF NOT EXISTS login_attempts (
        id           INT AUTO_INCREMENT PRIMARY KEY,
        ident        VARCHAR(120) NOT NULL,
        ip           VARCHAR(45)  NOT NULL,
        attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_ident_ip (ident, ip, attempted_at),
        INDEX idx_ip (ip, attempted_at)
    )'
);

$ident  = mb_substr($username, 0, 120);
$ip     = client_ip();
$window = '(NOW() - INTERVAL ' . (int)LOCK_MINUTES . ' MINUTE)';

// Pehle check: kya ye ID/IP abhi locked hai?
$stmt = $conn->prepare("SELECT COUNT(*) FROM login_attempts WHERE ident = ? AND ip = ? AND attempted_at > $window");
$stmt->bind_param('ss', $ident, $ip);
$stmt->execute();
$failsUser = (int)$stmt->get_result()->fetch_row()[0];
$stmt->close();

$stmt = $conn->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND attempted_at > $window");
$stmt->bind_param('s', $ip);
$stmt->execute();
$failsIp = (int)$stmt->get_result()->fetch_row()[0];
$stmt->close();

if ($failsUser >= MAX_FAILS_PER_USER || $failsIp >= MAX_FAILS_PER_IP) {
    lock_out();
}

// Email ya Student ID, dono se login ho sakta hai
$stmt = $conn->prepare(
    'SELECT id, name, password, role, status FROM users
     WHERE (LOWER(email) = ? OR LOWER(student_id) = ?) AND role = ? LIMIT 1'
);
$stmt->bind_param('sss', $username, $username, $role);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Same message dono cases me, taaki koi guess na kar sake ki user exist karta hai ya nahi
if (!$user || !password_verify($password, $user['password'])) {
    $ins = $conn->prepare('INSERT INTO login_attempts (ident, ip) VALUES (?, ?)');
    $ins->bind_param('ss', $ident, $ip);
    $ins->execute();
    $ins->close();
    $conn->query('DELETE FROM login_attempts WHERE attempted_at < (NOW() - INTERVAL 1 DAY)');

    // Ye galat koshish gin ke: agar limit poori ho gayi to abhi hi lock karo
    if ($failsUser + 1 >= MAX_FAILS_PER_USER || $failsIp + 1 >= MAX_FAILS_PER_IP) {
        lock_out();
    }
    back('Invalid ID, password or role.');
}
if ($user['status'] !== 'Active') {
    back('Your account is disabled. Please contact the admin.');
}

// Sahi login: is ID + IP ki galat koshishen saaf
$clr = $conn->prepare('DELETE FROM login_attempts WHERE ident = ? AND ip = ?');
$clr->bind_param('ss', $ident, $ip);
$clr->execute();
$clr->close();

unset($_SESSION['login_locked_until']);
session_regenerate_id(true);   // session fixation se bachav
$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['name']    = $user['name'];
$_SESSION['role']    = $user['role'];

$upd = $conn->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
$upd->bind_param('i', $user['id']);
$upd->execute();

header('Location: ../' . $user['role'] . '/dashboard.php');
exit;
