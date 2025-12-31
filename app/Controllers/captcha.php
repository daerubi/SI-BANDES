<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Simple Text Captcha Generation
header('Content-Type: image/png');

$text = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 6);
$_SESSION['captcha_text'] = $text;

$width = 150;
$height = 50;
$image = imagecreate($width, $height);

// Colors
$bg = imagecolorallocate($image, 240, 240, 240);
$fg = imagecolorallocate($image, 50, 50, 50);
$line = imagecolorallocate($image, 200, 200, 200);

// Noise
for ($i = 0; $i < 5; $i++) {
    imageline($image, 0, rand() % $height, $width, rand() % $height, $line);
}

// Text
$font = 5; // Built-in font
$x = 35;
$y = 15;
imagestring($image, $font, $x, $y, $text, $fg);

imagepng($image);
imagedestroy($image);
?>
