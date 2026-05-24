<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class CaptchaController extends Controller
{
    public function generate()
    {
        $num1 = rand(10, 50);
        $num2 = rand(1, 9);

        $answer = $num1 + $num2;
        Session::put('captcha', $answer);

        $image = imagecreatetruecolor(120, 40);

        $bg = imagecolorallocate($image, 255, 255, 255);
        $textColor = imagecolorallocate($image, 0, 0, 0);

        imagefilledrectangle($image, 0, 0, 120, 40, $bg);

        // teks soal
        $text = "$num1 + $num2 = ?";
        imagestring($image, 5, 10, 10, $text, $textColor);

        // garis coret random
        for ($i = 0; $i < 5; $i++) {
            $lineColor = imagecolorallocate($image, rand(100,200), rand(100,200), rand(100,200));
            imageline($image, rand(0,120), rand(0,40), rand(0,120), rand(0,40), $lineColor);
        }

        header('Content-Type: image/png');
        imagepng($image);
        imagedestroy($image);
    }
}
