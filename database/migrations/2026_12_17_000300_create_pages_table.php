<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pages')) {
            Schema::create('pages', function (Blueprint $table) {
                $table->id();
                $table->string('key', 50)->unique();          // dipakai di middleware permission:{key} & level.permissions
                $table->string('label');                      // nama menu
                $table->string('group_name')->default('Lainnya'); // judul bagian di sidebar
                $table->string('url')->nullable();            // path setelah /admin, contoh: berita (atau # bila belum ada)
                $table->string('icon', 50)->default('ti-layers');
                $table->unsignedInteger('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->boolean('is_admin_only')->default(false); // tidak bisa dibagikan ke level lain
                $table->boolean('is_system')->default(false);     // bawaan sistem: tidak bisa dihapus / ganti key
                $table->timestamps();
            });
        }

        $now = now();
        $pages = [
            // key, label, group, url, icon, sort, admin_only
            ['kategori',       'Kategori',            'Master',               'kategori',   'ti-tag',            10, false],
            ['slider',         'Slider',              'Master',               'coursels',   'ti-image',          11, false],
            ['jurusan',        'Jurusan',             'Master',               'jurusan',    'ti-layout-grid2-alt', 12, true],
            ['berita',         'Berita',              'Berita & Informasi',   'berita',     'ti-write',          20, false],
            ['event',          'Event Sekolah',       'Berita & Informasi',   'event',      'ti-calendar',       21, false],
            ['info',           'Informasi',           'Berita & Informasi',   'info',       'ti-info-alt',       22, false],
            ['eskul',          'Ekstrakurikuler',     'Kesiswaan',            'eskul',      'ti-crown',          30, false],
            ['alumni',         'Alumni',              'Kesiswaan',            'alumni',     'ti-id-badge',       31, false],
            ['kalender',       'Kalender Pendidikan', 'Kurikulum & Sarpras',  '#',          'ti-agenda',         40, true],
            ['spektrum',       'Spektrum Kurikulum',  'Kurikulum & Sarpras',  '#',          'ti-book',           41, true],
            ['kelas-industri', 'Kelas Industri',      'Kurikulum & Sarpras',  '#',          'ti-layers',         42, true],
            ['tefa',           'Tefa',                'Kurikulum & Sarpras',  '#',          'ti-layers',         43, true],
            ['lsp',            'LSP',                 'Kurikulum & Sarpras',  '#',          'ti-layers',         44, true],
            ['pengaturan',     'Pengaturan Website',  'Pengaturan',           'pengaturan', 'ti-settings',       50, false],
            ['user',           'User',                'Manajemen User',       'user',       'ti-user',           60, true],
            ['level',          'Level Akses',         'Manajemen User',       'level',      'ti-lock',           61, true],
            ['halaman',        'Halaman Akses',       'Manajemen User',       'halaman',    'ti-view-list',      62, true],
        ];

        foreach ($pages as [$key, $label, $group, $url, $icon, $sort, $adminOnly]) {
            DB::table('pages')->updateOrInsert(
                ['key' => $key],
                [
                    'label' => $label,
                    'group_name' => $group,
                    'url' => $url,
                    'icon' => $icon,
                    'sort_order' => $sort,
                    'is_active' => true,
                    'is_admin_only' => $adminOnly,
                    'is_system' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
