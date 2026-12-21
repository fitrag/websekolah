<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sambutan extends Model
{
    public const FOTO_DIR = 'images/kepsek';

    protected $guarded = [];

    public function getFotoUrlAttribute(): ?string
    {
        $file = basename((string) $this->foto);
        if ($file === '' || !is_file(public_path(self::FOTO_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::FOTO_DIR . '/' . $file);
    }
}
