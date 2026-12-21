<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriFoto extends Model
{
    public const DIR = 'images/galeri';

    public const CATEGORIES = [
        'Kegiatan Sekolah',
        'Pembelajaran',
        'Kesiswaan',
        'Prestasi',
        'Fasilitas',
        'Umum',
    ];

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function getImagesAttribute(): array
    {
        $raw = trim((string) $this->gambar);
        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($f) => is_string($f) && $f !== ''));
        }

        return [$raw];
    }

    public function getCoverUrlAttribute(): string
    {
        $first = $this->images[0] ?? null;
        if ($first && is_file(public_path(self::DIR . '/' . basename($first)))) {
            return asset(self::DIR . '/' . basename($first));
        }

        return asset('images/avtr.jpg');
    }
}
