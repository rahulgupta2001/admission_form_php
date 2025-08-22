<?php
session_start();

// 1️⃣ Enable error reporting for debugging (optional, remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "config.php";
include "functions.php";

// Helper function to redirect with error message
function redirect_with_error($msg) {
    $_SESSION['register_error'] = $msg;
    header("Location: register.php");
    exit;
}

// 2️⃣ Get and sanitize inputs
$fname  = trim($_POST['first_name'] ?? '');
$mname  = trim($_POST['middle_name'] ?? '');
$lname  = trim($_POST['last_name'] ?? '');
$full   = trim($_POST['full_name'] ?? '');
$mobile = preg_replace('/\D/', '', $_POST['mobile'] ?? '');
$email  = trim($_POST['email'] ?? '');
$pass   = $_POST['password'] ?? '';
$conf   = $_POST['confirm_password'] ?? '';

// 3️⃣ Password confirmation
if ($pass !== $conf) redirect_with_error('Password & Confirm Password must match.');

// 4️⃣ Mobile validation
if (!preg_match('/^\d{10}$/', $mobile)) redirect_with_error('Mobile must be 10 digits.');

// 5️⃣ Photo validation
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    redirect_with_error('Please upload a valid photo.');
}

// 6️⃣ Validate and save photo
list($okP, $msgP) = accept_image($_FILES['photo']);
if (!$okP) redirect_with_error("Photo error: $msgP");

list($saved, $pathPhoto) = save_upload($_FILES['photo'], 'user_photo');
if (!$saved) redirect_with_error("Error saving photo: $pathPhoto");

// 7️⃣ Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
if (!$stmt) redirect_with_error("Database error: " . $conn->error);

$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    redirect_with_error('Email already registered.');
}
$stmt->close();

// 8️⃣ Hash password securely
$hash = password_hash($pass, PASSWORD_BCRYPT);

// 9️⃣ Insert user into database
$stmt = $conn->prepare("INSERT INTO users(first_name, middle_name, last_name, full_name, mobile, email, password, photo) VALUES (?,?,?,?,?,?,?,?)");
if (!$stmt) redirect_with_error("Database error: " . $conn->error);

$stmt->bind_param("ssssssss", $fname, $mname, $lname, $full, $mobile, $email, $hash, $pathPhoto);

if ($stmt->execute()) {
    $_SESSION['register_success'] = "Registration successful! You can now login.";
    header("Location: login.php");
    exit;
} else {
    redirect_with_error("Error saving user: " . $stmt->error);
}

$stmt->close();
$conn->close();
?>
