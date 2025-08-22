<?php
session_start();
include "config.php";

// ----------------- CAPTURE POST DATA -----------------
$email   = trim($_POST['email'] ?? '');
$pass    = $_POST['password'] ?? '';
$captcha = trim($_POST['captcha'] ?? '');

// ----------------- CAPTCHA VALIDATION -----------------
if (!isset($_SESSION['captcha']) || $captcha !== $_SESSION['captcha']) {
    $_SESSION['login_error'] = "Invalid CAPTCHA.";
    header("Location: login.php");
    exit;
}

// Clear CAPTCHA after checking to prevent reuse
unset($_SESSION['captcha']);

// ----------------- INPUT VALIDATION -----------------
if (empty($email) || empty($pass)) {
    $_SESSION['login_error'] = "Email and password are required.";
    header("Location: login.php");
    exit;
}

// ----------------- USER AUTHENTICATION -----------------
$stmt = $conn->prepare("SELECT id, email, password, role FROM users WHERE email=? LIMIT 1");
if (!$stmt) {
    $_SESSION['login_error'] = "Database error: ".$conn->error;
    header("Location: login.php");
    exit;
}

$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    $_SESSION['login_error'] = "User not found.";
    header("Location: login.php");
    exit;
}

$row = $res->fetch_assoc();

// ----------------- VERIFY PASSWORD -----------------
if (!password_verify($pass, $row['password'])) {
    $_SESSION['login_error'] = "Incorrect password.";
    header("Location: login.php");
    exit;
}

// ----------------- LOGIN SUCCESS -----------------
$_SESSION['user_id'] = $row['id'];
$_SESSION['user']    = $row['email'];
$_SESSION['role']    = strtolower(trim($row['role'])); // store role in session
$_SESSION['login_success'] = "Login successful! Welcome back.";

// ----------------- REDIRECT TO SINGLE DASHBOARD -----------------
if($_SESSION['role'] === "admin"){
header("Location: admin_dashboard.php");}
else{
header("Location: dashboard.php");

}
exit;
?>
