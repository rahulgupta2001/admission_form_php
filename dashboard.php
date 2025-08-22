<?php
session_start();
include "config.php"; 
include "functions.php"; 
require_login(); // ensure user is logged in

// ---------------- FETCH USER INFO ----------------
$stmt = $conn->prepare("SELECT first_name, middle_name, last_name, profile_photo, role FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $_SESSION['user']);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

// Combine first, middle, last name
$userName = trim($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']);
if(empty($userName)) $userName = "User";

// Default profile photo if missing
$profilePhoto = (!empty($user['profile_photo']) && file_exists("assets/images/users/".$user['profile_photo'])) 
    ? "assets/images/users/".$user['profile_photo'] 
    : "assets/images/users/default.png";

// Role
$role = strtolower(trim($user['role'] ?? 'user')); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Custom CSS -->
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    min-height: 100vh;
    margin: 0;
    padding: 0;
}
.dashboard-container {
    padding: 50px 20px;
    max-width: 1200px;
    margin: auto;
}
.welcome-card {
    background: #fff;
    border-radius: 20px;
    padding: 30px 40px;
    display: flex;
    align-items: center;
    gap: 25px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
    margin-bottom: 50px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.welcome-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.25);
}
.welcome-card img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #6a11cb;
}
.welcome-card h2 {
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
}
.welcome-card p {
    color: #555;
    font-size: 1rem;
    margin: 0;
}
.cards-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 25px;
}
.action-card {
    background: #fff;
    border-radius: 20px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    transition: transform 0.3s, box-shadow 0.3s;
}
.action-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
}
.action-card h3 {
    font-weight: 600;
    margin-bottom: 20px;
    color: #333;
}
.action-card a {
    display: inline-block;
    text-decoration: none;
    color: #fff;
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    padding: 12px 25px;
    border-radius: 12px;
    font-weight: 600;
    transition: background 0.3s, transform 0.2s;
}
.action-card a:hover {
    background: linear-gradient(135deg, #2575fc, #6a11cb);
    transform: scale(1.05);
}
.logout-btn {
    color: #6a11cb;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s;
}
.logout-btn:hover {
    color: #2575fc;
    text-decoration: underline;
}
@media(max-width: 576px) {
    .welcome-card {
        flex-direction: column;
        text-align: center;
        padding: 25px 20px;
        gap: 15px;
    }
    .welcome-card img {
        width: 90px;
        height: 90px;
    }
}
</style>
</head>
<body>

<div class="container dashboard-container">
    <!-- Welcome Card -->
    <div class="welcome-card">
        <img src="<?= htmlspecialchars($profilePhoto) ?>" alt="Profile Photo">
        <div>
            <h2>Hello, <?= htmlspecialchars($userName); ?>!</h2>
            <p>Welcome to your dashboard. Manage your data efficiently.</p>
            <p><strong>Role:</strong> <?= ucfirst($role); ?></p>
        </div>
    </div>

    <!-- Action Cards -->
    <div class="cards-container">
        <?php if($role === 'admin'): ?>
            <div class="action-card">
                <h3>Manage Users</h3>
                <a href="manage_users.php">Go</a>
            </div>
            <div class="action-card">
                <h3>All Reports</h3>
                <a href="admin_dashboard.php">View</a>
            </div>
        <?php else: ?>
            <div class="action-card">
                <h3>New Admission</h3>
                <a href="admission_form.php">Add</a>
            </div>
            <div class="action-card">
                <h3>My Report</h3>
                <a href="report.php">View</a>
            </div>
        <?php endif; ?>
        <div class="action-card">
            <h3>Logout</h3>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


<!-- done perfect -->