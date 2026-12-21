<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $keys = ['galeri-foto', 'galeri-video'];

    public function up(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->whereIn('key', $this->keys)->delete();
        }

        if (Schema::hasTable('levels') && Schema::hasColumn('levels', 'permissions')) {
            DB::table('levels')->orderBy('id')->each(function ($level) {
                $perms = json_decode((string) ($level->permissions ?? '[]'), true);
                if (!is_array($perms)) {
                    return;
                }
                $filtered = array_values(array_diff($perms, $this->keys));
                if (count($filtered) !== count($perms)) {
                    DB::table('levels')->where('id', $level->id)->update([
                        'permissions' => json_encode($filtered),
                    ]);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            $now = now();
            $pages = [
                [
                    'key'           => 'galeri-foto',
                    'label'         => 'Galeri Foto',
                    'group_name'    => 'Berita & Informasi',
                    'url'           => 'galeri-foto',
                    'icon'          => 'ti-gallery',
                    'sort_order'    => 25,
                    'is_active'     => true,
                    'is_admin_only' => false,
                    'is_system'     => true,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'key'           => 'galeri-video',
                    'label'         => 'Galeri Video',
                    'group_name'    => 'Berita & Informasi',
                    'url'           => 'galeri-video',
                    'icon'          => 'ti-video-camera',
                    'sort_order'    => 26,
                    'is_active'     => true,
                    'is_admin_only' => false,
                    'is_system'     => true,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ];

            foreach ($pages as $page) {
                DB::table('pages')->updateOrInsert(['key' => $page['key']], $page);
            }
        }
    }
};
