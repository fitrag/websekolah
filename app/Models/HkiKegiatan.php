<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HkiKegiatan extends Model
{
    public const DIR = 'images/hki';

    public const TYPES = [
        'prakerin'           => 'Praktik Kerja Industri',
        'kunjungan-industri' => 'Kunjungan Industri',
        'magang'             => 'Magang',
    ];

    protected $guarded = [];

    protected $casts = [
        'tgl_mulai'   => 'date',
        'tgl_selesai' => 'date',
        'views'       => 'integer',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getJenisLabelAttribute(): string
    {
        return self::TYPES[$this->jenis] ?? 'Kegiatan HKI';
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
