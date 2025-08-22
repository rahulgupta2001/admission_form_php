<?php
session_start();

// Image size
$width = 150;
$height = 50;

// Create image
$image = imagecreatetruecolor($width, $height);

// Colors
$bgColor = imagecolorallocate($image, 255, 255, 255); // white
$txtColor = imagecolorallocate($image, 0, 0, 0);      // black
$lineColor = imagecolorallocate($image, 100, 100, 100); // gray lines

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

// Draw some random lines for security
for ($i = 0; $i < 5; $i++) {
    imageline($image, rand(0, $width), rand(0, $height), rand(0, $width), rand(0, $height), $lineColor);
}

// Generate random CAPTCHA code
$chars = 'ABCDEFGHJKLMNPRSTUVWXYZ23456789';
$captcha = '';
for ($i = 0; $i < 6; $i++) {
    $captcha .= $chars[rand(0, strlen($chars) - 1)];
}

// Save captcha in session
$_SESSION['captcha'] = $captcha;

// Path to TTF font
$font = __DIR__ . '/assets/fonts/OpenSans-Regular.ttf';

// Add text to image
imagettftext($image, 20, rand(-10, 10), 20, 35, $txtColor, $font, $captcha);

// Output image
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>
