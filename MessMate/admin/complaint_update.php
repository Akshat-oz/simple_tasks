<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: complaints.php');
    exit;
}
csrf_check();

function done(string $type, string $msg): void {
    flash_set($type, $msg);
    header('Location: complaints.php');
    exit;
}

$id       = (int)($_POST['complaint_id'] ?? 0);
$action   = $_POST['action'] ?? '';
$response = trim($_POST['admin_response'] ?? '');

if ($id <= 0 || !in_array($action, ['save_response', 'in_progress', 'resolved'], true)) {
    done('danger', 'Invalid request.');
}
if (mb_strlen($response) > 2000) {
    done('danger', 'Response is too long (max 2000 characters).');
}

// Current status database se (browser ke bheje hue status par bharosa nahi)
$stmt = $conn->prepare('SELECT status FROM complaints WHERE complaint_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    done('danger', 'Complaint not found.');
}
$current = $row['status'];

// Business rules (JS wale rules hi, par ab server par bhi)
if ($action === 'resolved') {
    if ($response === '') {
        done('danger', 'Please write a response before marking the complaint as resolved.');
    }
    $newStatus = 'Resolved';
    $msg = "Complaint C-$id marked as Resolved.";
} elseif ($action === 'in_progress') {
    if ($current !== 'Pending') {
        done('warning', 'Only a Pending complaint can be marked In Progress.');
    }
    $newStatus = 'In Progress';
    $msg = "Complaint C-$id marked as In Progress.";
} else { // save_response: status wahi rahega
    $newStatus = $current;
    $msg = "Response saved for complaint C-$id.";
}

$resp = ($response === '') ? null : $response;
$stmt = $conn->prepare('UPDATE complaints SET status = ?, admin_response = ? WHERE complaint_id = ?');
$stmt->bind_param('ssi', $newStatus, $resp, $id);
$stmt->execute();
$stmt->close();

done('success', $msg);
