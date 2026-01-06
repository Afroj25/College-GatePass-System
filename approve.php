<?php
require_once 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$role = $_SESSION['role'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: login.php"); exit; }
$id = intval($_POST['id']);
$action = $_POST['action'] ?? '';

if (!$id || !$action) { die("Invalid"); }

if ($action === 'approve_coord' && $role === 'coordinator') {
    $coord_comment = trim($_POST['coord_comment'] ?? '');
    $stmt = $mysqli->prepare("UPDATE gatepasses SET status='ApprovedByCoord', coord_comment=? WHERE id=?");
    $stmt->bind_param("si",$coord_comment,$id);
    $stmt->execute();
    header("Location: view_requests_coord.php"); exit;
}
elseif ($action === 'reject_coord' && $role === 'coordinator') {
    $coord_comment = trim($_POST['coord_comment'] ?? '');
    $stmt = $mysqli->prepare("UPDATE gatepasses SET status='Rejected', coord_comment=? WHERE id=?");
    $stmt->bind_param("si",$coord_comment,$id);
    $stmt->execute();
    header("Location: view_requests_coord.php"); exit;
}
elseif ($action === 'approve_hod' && $role === 'hod') {
    $hod_comment = trim($_POST['hod_comment'] ?? '');
    $stmt = $mysqli->prepare("UPDATE gatepasses SET status='ApprovedByHOD', hod_comment=? WHERE id=?");
    $stmt->bind_param("si",$hod_comment,$id);
    $stmt->execute();
    header("Location: view_requests_hod.php"); exit;
}
elseif ($action === 'reject_hod' && $role === 'hod') {
    $hod_comment = trim($_POST['hod_comment'] ?? '');
    $stmt = $mysqli->prepare("UPDATE gatepasses SET status='Rejected', hod_comment=? WHERE id=?");
    $stmt->bind_param("si",$hod_comment,$id);
    $stmt->execute();
    header("Location: view_requests_hod.php"); exit;
}
else {
    die("Unauthorized or invalid action.");
}
