<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Portofolio extends Model
{
    public const DIR = 'images/portofolio';

    public const CATEGORIES = [
        'Karya Siswa',
        'Fasilitas',
        'Prestasi',
        'Kegiatan & Mitra',
    ];

    protected $guarded = [];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            $model->slug = static::uniqueSlug($model->judul);
        });

        static::updating(function ($model) {
            if ($model->isDirty('judul') || blank($model->slug)) {
                $model->slug = static::uniqueSlug($model->judul, $model->id);
            }
        });
    }

    public static function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'portofolio';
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

    public function getFilterClassesAttribute(): string
    {
        $classes = ['filter-cat-' . Str::slug($this->kategori)];
        if ($this->jurusan) {
            $classes[] = 'filter-jur-' . Str::slug($this->jurusan->slug ?: $this->jurusan->name);
        }

        return implode(' ', $classes);
    }
}
