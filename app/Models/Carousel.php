<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carousel extends Model
{
    // protected $table ='coursels';
    protected $guarded =[''];
    
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class,'categorie_id');
    }

    /**
     * URL embed video yang siap dipakai di iframe (null bila kosong / tidak valid).
     * Kolom `embeded` berisi "-" bila tidak ada video.
     */
    public function getEmbedUrlAttribute(): ?string
    {
        $value = trim((string) $this->embeded);

        return ($value === '' || $value === '-') ? null : Berita::normalizeEmbedUrl($value);
    }
}
