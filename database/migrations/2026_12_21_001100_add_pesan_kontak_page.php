<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pages')) {
            $now = now();
            $exists = DB::table('pages')->where('key', 'pesan-kontak')->exists();
            $data = [
                'label'         => 'Pesan Kontak',
                'group_name'    => 'Berita & Informasi',
                'url'           => 'pesan-kontak',
                'icon'          => 'ti-comments',
                'sort_order'    => 24,
                'is_active'     => true,
                'is_admin_only' => false,
                'updated_at'    => $now,
            ];

            if ($exists) {
                DB::table('pages')->where('key', 'pesan-kontak')->update($data);
            } else {
                DB::table('pages')->insert(array_merge($data, [
                    'key'        => 'pesan-kontak',
                    'is_system'  => true,
                    'created_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->where('key', 'pesan-kontak')->delete();
        }
    }
};
