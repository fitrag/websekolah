<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GaleriVideo extends Model
{
    public const CATEGORIES = [
        'Profil Sekolah',
        'Kegiatan Sekolah',
        'Pembelajaran',
        'Prestasi',
        'Dokumentasi',
        'Umum',
    ];

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function getPlayerUrlAttribute(): ?string
    {
        return Berita::normalizeEmbedUrl($this->embed_url);
    }
}
