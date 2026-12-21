<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

/**
 * Menyeragamkan gambar slider ke ukuran tetap (crop tengah + resize) memakai GD,
 * supaya tampil rapi di hero slider tanpa terpotong/peyang.
 */
class SliderImage
{
    public const WIDTH = 1920;
    public const HEIGHT = 800;
    public const MIN_WIDTH = 1280;
    public const MIN_HEIGHT = 533;
    public const MAX_KB = 5120;
    public const QUALITY = 85;
    public const DIRECTORY = 'images/slider';

    /**
     * Simpan gambar hasil resize ke public/images/slider, kembalikan nama file.
     */
    public static function store(UploadedFile $file): string
    {
        @ini_set('memory_limit', '512M');

        $path = $file->getRealPath();
        $info = @getimagesize($path);
        if (!$info) {
            throw new \RuntimeException('File gambar tidak dapat dibaca.');
        }

        $source = match ($info[2]) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG => imagecreatefrompng($path),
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

        $srcW = imagesx($source);
        $srcH = imagesy($source);

        // Crop tengah dengan rasio target (cover), lalu resize ke ukuran standar.
        $targetRatio = self::WIDTH / self::HEIGHT;
        if ($srcW / $srcH > $targetRatio) {
            $cropH = $srcH;
            $cropW = (int) round($srcH * $targetRatio);
        } else {
            $cropW = $srcW;
            $cropH = (int) round($srcW / $targetRatio);
        }
        $cropX = (int) floor(($srcW - $cropW) / 2);
        $cropY = (int) floor(($srcH - $cropH) / 2);

        $canvas = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255)); // latar putih untuk PNG transparan
        imagecopyresampled($canvas, $source, 0, 0, $cropX, $cropY, self::WIDTH, self::HEIGHT, $cropW, $cropH);

        $dir = public_path(self::DIRECTORY);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'slider-' . date('Ymd-His') . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.jpg';
        imagejpeg($canvas, $dir . DIRECTORY_SEPARATOR . $filename, self::QUALITY);

        imagedestroy($source);
        imagedestroy($canvas);

        return $filename;
    }

    public static function delete(?string $filename): void
    {
        if (!$filename || $filename === '-') {
            return;
        }

        $path = public_path(self::DIRECTORY . '/' . basename($filename));
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
