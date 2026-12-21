<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Foto profil user (disimpan di public/images/avatars).
        if (!Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('avatar')->nullable();
            });
        }

        // Penanda pesan masuk sudah dibaca.
        if (!Schema::hasColumn('contacts', 'read_at')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->timestamp('read_at')->nullable();
            });
        }

        // Halaman "Pesan Masuk" ikut sistem akses halaman dinamis.
        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'pesan'],
                [
                    'label' => 'Pesan Masuk',
                    'group_name' => 'Berita & Informasi',
                    'url' => 'pesan',
                    'icon' => 'ti-email',
                    'sort_order' => 23,
                    'is_active' => true,
                    'is_admin_only' => false,
                    'is_system' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->where('key', 'pesan')->delete();
        }
        if (Schema::hasColumn('contacts', 'read_at')) {
            Schema::table('contacts', fn (Blueprint $t) => $t->dropColumn('read_at'));
        }
        if (Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', fn (Blueprint $t) => $t->dropColumn('avatar'));
        }
    }
};
