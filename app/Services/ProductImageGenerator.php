<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductImageGenerator
{
    public function generate(Product $product): bool
    {
        if (!extension_loaded('gd')) {
            return false;
        }

        $w = 800;
        $h = 600;
        $img = imagecreatetruecolor($w, $h);

        $palettes = [
            [[34, 139, 34], [255, 255, 255]],
            [[22, 101, 52], [240, 253, 244]],
            [[101, 163, 13], [255, 255, 255]],
            [[21, 128, 61], [255, 255, 255]],
        ];

        $palette = $palettes[crc32($product->slug) % count($palettes)];
        $bg = imagecolorallocate($img, $palette[0][0], $palette[0][1], $palette[0][2]);
        imagefilledrectangle($img, 0, 0, $w, $h, $bg);

        $fg = imagecolorallocate($img, $palette[1][0], $palette[1][1], $palette[1][2]);
        $font = 5;
        $name = mb_substr($product->name, 0, 32);
        $tw = imagefontwidth($font) * mb_strlen($name);
        $th = imagefontheight($font);
        imagestring($img, $font, (int) (($w - $tw) / 2), (int) (($h - $th) / 2), $name, $fg);

        ob_start();
        imagejpeg($img, null, 88);
        $data = ob_get_clean();
        imagedestroy($img);

        if (!$data || strlen($data) < 1000) {
            return false;
        }

        $path = "products/{$product->slug}.jpg";
        Storage::disk('public')->put($path, $data);
        $product->update(['image' => $path]);

        return true;
    }
}
