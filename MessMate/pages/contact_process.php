<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$from = ($_POST['from'] ?? '') === 'home' ? '../index.php#contact' : 'contact.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . $from); exit; }
csrf_check();

function fail(string $to, string $msg): void { redirect_flash($to, 'danger', $msg); }

// Honeypot: insaan ko ye chhupa hua field dikhta nahi, spam bots ise bhar dete hain.
// Bot ko "sent" dikha dete hain, par kuch save nahi karte.
if (trim($_POST['website'] ?? '') !== '') {
    redirect_flash($from, 'success', 'Message sent! We will reply soon.');
}

// Same visitor 30 second me dobara message nahi bhej sakta
if (isset($_SESSION['last_contact']) && time() - (int)$_SESSION['last_contact'] < 30) {
    fail($from, 'Please wait a few seconds before sending another message.');
}

$name    = trim($_POST['name'] ?? '');
$email   = strtolower(trim($_POST['email'] ?? ''));
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || mb_strlen($name) > 100) { fail($from, 'Please enter your name.'); }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { fail($from, 'Please enter a valid email address.'); }
if ($phone !== '' && !preg_match('/^[0-9]{10}$/', $phone)) { fail($from, 'Phone number must be 10 digits.'); }
if (mb_strlen($subject) > 100) { fail($from, 'Subject is too long.'); }
if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) { fail($from, 'Message must be 10 to 2000 characters.'); }

$phoneVal = $phone === '' ? null : $phone;
$subjectVal = $subject === '' ? null : $subject;
$stmt = $conn->prepare('INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('sssss', $name, $email, $phoneVal, $subjectVal, $message);
$stmt->execute();
$_SESSION['last_contact'] = time();

redirect_flash($from, 'success', 'Message sent! We will reply soon.');
