<?php 
include "config.php"; 
include "functions.php"; 
require_login(); 
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Admission Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container-narrow">
  <div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3 class="mb-0">Admission Form</h3>
      <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="dashboard.php">Dashboard</a>
        <a class="btn btn-link" href="report.php">Report</a>
      </div>
    </div>

    <form action="save_admission.php" method="POST" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="user_email" value="<?= htmlspecialchars($_SESSION['user']); ?>">

      <div class="col-md-2">
        <label class="form-label required">Title</label>
        <select name="title" class="form-select" required>
          <option value="">Select</option>
          <option>Mr.</option>
          <option>Mrs.</option>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label required">First Name</label>
        <input id="first_name" name="first_name" class="form-control" required>
      </div>

      <div class="col-md-3">
        <label class="form-label">Middle Name</label>
        <input id="middle_name" name="middle_name" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label required">Last Name</label>
        <input id="last_name" name="last_name" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label required">Full Name</label>
        <input id="full_name" name="full_name" class="form-control" required readonly>
      </div>

      <div class="col-md-6">
        <label class="form-label required">Mother Name</label>
        <input name="mother_name" class="form-control" required>
      </div>

      <div class="col-md-4">
        <label class="form-label required">Gender</label>
        <select name="gender" class="form-select" required>
          <option value="">Select</option>
          <option>Male</option>
          <option>Female</option>
          <option>Other</option>
        </select>
      </div>

      <div class="col-md-8">
        <label class="form-label required">Address</label>
        <input name="address" class="form-control" required>
      </div>

      <div class="col-md-3">
        <label class="form-label required">Taluka</label>
        <input name="taluka" class="form-control" required>
      </div>

      <div class="col-md-3">
        <label class="form-label required">District</label>
        <input name="district" class="form-control" required>
      </div>

      <div class="col-md-2">
        <label class="form-label required">Pin Code</label>
        <input name="pin_code" class="form-control" pattern="\d{6}" maxlength="6" required>
      </div>

      <div class="col-md-4">
        <label class="form-label required">State</label>
        <input name="state" class="form-control" required>
      </div>

      <div class="col-md-3">
        <label class="form-label required">Mobile</label>
        <input name="mobile" class="form-control" pattern="\d{10}" maxlength="10" required>
      </div>

      <div class="col-md-3">
        <label class="form-label required">Email Id</label>
        <input name="email" type="email" class="form-control" required>
      </div>

      <div class="col-md-3">
        <label class="form-label required">Aadhaar Number</label>
        <input name="aadhaar" class="form-control" pattern="\d{12}" maxlength="12" required>
      </div>

      <div class="col-md-3">
        <label class="form-label required">Date of Birth</label>
        <input id="dob" name="dob" type="date" class="form-control" required>
      </div>

      <div class="col-md-2">
        <label class="form-label required">Age</label>
        <input id="age" name="age" type="number" class="form-control" readonly required>
      </div>

      <div class="col-md-5">
        <label class="form-label required">Religion</label>
        <select name="religion" class="form-select" required>
          <option value="">Select</option>
          <option>Hindu</option><option>Muslim</option><option>Christian</option>
          <option>Sikh</option><option>Buddhist</option><option>Jain</option>
          <option>Parsi</option><option>Other</option>
        </select>
      </div>

      <div class="col-md-5">
        <label class="form-label required">Caste Category</label>
        <select name="caste_category" class="form-select" required>
          <option value="">Select</option>
          <option>General</option><option>OBC</option><option>SC</option><option>ST</option>
          <option>VJNT</option><option>SBC</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label required">Caste</label>
        <input name="caste" class="form-control" required>
      </div>

      <div class="col-md-4">
        <label class="form-label">Caste Certificate (PDF/JPG/PNG)</label>
        <input name="caste_certificate" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
      </div>

      <div class="col-md-4">
        <label class="form-label required">Marksheet (PDF/JPG/PNG)</label>
        <input name="marksheet" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label required">Photo (JPG/PNG ≤ 1MB)</label>
        <input name="photo" type="file" accept=".jpg,.jpeg,.png" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label required">Signature (JPG/PNG ≤ 1MB)</label>
        <input name="signature" type="file" accept=".jpg,.jpeg,.png" class="form-control" required>
      </div>

      <div class="col-md-6">
        <label class="form-label required d-block">Physically Handicapped</label>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="handicapped" value="Yes" required>
          <label class="form-check-label">Yes</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="handicapped" value="No" required>
          <label class="form-check-label">No</label>
        </div>
      </div>

      <div class="col-12">
        <button class="btn btn-success" type="submit">Submit</button>
        <a class="btn btn-outline-secondary" href="report.php">Go to Report</a>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/validation.js"></script>
<script>
// Auto Full Name
function autoFullName(f="#first_name", m="#middle_name", l="#last_name", full="#full_name") {
    const fInput = document.querySelector(f);
    const mInput = document.querySelector(m);
    const lInput = document.querySelector(l);
    const fullInput = document.querySelector(full);

    function update() {
        const parts = [fInput.value, mInput.value, lInput.value].filter(Boolean);
        fullInput.value = parts.join(' ').trim();
    }

    [fInput, mInput, lInput].forEach(el => el.addEventListener('input', update));
}

// Auto Age
function autoAge(dobSelector="#dob", ageSelector="#age") {
    const dobInput = document.querySelector(dobSelector);
    const ageInput = document.querySelector(ageSelector);

    dobInput.addEventListener('change', () => {
        const dob = new Date(dobInput.value);
        if (!isNaN(dob.getTime())) {
            const today = new Date();
            let age = today.getFullYear() - dob.getFullYear();
            const m = today.getMonth() - dob.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;
            ageInput.value = age;
        } else {
            ageInput.value = '';
        }
    });
}

// Initialize
autoFullName();
autoAge('#dob','#age');
</script>
</body>
</html>
