<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: feedback.php'); exit; }
csrf_check();

$meal    = $_POST['meal_type'] ?? '';
$date    = $_POST['feedback_date'] ?? '';
$comment = trim($_POST['comment'] ?? '');
$r = [];
foreach (['taste', 'quality', 'hygiene', 'quantity', 'rating'] as $k) {
    $r[$k] = (int)($_POST[$k] ?? 0);
}

function fail(string $msg): void { redirect_flash('feedback.php', 'danger', $msg); }

if (!in_array($meal, ['Breakfast', 'Lunch', 'Dinner'], true)) { fail('Please select a meal.'); }
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) { fail('Please choose a valid date.'); }
if ($date > date('Y-m-d')) { fail('Feedback date cannot be in the future.'); }
foreach ($r as $v) { if ($v < 1 || $v > 5) { fail('Please give all ratings from 1 to 5 stars.'); } }
if (mb_strlen($comment) < 5 || mb_strlen($comment) > 1000) { fail('Comment must be 5 to 1000 characters.'); }

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare(
    'INSERT INTO feedback (student_id, meal_type, feedback_date, taste, quality, hygiene, quantity, rating, comment)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param('issiiiiis', $uid, $meal, $date, $r['taste'], $r['quality'], $r['hygiene'], $r['quantity'], $r['rating'], $comment);
$stmt->execute();

redirect_flash('feedback.php', 'success', 'Thank you! Your feedback was submitted.');
