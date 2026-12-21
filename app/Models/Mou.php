<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mou extends Model
{
    public const FOTO_DIR = 'images/mou';

    protected $guarded = [];

    protected $casts = [
        'tgl' => 'date',
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    public function getLogoUrlAttribute(): ?string
    {
        $file = basename((string) $this->logo);
        if ($file === '' || !is_file(public_path(self::FOTO_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::FOTO_DIR . '/' . $file);
    }
}
