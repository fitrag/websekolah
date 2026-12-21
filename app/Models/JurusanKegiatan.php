<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JurusanKegiatan extends Model
{
    public const DIR = 'images/jurusan_kegiatan';

    protected $guarded = [];

    protected $casts = [
        'show_in_berita' => 'boolean',
        'views'          => 'integer',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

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

    public function getEmbedUrlAttribute(): ?string
    {
        return Berita::normalizeEmbedUrl($this->embeded);
    }
}
