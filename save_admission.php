<?php
include "config.php";
include "functions.php";
require_login();

// ---------------- Helper for file upload ----------------
function uploadFile($file, $folder = "uploads/") {
    if (!is_dir($folder)) mkdir($folder, 0777, true); // create folder if not exists
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . "_" . basename($file['name']);
    $target = $folder . $filename;
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return $target;
    }
    return null;
}

// ---------------- Collect POST data ----------------
$user_email = $_SESSION['user'];
// Fetch user_id from users table
$stmt_user = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt_user->bind_param("s", $user_email);
$stmt_user->execute();
$res_user = $stmt_user->get_result();
if ($res_user->num_rows === 0) {
    die("User not found.");
}
$user_id = $res_user->fetch_assoc()['id'];

$title = $_POST['title'];
$first_name = $_POST['first_name'];
$middle_name = $_POST['middle_name'] ?? '';
$last_name = $_POST['last_name'];
$full_name = trim($first_name . " " . $middle_name . " " . $last_name);
$mother_name = $_POST['mother_name'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$taluka = $_POST['taluka'];
$district = $_POST['district'];
$pin_code = $_POST['pin_code'];
$state = $_POST['state'];
$mobile = $_POST['mobile'];
$email = $_POST['email'];
$aadhaar = $_POST['aadhaar'];
$dob = $_POST['dob'];
$age = isset($_POST['age']) ? (int)$_POST['age'] : 0;
$religion = $_POST['religion'];
$caste_category = $_POST['caste_category'];
$caste = $_POST['caste'];
$handicapped = $_POST['handicapped'];

// ---------------- File uploads ----------------
$caste_certificate = isset($_FILES['caste_certificate']) ? uploadFile($_FILES['caste_certificate']) : null;
$marksheet = isset($_FILES['marksheet']) ? uploadFile($_FILES['marksheet']) : null;
$photo = isset($_FILES['photo']) ? uploadFile($_FILES['photo']) : null;
$signature = isset($_FILES['signature']) ? uploadFile($_FILES['signature']) : null;

// ---------------- Validate uploads ----------------
if (!$marksheet || !$photo || !$signature) {
    die("Please upload all required files correctly.");
}

// ---------------- Insert into admissions ----------------
$sql = "INSERT INTO admissions
(user_id, title, first_name, middle_name, last_name, full_name, mother_name, gender,
 address, taluka, district, pin_code, state, mobile, email, aadhaar, dob, age,
 religion, caste_category, caste, caste_certificate, marksheet, photo, signature, handicapped)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "issssssssssssssissssssssss",
    $user_id, $title, $first_name, $middle_name, $last_name, $full_name, $mother_name, $gender,
    $address, $taluka, $district, $pin_code, $state, $mobile, $email, $aadhaar, $dob, $age,
    $religion, $caste_category, $caste, $caste_certificate, $marksheet, $photo, $signature, $handicapped
);


if ($stmt->execute()) {
    // Successful insert → redirect to report
    header("Location: report.php");
    exit;
} else {
    die("Error saving admission: " . $stmt->error);
}
?>
