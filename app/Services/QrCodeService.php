<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Support\Facades\File;

class QrCodeService
{
    public static function generateForCertificate(string $certificateNumber): string
    {
        $url = route('verify.show', ['certificate_number' => $certificateNumber]);

        $options = new QROptions([
            'outputInterface' => \chillerlan\QRCode\Output\QRMarkupSVG::class,
            'eccLevel' => \chillerlan\QRCode\Common\EccLevel::M,
            'addQuietzone' => true,
            'svgUseFillAttributes' => true,
        ]);

        $svg = (new QRCode($options))->render($url);

        $dir = public_path('uploads/qrcodes');
        File::ensureDirectoryExists($dir);

        $path = 'uploads/qrcodes/' . $certificateNumber . '.svg';

        if (str_starts_with($svg, 'data:image/svg+xml;base64,')) {
            $svg = base64_decode(substr($svg, strlen('data:image/svg+xml;base64,')));
        }

        File::put(public_path($path), $svg);

        return $path;
    }
}
