<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class KurikulumItem extends Model
{
    public const IMAGE_DIR = 'images/kurikulum';

    public const FILE_DIR = 'files/kurikulum';

    /**
     * Daftar kategori modul Kurikulum & Sarpras.
     * key => konfigurasi halaman admin/frontend.
     */
    public const CATEGORIES = [
        'kalender' => [
            'label'               => 'Kalender Pendidikan',
            'slug'                => 'kalender-pendidikan',
            'icon'                => 'ti-agenda',
            'page_key'            => 'kalender',
            'intro'               => 'Kalender pendidikan dan agenda akademik sekolah.',
            'admin_description'   => 'Kelola data kalender pendidikan sekolah yang tampil pada menu Kurikulum & Sarpras → Kalender Pendidikan',
            'subjudul_label'      => 'Tahun Ajaran / Semester',
            'subjudul_placeholder'=> 'contoh: Tahun Ajaran 2026/2027 - Semester Ganjil',
            'judul_placeholder'   => 'contoh: Kalender Pendidikan Tahun Ajaran 2026/2027',
        ],
        'kelas-industri' => [
            'label'               => 'Kelas Industri',
            'slug'                => 'kelas-industri',
            'icon'                => 'ti-layers',
            'page_key'            => 'kelas-industri',
            'intro'               => 'Program kelas industri dan kemitraan sekolah dengan dunia usaha dan dunia industri.',
            'admin_description'   => 'Kelola data kelas industri yang tampil pada menu Kurikulum & Sarpras → Kelas Industri',
            'subjudul_label'      => 'Nama Mitra / Perusahaan',
            'subjudul_placeholder'=> 'contoh: PT Honda Prospect Motor',
            'judul_placeholder'   => 'contoh: Kelas Industri Teknik Otomotif',
        ],
        'lsp' => [
            'label'               => 'LSP',
            'slug'                => 'lsp',
            'icon'                => 'ti-layers',
            'page_key'            => 'lsp',
            'intro'               => 'Informasi Lembaga Sertifikasi Profesi (LSP) sekolah, skema, dan program sertifikasi kompetensi.',
            'admin_description'   => 'Kelola data LSP yang tampil pada menu Kurikulum & Sarpras → LSP',
            'subjudul_label'      => 'Skema / Program Sertifikasi',
            'subjudul_placeholder'=> 'contoh: Skema Teknik Kendaraan Ringan',
            'judul_placeholder'   => 'contoh: Sertifikasi Kompetensi Siswa 2026',
        ],
        'spektrum' => [
            'label'               => 'Spektrum Kurikulum',
            'slug'                => 'spektrum-kurikulum',
            'icon'                => 'ti-book',
            'page_key'            => 'spektrum',
            'intro'               => 'Spektrum kurikulum setiap program keahlian sekolah.',
            'admin_description'   => 'Kelola data spektrum kurikulum yang tampil pada menu Kurikulum & Sarpras → Spektrum Kurikulum',
            'subjudul_label'      => 'Program Keahlian / Tahun Pelajaran',
            'subjudul_placeholder'=> 'contoh: TKJ - Tahun Pelajaran 2026/2027',
            'judul_placeholder'   => 'contoh: Spektrum Kurikulum Teknik Komputer dan Jaringan',
        ],
        'tefa' => [
            'label'               => 'Tefa',
            'slug'                => 'tefa',
            'icon'                => 'ti-layers',
            'page_key'            => 'tefa',
            'intro'               => 'Informasi Teaching Factory (Tefa) dan unit produksi sekolah.',
            'admin_description'   => 'Kelola data Tefa yang tampil pada menu Kurikulum & Sarpras → Tefa',
            'subjudul_label'      => 'Unit Produksi / Program',
            'subjudul_placeholder'=> 'contoh: Tefa Teknik dan Bisnis Sepeda Motor',
            'judul_placeholder'   => 'contoh: Teaching Factory SMKN 1 Seputih Agung',
        ],
    ];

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
