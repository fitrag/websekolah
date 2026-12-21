<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('teks_berjalans')) {
            Schema::create('teks_berjalans', function (Blueprint $table) {
                $table->id();
                $table->string('teks', 500);
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (DB::table('teks_berjalans')->count() === 0) {
            DB::table('teks_berjalans')->insert([
                'teks' => '🌟 Selamat datang di web SMKN 1 Seputih Agung! 🌟',
                'status' => 'publish',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'teks-berjalan'],
                [
                    'label'         => 'Teks Berjalan',
                    'group_name'    => 'Pengaturan',
                    'url'           => 'teks-berjalan',
                    'icon'          => 'ti-text',
                    'sort_order'    => 51,
                    'is_active'     => true,
                    'is_admin_only' => false,
                    'is_system'     => true,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->where('key', 'teks-berjalan')->delete();
        }

        Schema::dropIfExists('teks_berjalans');
    }
};
