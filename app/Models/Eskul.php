<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eskul extends Model
{
    //
    protected $guarded = [''];

    protected $casts = [
        'show_in_berita' => 'boolean',
    ];

    /** Master ekstrakurikuler (tabel eks): Pramuka, Basket, dst. */
    public function eks()
    {
        return $this->belongsTo(eks::class, 'eks_id');
    }

    /** Alias relasi agar tampilan publik ($eskul->eskul) tetap kompatibel. */
    public function eskul()
    {
        return $this->eks();
    }

    /**
     * Daftar nama file gambar. Kolom thumbnail menyimpan JSON array
     * (format yang dibaca halaman publik); data lama berupa teks biasa tetap didukung.
     */
    public function getImagesAttribute(): array
    {
        $raw = trim((string) $this->thumbnail);
        if ($raw === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($f) => is_string($f) && $f !== ''));
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }

    /** URL embed video siap pakai (null bila kosong / tidak valid). */
    public function getEmbedUrlAttribute(): ?string
    {
        return Berita::normalizeEmbedUrl($this->embeded);
    }
}
