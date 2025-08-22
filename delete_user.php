<?php
include "config.php";
include "functions.php";
require_login();

// Only admin can delete
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$uid = intval($_GET['id'] ?? 0);
if (!$uid) {
    echo "<script>alert('Invalid User ID'); history.back();</script>";
    exit;
}

// Delete user's admissions first
$stmt1 = $conn->prepare("DELETE FROM admissions WHERE user_id=?");
$stmt1->bind_param("i", $uid);
$stmt1->execute();

// Then delete the user
$stmt2 = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt2->bind_param("i", $uid);
$stmt2->execute();

echo "<script>alert('User deleted successfully'); window.location='admin_dashboard.php';</script>";
?>
