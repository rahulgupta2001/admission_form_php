<?php
session_start();
include "config.php";
include "functions.php";
require_login();

// Only admin can export
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Access denied");
}

$fn = "admissions_" . date("Ymd_His") . ".xls";
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=$fn");
header("Pragma: no-cache");
header("Expires: 0");

// Fetch admissions joined with users for full name/email
$sql = "SELECT a.*, u.first_name, u.middle_name, u.last_name, u.email 
        FROM admissions a
        JOIN users u ON a.user_id = u.id
        ORDER BY a.admission_id DESC";
$res = $conn->query($sql);

// Column headers
echo "Admission ID\tUser Full Name\tEmail\tTitle\tFirst Name\tMiddle Name\tLast Name\tFull Name\tMother Name\tGender\tAddress\tTaluka\tDistrict\tPin Code\tState\tMobile\tAadhaar\tDOB\tAge\tReligion\tCaste Category\tCaste\tHandicapped\tCaste Certificate\tMarksheet\tPhoto\tSignature\n";

// Output rows
while ($r = $res->fetch_assoc()) {
    $userFullName = $r['first_name'] . ' ' . $r['middle_name'] . ' ' . $r['last_name'];
    $row = [
        $r['admission_id'],
        $userFullName,
        $r['email'],
        $r['title'],
        $r['first_name'],
        $r['middle_name'],
        $r['last_name'],
        $r['full_name'],
        $r['mother_name'],
        $r['gender'],
        $r['address'],
        $r['taluka'],
        $r['district'],
        $r['pin_code'],
        $r['state'],
        $r['mobile'],
        $r['aadhaar'],
        $r['dob'],
        $r['age'],
        $r['religion'],
        $r['caste_category'],
        $r['caste'],
        $r['handicapped'],
        $r['caste_certificate'],
        $r['marksheet'],
        $r['photo'],
        $r['signature']
    ];

    // Clean tabs/newlines for Excel
    echo implode("\t", array_map(fn($v) => str_replace(["\t", "\n", "\r"], ' ', $v), $row)) . "\n";
}
