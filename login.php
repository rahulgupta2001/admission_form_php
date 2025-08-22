<?php
session_start();
include "config.php";

// ----------------- CAPTCHA FUNCTION -----------------
function generateCaptchaCode($length = 6) {
    $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    return substr(str_shuffle($chars), 0, $length);
}

// Generate captcha if not set or refresh requested
if (!isset($_SESSION['captcha']) || isset($_GET['refresh_captcha'])) {
    $_SESSION['captcha'] = generateCaptchaCode();
}

// ----------------- LOGIN MESSAGES -----------------
$error_msg = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

$success_msg = $_SESSION['login_success'] ?? '';
unset($_SESSION['login_success']);

// ----------------- CAPTCHA IMAGE -----------------
function outputCaptchaImage($text) {
    $width = 150;
    $height = 50;
    $image = imagecreatetruecolor($width, $height);

    $bgColor = imagecolorallocate($image, 255, 255, 255);
    $textColor = imagecolorallocate($image, 0, 0, 0);
    $lineColor = imagecolorallocate($image, 100, 100, 100);

    imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

    for ($i = 0; $i < 5; $i++) {
        imageline($image, rand(0, $width), rand(0, $height),
                  rand(0, $width), rand(0, $height), $lineColor);
    }

    $fontPath = __DIR__ . '/assets/fonts/OpenSans-Regular.ttf';
    if (file_exists($fontPath)) {
        imagettftext($image, 20, rand(-10,10), 20, 35, $textColor, $fontPath, $text);
    } else {
        imagestring($image, 5, 20, 15, $text, $textColor);
    }

    ob_start();
    imagepng($image);
    $data = ob_get_clean();
    imagedestroy($image);

    return 'data:image/png;base64,' . base64_encode($data);
}

$captchaImage = outputCaptchaImage($_SESSION['captcha']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
body {
    background: linear-gradient(135deg, #6a11cb, #2575fc);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Poppins', sans-serif;
    padding: 20px;
}

.login-card {
    max-width: 400px;
    width: 100%;
    padding: 35px 30px;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
    background: #ffffff;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.login-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.25);
}

.login-card h2 {
    font-weight: 600;
    color: #333;
    margin-bottom: 1.5rem;
    text-align: center;
}

.captcha-img {
    cursor: pointer;
    margin-top: 8px;
    border: 1px solid #ced4da;
    border-radius: 5px;
    display: block;
    transition: transform 0.2s ease;
}

.captcha-img:hover {
    transform: scale(1.05);
}

.small-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-top: 3px;
}

.btn-primary {
    background: #6a11cb;
    border: none;
    font-weight: 500;
    transition: background 0.3s ease;
}

.btn-primary:hover {
    background: #2575fc;
}

/* REGISTER BUTTON */
.btn-register {
    display: block;
    width: 100%;
    text-align: center;
    padding: 0.6rem 0;
    margin-top: 12px;
    border: 2px solid #6a11cb;
    border-radius: 8px;
    font-weight: 600;
    color: #6a11cb;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-register:hover {
    background: #6a11cb;
    color: #fff;
}

@media(max-width: 500px){
    .login-card {
        padding: 25px 20px;
    }
}
</style>
</head>
<body>

<div class="login-card">
    <h2>Login</h2>

    <?php if($error_msg): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($error_msg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <?php if($success_msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($success_msg); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <form action="login_process.php" method="POST">
        <div class="mb-3 text-start">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" required placeholder="Enter your email">
        </div>

        <div class="mb-3 text-start">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" required placeholder="Enter your password">
        </div>

        <div class="mb-3 text-start">
            <label for="captcha" class="form-label">Captcha</label>
            <input type="text" name="captcha" id="captcha" class="form-control" required placeholder="Enter captcha">
            <img src="<?= $captchaImage ?>" alt="captcha" class="captcha-img" id="captchaImage" title="Click to refresh">
            <div class="small-text">Click captcha to refresh</div>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>

        <!-- Register button -->
        <a href="register.php" class="btn-register">New user? Register here</a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Refresh captcha without reloading page
    const captchaImg = document.getElementById('captchaImage');
    captchaImg.addEventListener('click', () => {
        window.location.href = 'login.php?refresh_captcha=1';
    });
</script>

</body>
</html>
