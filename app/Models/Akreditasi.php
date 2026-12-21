<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akreditasi extends Model
{
    public const FOTO_DIR = 'images/akreditasi';

    public const CATEGORIES = [
        'akreditasi'  => 'Akreditasi',
        'penghargaan' => 'Penghargaan',
    ];

    protected $guarded = [];

    protected $casts = [
        'urutan' => 'integer',
    ];

    public function getKategoriLabelAttribute(): string
    {
        return self::CATEGORIES[$this->kategori] ?? 'Lainnya';
    }

    public function getGambarUrlAttribute(): ?string
    {
        $file = basename((string) $this->gambar);
        if ($file === '' || !is_file(public_path(self::FOTO_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::FOTO_DIR . '/' . $file);
    }
}
