<?php
include "config.php"; include "functions.php"; require_login();
$aid = intval($_GET['id'] ?? 0);
$res = $conn->prepare("SELECT * FROM admissions WHERE admission_id=?");
$res->bind_param("i",$aid);
$res->execute();
$adm = $res->get_result()->fetch_assoc();
if(!$adm){ echo "<script>alert('Record not found'); window.location='report.php';</script>"; exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"/>
  <title>Edit Admission #<?php echo $aid; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container-narrow">
  <div class="card">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h3 class="mb-0">Edit Admission #<?php echo $aid; ?></h3>
      <a class="btn btn-link" href="report.php">Back</a>
    </div>

    <form action="update_admission.php" method="POST" enctype="multipart/form-data" class="row g-3">
      <input type="hidden" name="admission_id" value="<?php echo $aid; ?>">
      <!-- Reuse same fields; prefill values -->
      <div class="col-md-2">
        <label class="form-label required">Title</label>
        <select name="title" class="form-select" required>
          <?php foreach(['Mr.','Mrs.'] as $t){ $sel = $adm['title']===$t?'selected':''; echo "<option $sel>$t</option>"; } ?>
        </select>
      </div>
      <div class="col-md-3"><label class="form-label required">First Name</label>
        <input id="first_name" name="first_name" class="form-control" required value="<?php echo htmlspecialchars($adm['first_name']); ?>">
      </div>
      <div class="col-md-3"><label class="form-label">Middle Name</label>
        <input id="middle_name" name="middle_name" class="form-control" value="<?php echo htmlspecialchars($adm['middle_name']); ?>">
      </div>
      <div class="col-md-4"><label class="form-label required">Last Name</label>
        <input id="last_name" name="last_name" class="form-control" required value="<?php echo htmlspecialchars($adm['last_name']); ?>">
      </div>
      <div class="col-md-6"><label class="form-label required">Full Name</label>
        <input id="full_name" name="full_name" class="form-control" required readonly value="<?php echo htmlspecialchars($adm['full_name']); ?>">
      </div>
      <div class="col-md-6"><label class="form-label required">Mother Name</label>
        <input name="mother_name" class="form-control" required value="<?php echo htmlspecialchars($adm['mother_name']); ?>">
      </div>
      <div class="col-md-4"><label class="form-label required">Gender</label>
        <select name="gender" class="form-select" required>
          <?php foreach(['Male','Female','Other'] as $g){ $sel = $adm['gender']===$g?'selected':''; echo "<option $sel>$g</option>"; } ?>
        </select>
      </div>
      <div class="col-md-8"><label class="form-label required">Address</label>
        <input name="address" class="form-control" required value="<?php echo htmlspecialchars($adm['address']); ?>">
      </div>
      <div class="col-md-3"><label class="form-label required">Taluka</label>
        <input name="taluka" class="form-control" required value="<?php echo htmlspecialchars($adm['taluka']); ?>">
      </div>
      <div class="col-md-3"><label class="form-label required">District</label>
        <input name="district" class="form-control" required value="<?php echo htmlspecialchars($adm['district']); ?>">
      </div>
      <div class="col-md-2"><label class="form-label required">Pin Code</label>
        <input name="pin_code" class="form-control" pattern="\d{6}" maxlength="6" required value="<?php echo htmlspecialchars($adm['pin_code']); ?>">
      </div>
      <div class="col-md-4"><label class="form-label required">State</label>
        <input name="state" class="form-control" required value="<?php echo htmlspecialchars($adm['state']); ?>">
      </div>
      <div class="col-md-3"><label class="form-label required">Mobile</label>
        <input name="mobile" class="form-control" pattern="\d{10}" maxlength="10" required value="<?php echo htmlspecialchars($adm['mobile']); ?>">
      </div>
      <div class="col-md-3"><label class="form-label required">Email Id</label>
        <input name="email" type="email" class="form-control" required value="<?php echo htmlspecialchars($adm['email']); ?>">
      </div>
      <div class="col-md-3"><label class="form-label required">Aadhaar Number</label>
        <input name="aadhaar" class="form-control" pattern="\d{12}" maxlength="12" required value="<?php echo htmlspecialchars($adm['aadhaar']); ?>">
      </div>
      <div class="col-md-3"><label class="form-label required">Date of Birth</label>
        <input id="dob" name="dob" type="date" class="form-control" required value="<?php echo htmlspecialchars($adm['dob']); ?>">
      </div>
      <div class="col-md-2"><label class="form-label required">Age</label>
        <input id="age" name="age" class="form-control" readonly required value="<?php echo htmlspecialchars($adm['age']); ?>">
      </div>
      <div class="col-md-5">
        <label class="form-label required">Religion (searchable)</label>
        <input id="religionSearch" class="form-control mb-1" placeholder="Type to filter...">
        <select id="religion" name="religion" class="form-select" required>
          <?php foreach(['Hindu','Muslim','Christian','Sikh','Buddhist','Jain','Parsi','Other'] as $r){
            $sel = $adm['religion']===$r?'selected':''; echo "<option $sel>$r</option>"; } ?>
        </select>
      </div>
      <div class="col-md-5"><label class="form-label required">Caste Category</label>
        <select name="caste_category" class="form-select" required>
          <?php foreach(['General','OBC','SC','ST','VJNT','SBC'] as $cc){ $sel=$adm['caste_category']===$cc?'selected':''; echo "<option $sel>$cc</option>"; } ?>
        </select>
      </div>
      <div class="col-md-4"><label class="form-label required">Caste</label>
        <input name="caste" class="form-control" required value="<?php echo htmlspecialchars($adm['caste']); ?>">
      </div>
      <div class="col-md-4"><label class="form-label">Caste Certificate (PDF/JPG/PNG)</label>
        <input name="caste_certificate" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
        <?php if($adm['caste_certificate']) echo "<small>Current: ".htmlspecialchars($adm['caste_certificate'])."</small>"; ?>
      </div>
      <div class="col-md-4"><label class="form-label required">Marksheet (PDF/JPG/PNG)</label>
        <input name="marksheet" type="file" accept=".pdf,.jpg,.jpeg,.png" class="form-control">
        <?php if($adm['marksheet']) echo "<small>Current: ".htmlspecialchars($adm['marksheet'])."</small>"; ?>
      </div>
      <div class="col-md-6"><label class="form-label required">Photo (JPG/PNG ≤ 1MB)</label>
        <input name="photo" type="file" accept=".jpg,.jpeg,.png" class="form-control">
        <small>Current: <?php echo htmlspecialchars($adm['photo']); ?></small>
      </div>
      <div class="col-md-6"><label class="form-label required">Signature (JPG/PNG ≤ 1MB)</label>
        <input name="signature" type="file" accept=".jpg,.jpeg,.png" class="form-control">
        <small>Current: <?php echo htmlspecialchars($adm['signature']); ?></small>
      </div>
      <div class="col-md-6">
        <label class="form-label required d-block">Physically Handicapped</label>
        <?php foreach(['Yes','No'] as $v){
          $chk = $adm['handicapped']===$v?'checked':''; echo "<div class='form-check form-check-inline'>
          <input class='form-check-input' type='radio' name='handicapped' value='$v' $chk required>
          <label class='form-check-label'>$v</label></div>";
        } ?>
      </div>

      <div class="col-12">
        <button class="btn btn-primary" type="submit">Update</button>
        <a class="btn btn-outline-secondary" href="report.php">Cancel</a>
      </div>
    </form>
  </div>
</div>
<script src="assets/js/validation.js"></script>
<script>
autoFullName();
autoAge('#dob','#age');
makeSearchable('religion','religionSearch');
</script>
</body>
</html>
