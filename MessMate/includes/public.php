<?php
// Public pages (Home, Menu, About, Contact) ke liye shared helpers.
require_once __DIR__ . '/layout.php';       // auth.php + badge() waghera
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/menu_helpers.php';

// Navbar ke buttons: login hone par Dashboard + Logout, warna Login + Sign Up.
// $root = '' (index.php ke liye) ya '../' (pages/ ke liye)
function nav_auth_buttons(string $root = ''): void {
    if (is_logged_in()) {
        $dash = $root . ($_SESSION['role'] === 'admin' ? 'admin' : 'student') . '/dashboard.php';
        echo '<a class="btn btn-outline-primary" href="' . e($dash) . '">Dashboard</a>';
        echo '<a class="btn btn-primary" href="' . e($root) . 'pages/logout.php">Logout</a>';
    } else {
        echo '<a class="btn btn-outline-primary" href="' . e($root) . 'pages/login.php">Login</a>';
        echo '<a class="btn btn-primary" href="' . e($root) . 'pages/register.php">Sign Up</a>';
    }
}

// Redirect ke baad ka message toast me (main.js ke baad chalta hai)
function public_flash(): void {
    $flash = flash_get();
    if (!$flash) return;
    $f = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP;
    echo '<script>showToast(' . json_encode($flash['msg'], $f) . ', ' . json_encode($flash['type'], $f) . ');</script>' . "\n";
}
