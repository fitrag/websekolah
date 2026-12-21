<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ivent extends Model
{
    public const DIR = 'files/event';

    public const MAX_FILES = 10;

    protected $guarded = [];

    protected $casts = [
        'files' => 'array',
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
        $base = Str::slug($judul) ?: 'event';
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
}
