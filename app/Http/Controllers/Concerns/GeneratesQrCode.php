<?php

namespace App\Http\Controllers\Concerns;

trait GeneratesQrCode
{
    /**
     * Build a data URL (or package-generated SVG/PNG string) for the given QR payload.
     */
    protected function qrImageDataUrl(string $payload, int $size = 200): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode($this->qrSvgMarkup($payload, $size));
    }

    /**
     * Raw SVG markup for embedding in PDF/HTML views.
     */
    protected function qrSvgMarkup(string $payload, int $size = 200): string
    {
        if (class_exists(\SimpleSoftwareIO\SimpleQrCode\Facades\QrCode::class)) {
            try {
                return (string) \SimpleSoftwareIO\SimpleQrCode\Facades\QrCode::format('svg')
                    ->size($size)
                    ->margin(1)
                    ->generate($payload);
            } catch (\Throwable) {
                // Fall through.
            }
        }

        if (class_exists(\BaconQrCode\Writer::class) && class_exists(\BaconQrCode\Renderer\ImageRenderer::class)) {
            try {
                $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                    new \BaconQrCode\Renderer\RendererStyle\RendererStyle($size),
                    new \BaconQrCode\Renderer\Image\SvgImageBackEnd
                );
                $writer = new \BaconQrCode\Writer($renderer);

                return $writer->writeString($payload);
            } catch (\Throwable) {
                // Fall through.
            }
        }

        $escaped = htmlspecialchars($payload, ENT_QUOTES | ENT_XML1, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="{$size}" height="{$size}" viewBox="0 0 {$size} {$size}">
  <rect width="100%" height="100%" fill="#f8fafc"/>
  <rect x="12" y="12" width="{$size}" height="{$size}" rx="8" fill="none" stroke="#0d6efd" stroke-width="2" transform="scale(0.88)"/>
  <text x="50%" y="48%" text-anchor="middle" font-family="Arial,sans-serif" font-size="12" fill="#0d6efd">QR CODE</text>
  <text x="50%" y="58%" text-anchor="middle" font-family="Arial,sans-serif" font-size="9" fill="#64748b">{$escaped}</text>
</svg>
SVG;
    }

    /**
     * PNG data URI for DomPDF (preferred). Falls back to SVG data URI.
     */
    protected function qrImageDataUriForPdf(string $payload, int $size = 220): string
    {
        $png = $this->qrPngBinary($payload, $size);
        if ($png !== null) {
            return 'data:image/png;base64,'.base64_encode($png);
        }

        return $this->qrImageDataUrl($payload, $size);
    }

    /**
     * Render QR as PNG. Uses Imagick via the package when available, otherwise GD + Bacon matrix.
     */
    protected function qrPngBinary(string $payload, int $size = 220): ?string
    {
        if (class_exists(\SimpleSoftwareIO\SimpleQrCode\Facades\QrCode::class) && extension_loaded('imagick')) {
            try {
                return (string) \SimpleSoftwareIO\SimpleQrCode\Facades\QrCode::format('png')
                    ->size($size)
                    ->margin(1)
                    ->generate($payload);
            } catch (\Throwable) {
                // Fall through to GD path.
            }
        }

        if (! extension_loaded('gd') || ! class_exists(\BaconQrCode\Encoder\Encoder::class)) {
            return null;
        }

        try {
            $qrCode = \BaconQrCode\Encoder\Encoder::encode(
                $payload,
                \BaconQrCode\Common\ErrorCorrectionLevel::M()
            );
            $matrix = $qrCode->getMatrix();
            $modules = $matrix->getWidth();
            $margin = 2;
            $total = $modules + ($margin * 2);
            $cell = max(1, (int) floor($size / $total));
            $pixel = $cell * $total;

            $img = imagecreatetruecolor($pixel, $pixel);
            if ($img === false) {
                return null;
            }

            $white = imagecolorallocate($img, 255, 255, 255);
            $black = imagecolorallocate($img, 0, 0, 0);
            imagefilledrectangle($img, 0, 0, $pixel, $pixel, $white);

            for ($y = 0; $y < $modules; $y++) {
                for ($x = 0; $x < $modules; $x++) {
                    if ($matrix->get($x, $y) === 1) {
                        $x1 = ($x + $margin) * $cell;
                        $y1 = ($y + $margin) * $cell;
                        imagefilledrectangle($img, $x1, $y1, $x1 + $cell - 1, $y1 + $cell - 1, $black);
                    }
                }
            }

            ob_start();
            imagepng($img);
            $png = ob_get_clean();
            imagedestroy($img);

            return $png === false ? null : $png;
        } catch (\Throwable) {
            return null;
        }
    }
}
