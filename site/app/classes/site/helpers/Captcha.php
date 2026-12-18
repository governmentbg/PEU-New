<?php

declare(strict_types=1);

namespace site\helpers;

use vakata\random\Generator;

class Captcha
{
    public static function generateCode(): string
    {
        return Generator::string(6);
    }
    public static function draw(string $code): string
    {
        $image = new \Imagick();
        $image->newImage(420, 70, new \ImagickPixel('#f2edeb'));
        // $image->borderImage('black', 1, 1);
        $draw = new \ImagickDraw();
        $draw->setFillColor('black');
        $draw->setFont('DejaVu-Serif');
        $draw->setFontSize(28);

        $start = (420 - (strlen($code) * 20)) / 2;
        for ($i = 0; $i < strlen($code); $i++) {
            $image->annotateImage($draw, $start + ($i * 28), 45, rand(-45, 45), $code[$i]);
        }
        for ($i = 0; $i < rand(1, 3); $i++) {
            $draw = new \ImagickDraw();
            $draw->setStrokeWidth(1);
            $draw->setStrokeColor('black');
            $draw->setFillColor('black');
            $startX = rand(0, (int)($start + 50));
            $endX = 420 - $startX;
            $draw->line($startX, rand(20, 50), $endX, rand(20, 50));
            $image->drawImage($draw);
        }
        $image->setImageFormat('png');

        return base64_encode($image->getImageBlob());
    }
}
