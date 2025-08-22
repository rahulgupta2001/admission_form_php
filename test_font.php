<?php
session_start();
header('Content-Type: image/png');

$image = imagecreatetruecolor(120, 40);
$bg = imagecolorallocate($image, 255, 255, 255);
$txt = imagecolorallocate($image, 0, 0, 0);
imagefilledrectangle($image, 0, 0, 120, 40, $bg);

$font = __DIR__ . '/assets/fonts/arial.ttf'; // Make sure font exists here
imagettftext($image, 20, 0, 10, 30, $txt, $font, 'TEST');

imagepng($image);
imagedestroy($image);
