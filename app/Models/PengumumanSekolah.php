<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumumanSekolah extends Model
{
    public const DIR = 'files/pengumuman';

    public const MAX_FILES = 10;

    protected $table = 'pengumuman_sekolahs';

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'files'   => 'array',
    ];

    public function getFilesListAttribute(): array
    {
        return array_values(array_filter((array) ($this->files ?? []), fn ($f) => is_string($f) && $f !== ''));
    }

    public function getFileUrl(string $file): string
    {
        return asset(self::DIR . '/' . basename($file));
    }

    public static function isImage(string $file): bool
    {
        return in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp'], true);
    }

    public function getImageCountAttribute(): int
    {
        return count(array_filter($this->files_list, fn ($f) => self::isImage($f)));
    }

    public function getPdfCountAttribute(): int
    {
        return count(array_filter($this->files_list, fn ($f) => strtolower(pathinfo($f, PATHINFO_EXTENSION)) === 'pdf'));
    }
}
