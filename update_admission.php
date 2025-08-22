<?php
session_start();
include "config.php";
include "functions.php";

require_login();

// Get admission ID
$aid = intval($_POST['admission_id'] ?? 0);
if(!$aid){
    echo "<script>alert('Invalid admission id'); history.back();</script>"; 
    exit;
}

// ---------------------- VALIDATIONS ----------------------
$pin = $_POST['pin_code'] ?? '';
if(!preg_match('/^\d{6}$/',$pin)){
    echo "<script>alert('Pin code must be 6 digits'); history.back();</script>"; exit;
}

$mobile = $_POST['mobile'] ?? '';
if(!preg_match('/^\d{10}$/',$mobile)){
    echo "<script>alert('Mobile must be 10 digits'); history.back();</script>"; exit;
}

$aadhaar = $_POST['aadhaar'] ?? '';
if(!preg_match('/^\d{12}$/',$aadhaar)){
    echo "<script>alert('Aadhaar must be 12 digits'); history.back();</script>"; exit;
}

// ---------------------- FILE UPLOADS ----------------------
$upload_fields = ['photo', 'signature', 'caste_certificate', 'marksheet'];
$paths = [];

foreach($upload_fields as $field){
    if(isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK){
        $file = $_FILES[$field];

        // Acceptable files
        if(in_array($field, ['photo','signature'])){
            list($ok,$msg) = accept_image($file);
        } else {
            list($ok,$msg) = accept_doc_or_image($file);
        }

        if(!$ok){
            echo "<script>alert('$field: $msg'); history.back();</script>"; exit;
        }

        list($saved, $path) = save_upload($file, $field);
        if(!$saved){
            echo "<script>alert('Failed to save $field'); history.back();</script>"; exit;
        }
        $paths[$field] = $path;
    }
}

// ---------------------- AGE CALCULATION ----------------------
$age = calc_age($_POST['dob'] ?? '');

// ---------------------- PREPARE SQL ----------------------
$fields = [
    'title','first_name','middle_name','last_name','full_name','mother_name','gender',
    'address','taluka','district','pin_code','state','mobile','email','aadhaar',
    'dob','age','religion','caste_category','caste','handicapped'
];

$params = [];
$types = '';

foreach($fields as $f){
    $params[] = $_POST[$f] ?? '';
    $types .= ($f === 'age') ? 'i' : 's';
}

// Add uploaded file fields dynamically
foreach($upload_fields as $f){
    if(isset($paths[$f])){
        $fields[] = $f;
        $params[] = $paths[$f];
        $types .= 's';
    }
}

// Build SQL dynamically
$sql = "UPDATE admissions SET ";
$sql .= implode("=?, ", $fields) . "=? WHERE admission_id=?";
$params[] = $aid;
$types .= 'i';

// ---------------------- EXECUTE ----------------------
$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);

if($stmt->execute()){
    echo "<script>alert('Admission updated successfully'); window.location='report.php';</script>";
} else {
    echo "<script>alert('Error updating admission'); history.back();</script>";
}

$stmt->close();
?>
