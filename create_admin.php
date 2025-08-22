<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "admission_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Admin credentials
$admin_email = "admin@example.com";
$admin_password = "admin123"; // <-- this will be the login password
$first_name = "Admin";
$last_name = "User";
$role = "admin";

// Hash the password
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// Check if admin already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $admin_email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Admin exists -> update password
    $update = $conn->prepare("UPDATE users SET password=? WHERE email=?");
    $update->bind_param("ss", $hashed_password, $admin_email);
    $update->execute();
    echo "Admin password updated successfully!";
} else {
    // Admin does not exist -> insert new admin
    $insert = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $insert->bind_param("sssss", $first_name, $last_name, $admin_email, $hashed_password, $role);
    $insert->execute();
    echo "Admin user created successfully!";
}

$stmt->close();
$conn->close();
?>
