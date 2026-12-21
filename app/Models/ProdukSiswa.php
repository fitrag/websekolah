<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProdukSiswa extends Model
{
    public const DIR = 'images/produk';

    public const CATEGORIES = [
        'Teknologi & Aplikasi',
        'Desain & Multimedia',
        'Otomotif & Jasa',
        'Teknik & Pengelasan',
        'Bisnis & Pemasaran',
        'Kriya & Lainnya',
    ];

    protected $guarded = [];

    protected $casts = [
        'tgl'   => 'date',
        'views' => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->slug = static::uniqueSlug($model->nama_produk);
        });

        static::updating(function ($model) {
            if ($model->isDirty('nama_produk') || blank($model->slug)) {
                $model->slug = static::uniqueSlug($model->nama_produk, $model->id);
            }
        });
    }

    public static function uniqueSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = Str::slug($nama) ?: 'produk-siswa';
        $slug = $base;
        $counter = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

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
