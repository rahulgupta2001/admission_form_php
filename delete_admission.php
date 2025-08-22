<?php
include "config.php"; include "functions.php"; require_login();
$aid = intval($_GET['id'] ?? 0);
if(!$aid){ echo "<script>alert('Invalid ID'); history.back();</script>"; exit; }
$stmt = $conn->prepare("DELETE FROM admissions WHERE admission_id=?");
$stmt->bind_param("i",$aid);
$stmt->execute();
echo "<script>alert('Deleted'); window.location='admin_dashboard.php';</script>";
