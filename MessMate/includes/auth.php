<?php
// Har protected page ke top par:
//   require_once '../includes/auth.php';
//   require_role('student');     // ya 'admin'

// URL me 'index.php/' (extra slash) ho to relative CSS/JS path toot jate hain (page bina style ke dikhta hai).
// Aise URL ko apne aap sahi URL par bhej do.
if (!empty($_SERVER['PATH_INFO']) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    header('Location: ' . $_SERVER['SCRIPT_NAME'], true, 302);
    exit;
}

// Session cookie ko safe banate hain: JS se padhi nahi ja sakti (httponly),
// dusri site se aayi request ke saath nahi jati (SameSite), HTTPS par secure.
if (session_status() === PHP_SESSION_NONE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

// Sahi role nahi hai to login page par bhej deta hai.
// Path: student/ aur admin/ folders se ye ../pages/login.php par jata hai.
function require_role(string $role): void {
    if (!is_logged_in() || ($_SESSION['role'] ?? '') !== $role) {
        flash_set('danger', 'Please login first.');
        header('Location: ../pages/login.php');
        exit;
    }
}

// Output me user ka text dikhate waqt hamesha ye use karo (XSS se bachav)
function e($text): string {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}
// CSRF token: har POST form me hidden field, aur handler me check
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    $sent = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(403);
        die('Invalid request (CSRF check failed). Referes the page and try again.');
    }
}

// Ek baar dikhne wala message (redirect ke baad)
function flash_set(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Visitor ka IP (login attempts limit ke liye)
function client_ip(): string {
    return substr($_SERVER['REMOTE_ADDR'] ?? 'unknown', 0, 45);
}
