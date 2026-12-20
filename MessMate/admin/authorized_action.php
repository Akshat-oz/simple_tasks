<?php
require_once '../includes/layout.php';
require_once '../config/db.php';
admin_post_guard('authorized.php');

const HOSTELS = ['Boys Hostel A', 'Boys Hostel B', 'Girls Hostel'];

function back(string $type, string $msg): void { redirect_flash('authorized.php', $type, $msg); }

// Ek row ki fields check karke saaf values (ya error text) deta hai
function clean_row(array $in, ?string &$err): ?array {
    $r = [
        'student_id' => strtolower(trim($in['student_id'] ?? '')),
        'name'       => trim($in['name'] ?? ''),
        'phone'      => trim($in['phone'] ?? ''),
        'hostel'     => trim($in['hostel'] ?? ''),
        'room'       => trim($in['room'] ?? ''),
    ];
    if ($r['student_id'] === '' || mb_strlen($r['student_id']) > 30 || !preg_match('/^[a-z0-9._-]+$/', $r['student_id'])) { $err = 'Invalid Student ID'; return null; }
    if ($r['name'] === '' || mb_strlen($r['name']) > 100)  { $err = 'Invalid name'; return null; }
    if (!preg_match('/^[0-9]{10}$/', $r['phone']))         { $err = 'Phone must be 10 digits'; return null; }
    if (!in_array($r['hostel'], HOSTELS, true))            { $err = 'Invalid hostel'; return null; }
    if ($r['room'] === '' || mb_strlen($r['room']) > 20)   { $err = 'Invalid room'; return null; }
    return $r;
}

$action = $_POST['action'] ?? '';

if ($action === 'add') {
    $r = clean_row($_POST, $err);
    if (!$r) { back('danger', $err); }
    if (one_value($conn, 'SELECT id FROM hostel_students WHERE student_id = ?', 's', [$r['student_id']])) {
        back('danger', 'This Student ID is already in the list.');
    }
    $stmt = $conn->prepare('INSERT INTO hostel_students (student_id, name, phone, hostel, room) VALUES (?,?,?,?,?)');
    $stmt->bind_param('sssss', $r['student_id'], $r['name'], $r['phone'], $r['hostel'], $r['room']);
    $stmt->execute();
    back('success', 'Student added to the authorized list.');
}

if ($action === 'import') {
    $f = $_FILES['csv'] ?? null;
    if (!$f || $f['error'] !== UPLOAD_ERR_OK || $f['size'] > 1024 * 1024) { back('danger', 'Upload a CSV file (max 1 MB).'); }
    $fh = fopen($f['tmp_name'], 'r');
    $header = fgetcsv($fh);
    if ($header && isset($header[0])) { $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]); }   // Excel BOM hatao
    $header = array_map(fn($h) => strtolower(trim((string)$h)), $header ?: []);
    foreach (['student_id', 'name', 'phone', 'hostel', 'room'] as $col) {
        if (!in_array($col, $header, true)) { fclose($fh); back('danger', 'CSV header must be: student_id,name,phone,hostel,room'); }
    }
    $ins = $conn->prepare('INSERT IGNORE INTO hostel_students (student_id, name, phone, hostel, room) VALUES (?,?,?,?,?)');
    $added = $skipped = $bad = 0; $n = 0;
    while (($line = fgetcsv($fh)) !== false) {
        if (++$n > 2000) { break; }
        if (count($line) === 1 && trim((string)$line[0]) === '') { continue; }
        $assoc = [];
        foreach ($header as $i => $col) { $assoc[$col] = $line[$i] ?? ''; }
        $r = clean_row($assoc, $err);
        if (!$r) { $bad++; continue; }
        $ins->bind_param('sssss', $r['student_id'], $r['name'], $r['phone'], $r['hostel'], $r['room']);
        $ins->execute();
        if ($ins->affected_rows === 1) { $added++; } else { $skipped++; }
    }
    fclose($fh);
    back($added > 0 ? 'success' : 'warning', "Import done: $added added, $skipped already existed, $bad invalid rows skipped.");
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) { back('danger', 'Invalid request.'); }
$row = all_rows($conn, 'SELECT id, status, user_id FROM hostel_students WHERE id = ?', 'i', [$id])[0] ?? null;
if (!$row) { back('danger', 'Record not found.'); }

if ($action === 'toggle') {
    $new = $row['status'] === 'Allowed' ? 'Blocked' : 'Allowed';
    $stmt = $conn->prepare('UPDATE hostel_students SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $new, $id);
    $stmt->execute();
    if ($row['user_id']) {   // registered student ka login bhi band / chalu
        $us = $new === 'Blocked' ? 'Disabled' : 'Active';
        $stmt = $conn->prepare("UPDATE users SET status = ? WHERE id = ? AND role = 'student'");
        $stmt->bind_param('si', $us, $row['user_id']);
        $stmt->execute();
    }
    back('success', $new === 'Blocked' ? 'Student blocked.' : 'Student allowed.');
}

if ($action === 'update') {
    $in = $_POST;
    $existing = one_value($conn, 'SELECT student_id FROM hostel_students WHERE id = ?', 'i', [$id]);
    $in['student_id'] = $existing;   // ID badli nahi jati
    $r = clean_row($in, $err);
    if (!$r) { back('danger', $err); }
    $stmt = $conn->prepare('UPDATE hostel_students SET name=?, phone=?, hostel=?, room=? WHERE id=?');
    $stmt->bind_param('ssssi', $r['name'], $r['phone'], $r['hostel'], $r['room'], $id);
    $stmt->execute();
    back('success', 'Record updated. (A registered student\'s own account details are edited from the Students page.)');
}

if ($action === 'delete') {
    $stmt = $conn->prepare('DELETE FROM hostel_students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    back('success', 'Removed from the authorized list.');
}

back('danger', 'Invalid request.');
