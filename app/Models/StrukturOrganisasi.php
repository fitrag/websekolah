<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrukturOrganisasi extends Model
{
    public const FOTO_DIR = 'images/guru';

    public const LEVELS = [
        1 => 'Kepala Sekolah',
        2 => 'Komite Sekolah (Koordinasi)',
        3 => 'Kepala TU & Waka',
        4 => 'Kepala Program Keahlian',
        5 => 'Guru, Wali Kelas & Teknisi',
        6 => 'Peserta Didik',
    ];

    protected $guarded = [];

    protected $casts = [
        'tingkat' => 'integer',
        'urutan'  => 'integer',
    ];

    public function getLevelLabelAttribute(): string
    {
        return self::LEVELS[$this->tingkat] ?? 'Lainnya';
    }

    public function getFotoUrlAttribute(): ?string
    {
        $file = basename((string) $this->foto);
        if ($file === '' || !is_file(public_path(self::FOTO_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::FOTO_DIR . '/' . $file);
    }
}
