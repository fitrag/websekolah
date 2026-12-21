<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    public const CATEGORIES = [
        'Akademik',
        'Kesiswaan',
        'Ujian & Asesmen',
        'Rapat & Dinas',
        'Peringatan Hari Besar',
        'Umum',
    ];

    protected $guarded = [];

    protected $casts = [
        'tgl_mulai'   => 'date',
        'tgl_selesai' => 'date',
    ];
}
