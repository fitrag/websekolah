<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $guarded =[''];

    public const FOTO_DIR = 'images/alumni';
    public const FOTO_SIZE = 400;

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    /**
     * Nama file foto (tanpa folder). Data lama yang menyimpan "images/alumni/xxx"
     * tetap terbaca benar.
     */
    public function getFotoFileAttribute(): string
    {
        return basename((string) $this->foto);
    }

    /** URL foto bila file-nya ada, selain itu null. */
    public function getFotoUrlAttribute(): ?string
    {
        $file = $this->foto_file;
        if ($file === '' || !is_file(public_path(self::FOTO_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::FOTO_DIR . '/' . $file);
    }
}
