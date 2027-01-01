<?php

namespace App\Support;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRGdImagePNG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/** Kode QR dibuat di server ini; isinya tidak dikirim ke layanan luar. */
class Qr
{
    /** @return string data URI PNG */
    public static function png(string $isi, int $skala = 6): string
    {
        return (new QRCode(new QROptions(['outputInterface' => QRGdImagePNG::class, 'eccLevel' => EccLevel::M, 'scale' => $skala, 'outputBase64' => true])))->render($isi);
    }
}
