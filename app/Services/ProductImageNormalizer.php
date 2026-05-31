<?php

namespace App\Services;

class ProductImageNormalizer
{
    private const WIDTH = 800;

    private const HEIGHT = 600;

    public function normalize(string $binary): ?string
    {
        if (!extension_loaded('gd')) {
            return $binary;
        }

        $source = @imagecreatefromstring($binary);
        if ($source === false) {
            return null;
        }

        $srcW = imagesx($source);
        $srcH = imagesy($source);

        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        $white = imagecolorallocate($canvas, 248, 250, 252);
        imagefilledrectangle($canvas, 0, 0, self::WIDTH, self::HEIGHT, $white);

        $scale = min(self::WIDTH / $srcW, self::HEIGHT / $srcH);
        $dstW = (int) round($srcW * $scale);
        $dstH = (int) round($srcH * $scale);
        $dstX = (int) ((self::WIDTH - $dstW) / 2);
        $dstY = (int) ((self::HEIGHT - $dstH) / 2);

        imagecopyresampled(
            $canvas,
            $source,
            $dstX,
            $dstY,
            0,
            0,
            $dstW,
            $dstH,
            $srcW,
            $srcH
        );

        imagedestroy($source);

        ob_start();
        imagejpeg($canvas, null, 90);
        $result = ob_get_clean();
        imagedestroy($canvas);

        return is_string($result) && strlen($result) > 3000 ? $result : null;
    }
}
