<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrCodeService
{
    /** Mengubah teks/URL menjadi gambar QR (data URI SVG) yang siap dipasang di <img> */
    public function dataUri(string $text, int $size = 200): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 0), // ukuran, margin (kita atur margin lewat CSS)
            new SvgImageBackEnd()
        );

        $svg = (new Writer($renderer))->writeString($text);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}