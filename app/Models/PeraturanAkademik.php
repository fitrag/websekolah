<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PeraturanAkademik extends Model
{
    public const DIR = 'files/peraturan-akademik';

    public const MAX_FILES = 10;

    protected $table = 'peraturan_akademiks';

    protected $guarded = [];

    protected $casts = [
        'files'  => 'array',
        'point'  => 'integer',
        'urutan' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'publish');
    }

    public function getFilesListAttribute(): array
    {
        return array_values(array_filter(
            (array) ($this->files ?? []),
            fn ($f) => is_string($f) && $f !== ''
        ));
    }

    public function getFileUrl(string $file): string
    {
        return asset(self::DIR . '/' . basename($file));
    }
}
