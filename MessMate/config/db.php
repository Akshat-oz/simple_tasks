<?php
// Database connection (XAMPP default: user root, password khali)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli('localhost', 'root', '', 'messmate_db');
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    die('Database connection failed. XAMPP me MySQL start hai aur messmate_db import hua hai?');
}
