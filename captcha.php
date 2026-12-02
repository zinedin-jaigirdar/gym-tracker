<?php
/* ============================================================
   File: captcha.php
   Project: Gym Tracker
   Author: Zidane
   What it does: draws a captcha IMAGE with a random 5-letter code.
   The code is saved in the session. The login and register pages
   show this image, and functions.php check_captcha() checks the answer.
   Robots cannot easily read text from an image, so this stops
   automatic sign-ups and password guessing.
   Needs the PHP "gd" extension (on in XAMPP by default).
   ============================================================ */

session_start();

// ---------- Make a random code ----------
// Letters that are easy to confuse (O/0, I/1) are left out
$letters = "ABCDEFGHJKLMNPQRSTUVWXYZ23456789";
$code = "";
for ($i = 0; $i < 5; $i++) {
    $code .= $letters[random_int(0, strlen($letters) - 1)];
}
$_SESSION["captcha"] = $code;

// ---------- Draw the image ----------
// Step 1: write the letters on a SMALL image (80 x 25)
$small = imagecreatetruecolor(80, 25);
$background = imagecolorallocate($small, 240, 244, 248);
$text_colour = imagecolorallocate($small, 30, 40, 60);
imagefill($small, 0, 0, $background);

// Each letter at a slightly random height
for ($i = 0; $i < strlen($code); $i++) {
    imagestring($small, 5, 6 + $i * 14, random_int(2, 9), $code[$i], $text_colour);
}

// Step 2: stretch it to double size (160 x 50) so the letters are big
$width = 160;
$height = 50;
$image = imagecreatetruecolor($width, $height);
imagecopyresized($image, $small, 0, 0, 0, 0, $width, $height, 80, 25);
imagedestroy($small);

// Step 3: random lines and dots ("noise") make it harder for robots
$noise_colour = imagecolorallocate($image, 140, 150, 170);
for ($i = 0; $i < 6; $i++) {
    imageline($image, random_int(0, $width), random_int(0, $height),
              random_int(0, $width), random_int(0, $height), $noise_colour);
}
for ($i = 0; $i < 200; $i++) {
    imagesetpixel($image, random_int(0, $width), random_int(0, $height), $noise_colour);
}

// ---------- Send it to the browser ----------
// no-store = never cache, so every refresh shows a new code
header("Content-Type: image/png");
header("Cache-Control: no-store");
imagepng($image);
imagedestroy($image);
