<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Pengolah gambar umum (GD): konversi ke JPG terstandar (cover crop atau fit rasio asli).
 */
class ImageProcessor
{
    /**
     * Potong tengah (cover) ke ukuran tetap lalu simpan sebagai JPG.
     *
     * @return string nama file yang tersimpan di $directory (path absolut)
     */
    public static function coverJpeg(UploadedFile $file, int $width, int $height, string $directory, string $prefix = 'img', int $quality = 85): string
    {
        $source = self::loadNormalizedSource($file);
        $srcW = imagesx($source);
        $srcH = imagesy($source);
        $ratio = $width / $height;

        if ($srcW / $srcH > $ratio) {
            $cropH = $srcH;
            $cropW = (int) round($srcH * $ratio);
        } else {
            $cropW = $srcW;
            $cropH = (int) round($srcW / $ratio);
        }
        $cropX = (int) floor(($srcW - $cropW) / 2);
        $cropY = (int) floor(($srcH - $cropH) / 2);

        $canvas = self::createWhiteCanvas($width, $height);
        imagecopyresampled($canvas, $source, 0, 0, $cropX, $cropY, $width, $height, $cropW, $cropH);

        return self::saveAndDestroy($canvas, $source, $directory, $prefix, $quality);
    }

    /**
     * Ubah ukuran proporsional agar muat dalam batas maksimal tanpa memotong isi gambar (cocok untuk sertifikat/piagam).
     *
     * @return string nama file yang tersimpan di $directory (path absolut)
     */
    public static function fitJpeg(UploadedFile $file, int $maxWidth, int $maxHeight, string $directory, string $prefix = 'img', int $quality = 88): string
    {
        $source = self::loadNormalizedSource($file);
        $srcW = imagesx($source);
        $srcH = imagesy($source);

        $scale = min($maxWidth / max(1, $srcW), $maxHeight / max(1, $srcH), 1);
        $dstW = max(1, (int) round($srcW * $scale));
        $dstH = max(1, (int) round($srcH * $scale));

        $canvas = self::createWhiteCanvas($dstW, $dstH);
        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $dstW, $dstH, $srcW, $srcH);

        return self::saveAndDestroy($canvas, $source, $directory, $prefix, $quality);
    }

    private static function loadNormalizedSource(UploadedFile $file)
    {
        @ini_set('memory_limit', '512M');

        $path = $file->getRealPath();
        $info = @getimagesize($path);
        if (!$info) {
            throw new \RuntimeException('File gambar tidak dapat dibaca.');
        }

        $source = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => imagecreatefrompng($path),
            IMAGETYPE_WEBP => imagecreatefromwebp($path),
            default => throw new \RuntimeException('Format gambar tidak didukung.'),
        };

        // Perbaiki orientasi foto dari kamera/HP.
        if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($path);
            $rotate = match ($exif['Orientation'] ?? 1) {
                3 => 180,
                6 => -90,
                8 => 90,
                default => 0,
            };
            if ($rotate) {
                $source = imagerotate($source, $rotate, 0);
            }
        }

        return $source;
    }

    private static function createWhiteCanvas(int $width, int $height)
    {
        $canvas = imagecreatetruecolor($width, $height);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255)); // latar putih untuk PNG transparan

        return $canvas;
    }

    private static function saveAndDestroy($canvas, $source, string $directory, string $prefix, int $quality): string
    {
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = $prefix . '-' . date('Ymd-His') . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.jpg';
        imagejpeg($canvas, rtrim($directory, '/\\') . DIRECTORY_SEPARATOR . $filename, $quality);

        imagedestroy($source);
        imagedestroy($canvas);

        return $filename;
    }
}
