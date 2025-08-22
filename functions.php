<?php
function sanitize_filename($name) {
    // Replace invalid characters with underscores
    $name = preg_replace('/[^A-Za-z0-9._-]/', '_', $name);
    return substr($name, 0, 180);
}

function accept_image($file, $maxBytes = 1048576) { // 1MB
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return [false, "Upload error."];
    if ($file['size'] > $maxBytes) return [false, "File too large. Max 1MB"];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg', 'image/jpg', 'image/png'];
    if (!in_array($mime, $allowed)) return [false, "Only JPEG/JPG/PNG allowed"];
    
    return [true, $mime];
}

function accept_doc_or_image($file, $maxBytes = 3145728) { // 3MB
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return [true, null]; // optional file
    if ($file['size'] > $maxBytes) return [false, "Document too large (max 3MB)"];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'];
    if (!in_array($mime, $allowed)) return [false, "Only PDF/JPG/PNG allowed"];
    
    return [true, $mime];
}

function save_upload($file, $prefix = 'file') {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $safe = sanitize_filename($prefix . '_' . uniqid() . '.' . $ext);
    
    $uploadDir = __DIR__ . "/assets/uploads/";
    
    // Ensure the folder exists
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            return [false, "Failed to create upload folder. Check permissions."];
        }
    }

    $dest = $uploadDir . $safe;

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return [false, "Failed to save file. Check folder permissions."];
    }

    return [true, "assets/uploads/" . $safe];
}

function calc_age($dob) {
    $d = new DateTime($dob);
    $now = new DateTime();
    return $now->diff($d)->y;
}

function require_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: index.php");
        exit;
    }
}
