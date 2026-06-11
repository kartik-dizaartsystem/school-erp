<?php
// generate_certificate_images.php
// Run this once from command line: php generate_certificate_images.php

// Create directory if it doesn't exist
$certificateDir = __DIR__ . '/assets/img/certificate';
if (!file_exists($certificateDir)) {
    mkdir($certificateDir, 0755, true);
}

// Check if GD is available
if (!extension_loaded('gd')) {
    die("Error: GD library is not installed. Install with: sudo apt-get install php-gd");
}

function generateImage($width, $height, $bgColor, $text, $filePath) {
    $image = imagecreatetruecolor($width, $height);
    $bg = imagecolorallocate($image, $bgColor[0], $bgColor[1], $bgColor[2]);
    imagefill($image, 0, 0, $bg);
    
    $textColor = imagecolorallocate($image, 255, 255, 255);
    imagestring($image, 5, 10, 10, $text, $textColor);
    
    if (!imagepng($image, $filePath)) {
        echo "Failed to create: $filePath\n";
    }
    imagedestroy($image);
    echo "Created: $filePath\n";
}

// Generate images
generateImage(100, 100, [30, 144, 255], 'Blue', $certificateDir . '/bg_style1.png');
generateImage(100, 100, [255, 248, 220], 'Parchment', $certificateDir . '/bg_style2.png');
generateImage(100, 100, [211, 211, 211], 'Gray', $certificateDir . '/bg_style3.png');
generateImage(100, 100, [255, 240, 245], 'Floral', $certificateDir . '/bg_style4.png');

generateImage(100, 100, [255, 215, 0], 'Gold', $certificateDir . '/border_border1.png');
generateImage(100, 100, [0, 0, 0], 'Black', $certificateDir . '/border_border2.png');
generateImage(100, 100, [139, 69, 19], 'Ornate', $certificateDir . '/border_border3.png');
generateImage(100, 100, [192, 192, 192], 'Simple', $certificateDir . '/border_border4.png');

generateImage(200, 50, [255, 255, 255], 'Serif Font', $certificateDir . '/font_font1.png');
generateImage(200, 50, [255, 255, 255], 'Sans-Serif', $certificateDir . '/font_font2.png');
generateImage(200, 50, [255, 255, 255], 'Script', $certificateDir . '/font_font3.png');
generateImage(200, 50, [255, 255, 255], 'Calligraphy', $certificateDir . '/font_font4.png');

echo "All certificate images generated successfully!\n";