<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daftar halaman yang boleh diakses (disimpan sebagai JSON array key izin).
        if (!Schema::hasColumn('levels', 'permissions')) {
            Schema::table('levels', function (Blueprint $table) {
                $table->text('permissions')->nullable()->after('department');
            });
        }

        // Level bawaan untuk jurusan TSM.
        $now = now();
        DB::table('levels')->updateOrInsert(
            ['slug' => 'userjurusan_tsm'],
            [
                'name' => 'User Jurusan TSM',
                'type' => 'userjurusan',
                'department' => 'tsm',
                'description' => 'Akses terbatas: hanya mengelola data jurusan TSM.',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        DB::table('levels')->where('slug', 'userjurusan_tsm')->delete();

        if (Schema::hasColumn('levels', 'permissions')) {
            Schema::table('levels', function (Blueprint $table) {
                $table->dropColumn('permissions');
            });
        }
    }
};
