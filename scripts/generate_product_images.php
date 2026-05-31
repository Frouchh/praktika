<?php

/**
 * Генерация локальных JPG для товаров (без интернета).
 * Запуск: C:\xampp\php\php.exe scripts/generate_product_images.php
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Product;
use App\Support\ProductEmoji;
use Illuminate\Support\Facades\Storage;

if (!extension_loaded('gd')) {
    fwrite(STDERR, "Нужно расширение GD в php.ini\n");
    exit(1);
}

Storage::disk('public')->makeDirectory('products');

$colors = [
    ['bg' => [34, 139, 34], 'fg' => [255, 255, 255]],
    ['bg' => [22, 101, 52], 'fg' => [240, 253, 244]],
    ['bg' => [101, 163, 13], 'fg' => [255, 255, 255]],
    ['bg' => [234, 179, 8], 'fg' => [31, 41, 55]],
];

foreach (Product::all() as $i => $product) {
    $w = 800;
    $h = 600;
    $img = imagecreatetruecolor($w, $h);
    $c = $colors[$i % count($colors)];
    $bg = imagecolorallocate($img, $c['bg'][0], $c['bg'][1], $c['bg'][2]);
    imagefilledrectangle($img, 0, 0, $w, $h, $bg);

    // лёгкий градиент
    for ($y = 0; $y < $h; $y++) {
        $alpha = (int) (30 * ($y / $h));
        $shade = imagecolorallocatealpha($img, 0, 0, 0, 127 - min(127, $alpha));
        imageline($img, 0, $y, $w, $y, $shade);
    }

    $fg = imagecolorallocate($img, $c['fg'][0], $c['fg'][1], $c['fg'][2]);
    $name = mb_substr($product->name, 0, 28);
    $font = 5;
    $tw = imagefontwidth($font) * strlen($name);
    $th = imagefontheight($font);
    imagestring($img, $font, (int)(($w - $tw) / 2), (int)(($h - $th) / 2) + 40, $name, $fg);

    $emoji = ProductEmoji::forName($product->name);
    $ew = imagefontwidth($font) * strlen($emoji);
    imagestring($img, $font, (int)(($w - $ew) / 2), (int)(($h - $th) / 2) - 30, $emoji, $fg);

    ob_start();
    imagejpeg($img, null, 88);
    $data = ob_get_clean();
    imagedestroy($img);

    $path = "products/{$product->slug}.jpg";
    Storage::disk('public')->put($path, $data);
    $product->update(['image' => $path]);
    echo "OK: {$product->name}\n";
}

echo "Done. Run: php artisan storage:link\n";
