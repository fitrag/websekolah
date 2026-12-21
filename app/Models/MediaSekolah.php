<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MediaSekolah extends Model
{
    public const IMAGE_DIR = 'images/media-sekolah';

    public const FILE_DIR = 'files/media-sekolah';

    /**
     * Daftar kategori media sekolah (tampil di footer).
     */
    public const CATEGORIES = [
        'majalah' => [
            'label'               => 'Majalah Sekolah',
            'slug'                => 'majalah-sekolah',
            'badge'               => 'MAJALAH',
            'heading'             => 'Majalah SMK',
            'cta'                 => 'Baca Majalah',
            'icon'                => 'ti-book',
            'page_key'            => 'majalah-sekolah',
            'admin_description'   => 'Kelola majalah sekolah yang tampil pada footer website (kolom Majalah SMK).',
            'judul_placeholder'   => 'contoh: Majalah SMK Edisi 1 Tahun 2026',
            'edisi_label'         => 'Edisi / Volume',
            'edisi_placeholder'   => 'contoh: Edisi 01 / 2026',
        ],
        'brosur' => [
            'label'               => 'Brosur',
            'slug'                => 'brosur',
            'badge'               => 'BROSUR',
            'heading'             => 'Our Brochure',
            'cta'                 => 'Lihat Brosur',
            'icon'                => 'ti-files',
            'page_key'            => 'brosur',
            'admin_description'   => 'Kelola brosur sekolah yang tampil pada footer website (kolom Our Brochure).',
            'judul_placeholder'   => 'contoh: Brosur Penerimaan Peserta Didik Baru 2026',
            'edisi_label'         => 'Keterangan Singkat',
            'edisi_placeholder'   => 'contoh: Brosur PPDB 2026',
        ],
    ];

    protected $table = 'media_sekolahs';

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'urutan'  => 'integer',
    ];

    public static function config(string $kategori): array
    {
        return self::CATEGORIES[$kategori] ?? abort(404);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'publish');
    }

    /**
     * Data publish yang ditampilkan di footer: urutan terkecil, lalu tanggal terbaru.
     */
    public static function featured(string $kategori): ?self
    {
        return static::query()
            ->where('kategori', $kategori)
            ->where('status', 'publish')
            ->orderBy('urutan')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->first();
    }

    public function getImageUrlAttribute(): ?string
    {
        $file = basename((string) $this->gambar);
        if ($file === '' || !is_file(public_path(self::IMAGE_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::IMAGE_DIR . '/' . $file);
    }

    public function getPdfUrlAttribute(): ?string
    {
        $file = basename((string) $this->file_pdf);
        if ($file === '' || !is_file(public_path(self::FILE_DIR . '/' . $file))) {
            return null;
        }

        return asset(self::FILE_DIR . '/' . $file);
    }

    public function getKategoriLabelAttribute(): string
    {
        return self::CATEGORIES[$this->kategori]['label'] ?? ucfirst((string) $this->kategori);
    }
}
