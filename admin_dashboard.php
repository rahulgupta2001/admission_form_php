<?php
session_start();
include "config.php";
include "functions.php";

// ----------------- REQUIRE LOGIN -----------------
require_login();

// ----------------- CHECK ADMIN ROLE -----------------
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// ----------------- FETCH ALL USERS -----------------
$stmt = $conn->prepare("SELECT id, first_name, middle_name, last_name, email, role, created_at FROM users ORDER BY created_at DESC");
$stmt->execute();
$res = $stmt->get_result();
$users = $res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - User Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f7fc;
}
.dashboard-header {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    color: #fff;
    padding: 20px 30px;
    border-radius: 0 0 20px 20px;
    text-align: center;
}
.table-container {
    max-width: 1200px;
    margin: 30px auto;
    background: #fff;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}
.logout-btn {
    float: right;
    margin-top: -50px;
    color: #fff;
    font-weight: 600;
    text-decoration: none;
}
.logout-btn:hover {
    text-decoration: underline;
    color: #f0f0f0;
}
</style>
</head>
<body>

<div class="dashboard-header">
    <h1>Admin Dashboard</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>

<div class="container table-container">
    <h3>All Users & Reports</h3>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Registered On</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($users)): ?>
            <?php foreach($users as $index => $user): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['middle_name'] . ' ' . $user['last_name']); ?></td>
                    <td><?= htmlspecialchars($user['email']); ?></td>
                    <td><?= ucfirst($user['role']); ?></td>
                    <td><?= $user['created_at']; ?></td>
                    <td>
                        <a href="report.php?user_id=<?= $user['id']; ?>" class="btn btn-sm btn-primary">View Report</a>
                        <!-- Updated Delete Button -->
                        <a href="delete_user.php?id=<?= $user['id']; ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure you want to delete this user and all their admissions?')">
                           Delete User
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="text-center">No users found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
