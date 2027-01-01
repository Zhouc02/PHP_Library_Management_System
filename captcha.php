<?php
require __DIR__ . '/mysqli_connect.php';
$image = imagecreatetruecolor(100, 30);
$bgcolor = imagecolorallocate($image, 255, 255, 255);
imagefill($image, 0, 0, $bgcolor);
$captch_code='';
for ($i=0; $i < 4; $i++) {
    $fontsize=5;
    $fontcolor=imagecolorallocate($image,random_int(0,120),random_int(0,120),random_int(0,120));
    $fontcontent = random_int(0,9);
    $captch_code.= $fontcontent;
    $x=($i*100/4)+random_int(5,10);
    $y=random_int(5,10);
     imagestring($image,$fontsize,$x,$y,$fontcontent,$fontcolor);
}
$_SESSION['cap'] = $captch_code;
for ($i=0; $i < 200; $i++) {
    $pointcolor = imagecolorallocate($image,random_int(50,200),random_int(50,200),random_int(50,200));
    imagesetpixel($image, random_int(1,99), random_int(1,29), $pointcolor);
}
for ($i=0; $i < 3; $i++) {
    $linecolor = imagecolorallocate($image,random_int(80,220),random_int(80,220),random_int(80,220));
    imageline($image, random_int(1,99), random_int(1,29),random_int(1,99), random_int(1,29) ,$linecolor);
}
header('content-type:image/png');
imagepng($image);
imagedestroy($image);
