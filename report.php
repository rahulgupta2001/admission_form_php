<?php
session_start();
include "config.php"; 
include "functions.php"; 

// ----------------- REQUIRE LOGIN -----------------
require_login();

$user_id = $_SESSION['user_id'];
$is_admin = $_SESSION['role'] === 'admin'; // make it consistent with your role logic

// ----------------- FETCH ALL USERS FOR ADMIN -----------------
$all_users = [];
if ($is_admin) {
    $res = $conn->query("SELECT id, first_name, middle_name, last_name FROM users ORDER BY first_name");
    if ($res) {
        $all_users = $res->fetch_all(MYSQLI_ASSOC);
    }
}

// ----------------- DETERMINE WHICH USER TO VIEW -----------------
$view_user_id = $user_id; // default: current user
if ($is_admin && isset($_GET['user_id']) && $_GET['user_id'] !== '') {
    $view_user_id = intval($_GET['user_id']);
}

// ----------------- FETCH ADMISSIONS -----------------
if ($view_user_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM admissions WHERE user_id=? ORDER BY admission_id DESC");
    $stmt->bind_param("i", $view_user_id);
} else {
    $stmt = $conn->prepare("SELECT * FROM admissions ORDER BY admission_id DESC");
}
$stmt->execute();
$rows = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admissions Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container mt-3">
  <div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>Admissions Report</h3>
      <div>
        <?php if ($is_admin || $rows->num_rows === 0): ?>
        <a class="btn btn-outline-primary" href="admission_form.php">New Admission</a>
        <?php endif; ?>
        <a class="btn btn-success" href="export_excel.php">Export Excel</a>
        <a class="btn btn-link" href="<?= $is_admin ? 'admin_dashboard.php' : 'dashboard.php' ?>">Dashboard</a>
      </div>
    </div>

    <?php if ($is_admin): ?>
    <!-- Admin: Select user -->
    <form method="GET" class="mb-3">
        <label for="user_id">Select User:</label>
        <select name="user_id" id="user_id" class="form-select w-auto d-inline-block">
            <option value="">--All Users--</option>
            <?php foreach($all_users as $u): ?>
                <option value="<?= $u['id'] ?>" <?= ($u['id']==$view_user_id)?'selected':'' ?>>
                    <?= htmlspecialchars($u['first_name'].' '.$u['middle_name'].' '.$u['last_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-primary">View</button>
    </form>
    <?php endif; ?>

    <div class="table-wrap">
      <table class="table table-striped table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Mother</th>
            <th>Gender</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>DOB</th>
            <th>Age</th>
            <th>Religion</th>
            <th>Caste Cat.</th>
            <th>Caste</th>
            <th>PH</th>
            <th>Files</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
        <?php if($rows->num_rows === 0): ?>
            <tr><td colspan="14" class="text-center">No admissions found.</td></tr>
        <?php else: ?>
            <?php while($r = $rows->fetch_assoc()): ?>
            <tr>
                <td><?= $r['admission_id'] ?></td>
                <td><?= htmlspecialchars($r['full_name']) ?></td>
                <td><?= htmlspecialchars($r['mother_name']) ?></td>
                <td><?= htmlspecialchars($r['gender']) ?></td>
                <td><?= htmlspecialchars($r['mobile']) ?></td>
                <td><?= htmlspecialchars($r['email']) ?></td>
                <td><?= htmlspecialchars($r['dob']) ?></td>
                <td><?= htmlspecialchars($r['age']) ?></td>
                <td><?= htmlspecialchars($r['religion']) ?></td>
                <td><?= htmlspecialchars($r['caste_category']) ?></td>
                <td><?= htmlspecialchars($r['caste']) ?></td>
                <td><?= htmlspecialchars($r['handicapped']) ?></td>
                <td class="d-flex flex-column gap-1">
                    <?php if(!empty($r['photo'])): ?><a href="<?= htmlspecialchars($r['photo']) ?>" target="_blank">Photo</a><?php endif; ?>
                    <?php if(!empty($r['marksheet'])): ?><a href="<?= htmlspecialchars($r['marksheet']) ?>" target="_blank">Marksheet</a><?php endif; ?>
                    <?php if(!empty($r['caste_cert'])): ?><a href="<?= htmlspecialchars($r['caste_cert']) ?>" target="_blank">Caste Cert.</a><?php endif; ?>
                </td>
                <td class="d-flex gap-2">
                    <a class="btn btn-sm btn-primary" href="edit_admission.php?id=<?= $r['admission_id'] ?>">Edit</a>
                    <!-- Delete button only for admins -->
                    <?php if($is_admin): ?>
                        <a class="btn btn-sm btn-danger" href="delete_admission.php?id=<?= $r['admission_id'] ?>" onclick="return confirm('Delete this entry?')">Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
