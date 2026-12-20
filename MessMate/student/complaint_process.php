<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
require_role('student');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: complaints.php'); exit; }
csrf_check();

function fail(string $msg): void { redirect_flash('complaints.php', 'danger', $msg); }

$categories = ['Taste', 'Quality', 'Hygiene', 'Quantity', 'Food Temperature', 'Foreign Object', 'Other'];
$category = $_POST['complaint_category'] ?? '';
$meal     = $_POST['meal_type'] ?? '';
$date     = $_POST['complaint_date'] ?? '';
$desc     = trim($_POST['description'] ?? '');

if (!in_array($category, $categories, true)) { fail('Please select a category.'); }
if (!in_array($meal, ['Breakfast', 'Lunch', 'Dinner'], true)) { fail('Please select a meal.'); }
$d = DateTime::createFromFormat('Y-m-d', $date);
if (!$d || $d->format('Y-m-d') !== $date) { fail('Please choose a valid date.'); }
if ($date > date('Y-m-d')) { fail('Date cannot be in the future.'); }
if (mb_strlen($desc) < 10 || mb_strlen($desc) > 2000) { fail('Description must be 10 to 2000 characters.'); }

// ---- Optional photo upload ----
$imageName = null;
if (!empty($_FILES['complaint_image']['name'])) {
    $f = $_FILES['complaint_image'];
    if ($f['error'] !== UPLOAD_ERR_OK) { fail('Photo upload failed. Please try again.'); }
    if ($f['size'] > 2 * 1024 * 1024) { fail('Image must be smaller than 2 MB.'); }

    // Asli file type check (extension par bharosa nahi)
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    if (!isset($allowed[$mime])) { fail('Only JPG, PNG, WEBP or GIF images are allowed.'); }

    $dir = __DIR__ . '/../uploads';
    if (!is_dir($dir)) { mkdir($dir, 0755, true); }
    $imageName = 'c_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $imageName)) { fail('Could not save the photo.'); }
}

$uid = (int)$_SESSION['user_id'];
$stmt = $conn->prepare(
    'INSERT INTO complaints (student_id, complaint_category, meal_type, complaint_date, description, complaint_image)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param('isssss', $uid, $category, $meal, $date, $desc, $imageName);
$stmt->execute();

$_SESSION['new_complaint'] = $conn->insert_id;
header('Location: complaints.php');
exit;
