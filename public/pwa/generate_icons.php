<?php
/**
 * Generate PWA icons for Cabs24
 * Run this once: php generate_icons.php
 */

$sizes = [72, 96, 128, 144, 152, 192, 384, 512];
$dir = __DIR__;

foreach ($sizes as $size) {
    $img = imagecreatetruecolor($size, $size);
    imagesavealpha($img, true);
    
    // Background gradient (dark navy)
    $bg = imagecolorallocate($img, 26, 26, 46);
    imagefilledrectangle($img, 0, 0, $size, $size, $bg);
    
    // Rounded corners effect with circular mask
    $accent = imagecolorallocate($img, 15, 52, 96);
    imagefilledellipse($img, $size, $size, $size, $size, $accent);
    
    // Primary gold color
    $gold = imagecolorallocate($img, 245, 197, 24);
    $white = imagecolorallocate($img, 255, 255, 255);
    
    // Draw "C24" text
    $fontSize = $size * 0.32;
    $fontSizeSmall = $size * 0.18;
    
    // Use built-in font for simplicity
    $fontNum = min(5, max(1, intval($size / 40)));
    
    // Draw text centered
    $text = "C24";
    $charW = imagefontwidth($fontNum);
    $charH = imagefontheight($fontNum);
    $textW = strlen($text) * $charW;
    $x = ($size - $textW) / 2;
    $y = ($size - $charH) / 2;
    
    // Draw a gold circle border
    $borderW = max(2, intval($size * 0.04));
    for ($i = 0; $i < $borderW; $i++) {
        imageellipse($img, intval($size/2), intval($size/2), $size - $i*2 - 4, $size - $i*2 - 4, $gold);
    }
    
    // Draw inner circle
    imagefilledellipse($img, intval($size/2), intval($size/2), intval($size * 0.75), intval($size * 0.75), $accent);
    
    // For larger icons, use imagestring with scaling
    if ($size >= 128) {
        // Use GD's built-in font 5 (largest)
        $scale = $size / 128;
        $text1 = "CABS";
        $text2 = "24";
        
        $tw1 = strlen($text1) * imagefontwidth(5);
        $tw2 = strlen($text2) * imagefontwidth(5);
        
        imagestring($img, 5, intval(($size - $tw1) / 2), intval($size * 0.32), $text1, $gold);
        imagestring($img, 5, intval(($size - $tw2) / 2), intval($size * 0.52), $text2, $white);
    } else {
        $font = ($size >= 96) ? 4 : 3;
        $tw = strlen("C24") * imagefontwidth($font);
        imagestring($img, $font, intval(($size - $tw) / 2), intval(($size - imagefontheight($font)) / 2), "C24", $gold);
    }
    
    $filename = "{$dir}/icon-{$size}x{$size}.png";
    imagepng($img, $filename);
    imagedestroy($img);
    echo "Created: icon-{$size}x{$size}.png\n";
}

echo "\nAll icons generated successfully!\n";
