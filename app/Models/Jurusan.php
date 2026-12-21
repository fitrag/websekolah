<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    public const FOTO_DIR = 'images/jurusan';

    protected $fillable = [
        'name',
        'slug',
        'kode',
        'kaprog',
        'gambar',
        'description',
        'kompetensi',
        'prospek_kerja',
        'show_in_berita',
        'status',
    ];

    protected $casts = [
        'show_in_berita' => 'boolean',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (blank($model->slug)) {
                $model->slug = \Illuminate\Support\Str::slug($model->name);
            }
        });
    }

    public function kegiatans()
    {
        return $this->hasMany(JurusanKegiatan::class, 'jurusan_id');
    }

    public function portofolios()
    {
        return $this->hasMany(Portofolio::class, 'jurusan_id');
    }

    public function mous()
    {
        return $this->hasMany(Mou::class, 'jurusan_id');
    }

    public function getGambarUrlAttribute(): ?string
    {
        $file = basename((string) $this->gambar);
        if ($file === '' || !is_file(public_path(self::FOTO_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::FOTO_DIR . '/' . $file);
    }
}
