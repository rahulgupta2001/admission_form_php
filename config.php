<?php
// -------------------- Start Session --------------------
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// -------------------- Enable MySQLi Exceptions --------------------
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// -------------------- Database Configuration --------------------
$servername = "localhost";
$username   = "root";        // Change if your DB user is different
$password   = "";            // Change if your DB has a password
$dbname     = "admission_db";

try {
    // Create a new MySQLi connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Set character set to avoid encoding issues
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    // Handle connection error
    die("Database connection failed: " . $e->getMessage());
}

// -------------------- Optional: Global Helper --------------------
// Example: Simple function to escape user input
function escape($str) {
    global $conn;
    return htmlspecialchars($conn->real_escape_string(trim($str)));
}
?>
