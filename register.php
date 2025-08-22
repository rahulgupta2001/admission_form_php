<?php 
session_start();
include "config.php"; 

// Redirect if already logged in
if(isset($_SESSION['user'])) { 
    header("Location: dashboard.php"); 
    exit; 
}

// Capture registration error/success messages
$error_msg = $_SESSION['register_error'] ?? '';
unset($_SESSION['register_error']);

$success_msg = $_SESSION['register_success'] ?? '';
unset($_SESSION['register_success']);

// Preserve user input after error
$old = $_SESSION['old_input'] ?? [];
unset($_SESSION['old_input']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .container-narrow { max-width: 900px; margin-top: 50px; }
    .required::after { content:" *"; color:red; }
    .form-control:invalid { border-color: #dc3545; }
    .form-control:valid { border-color: #198754; }
  </style>
</head>
<body>
<div class="container-narrow">
  <div class="card p-4 shadow">
    <h3 class="mb-3 text-center">User Registration</h3>

    <!-- Display error message -->
    <?php if($error_msg): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($error_msg); ?></div>
    <?php endif; ?>

    <!-- Display success message -->
    <?php if($success_msg): ?>
    <div class="alert alert-success"><?php echo htmlspecialchars($success_msg); ?></div>
    <?php endif; ?>

    <form action="save_register.php" method="POST" enctype="multipart/form-data" class="row g-3" id="registerForm" novalidate>
      
      <!-- Names -->
      <div class="col-md-4">
        <label class="form-label required">First Name</label>
        <input id="first_name" name="first_name" type="text" class="form-control" required value="<?php echo htmlspecialchars($old['first_name'] ?? ''); ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label">Middle Name</label>
        <input id="middle_name" name="middle_name" type="text" class="form-control" value="<?php echo htmlspecialchars($old['middle_name'] ?? ''); ?>">
      </div>
      <div class="col-md-4">
        <label class="form-label required">Last Name</label>
        <input id="last_name" name="last_name" type="text" class="form-control" required value="<?php echo htmlspecialchars($old['last_name'] ?? ''); ?>">
      </div>
      <div class="col-md-12">
        <label class="form-label required">Full Name</label>
        <input id="full_name" name="full_name" type="text" class="form-control" readonly placeholder="Auto-generated" value="<?php echo htmlspecialchars($old['full_name'] ?? ''); ?>">
      </div>

      <!-- Contact & Photo -->
      <div class="col-md-6">
        <label class="form-label required">Mobile (10 digits)</label>
        <input name="mobile" type="text" pattern="\d{10}" maxlength="10" class="form-control" required value="<?php echo htmlspecialchars($old['mobile'] ?? ''); ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label required">Photo (JPG/PNG ≤ 1MB)</label>
        <input name="photo" type="file" accept=".jpg,.jpeg,.png" class="form-control" required>
      </div>

      <!-- Credentials -->
      <div class="col-md-6">
        <label class="form-label required">Email (Username)</label>
        <input name="email" type="email" class="form-control" required value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>">
      </div>
      <div class="col-md-3">
        <label class="form-label required">Password</label>
        <input id="password" name="password" type="password" minlength="6" class="form-control" required>
      </div>
      <div class="col-md-3">
        <label class="form-label required">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" minlength="6" class="form-control" required>
      </div>

      <!-- Actions -->
      <div class="col-12 d-flex justify-content-between align-items-center mt-3">
        <button class="btn btn-success" type="submit">Register</button>
        <a class="btn btn-link" href="login.php">Back to Login</a>
      </div>
    </form>
  </div>
</div>

<script>
// Auto-generate Full Name
function autoFullName() {
    const fname = document.getElementById('first_name');
    const mname = document.getElementById('middle_name');
    const lname = document.getElementById('last_name');
    const fullName = document.getElementById('full_name');

    [fname, mname, lname].forEach(input => {
        input.addEventListener('input', () => {
            fullName.value = `${fname.value} ${mname.value} ${lname.value}`.replace(/\s+/g,' ').trim();
        });
    });
}
autoFullName();

// Password confirmation validation
const password = document.getElementById('password');
const confirmPassword = document.getElementById('confirm_password');

confirmPassword.addEventListener('input', function() {
    if(this.value !== password.value){
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});

// Validate file size (<1MB)
const photoInput = document.querySelector('input[name="photo"]');
photoInput.addEventListener('change', function(){
    if(this.files[0] && this.files[0].size > 1048576){
        alert('Photo must be less than 1MB.');
        this.value = '';
    }
});

// HTML5 form validation before submit
document.getElementById('registerForm').addEventListener('submit', function(e){
    if(!this.checkValidity()){
        e.preventDefault();
        e.stopPropagation();
        this.classList.add('was-validated');
    }
});
</script>
</body>
</html>
