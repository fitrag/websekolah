<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengumuman_sekolahs')) {
            Schema::create('pengumuman_sekolahs', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 200);
                $table->date('tanggal')->nullable();
                $table->text('deskripsi')->nullable();
                $table->text('files')->nullable(); // JSON array nama file (gambar / pdf)
                $table->enum('status', ['publish', 'pending'])->default('pending');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'pengumuman-sekolah'],
                [
                    'label'         => 'Pengumuman Sekolah',
                    'group_name'    => 'Berita & Informasi',
                    'url'           => 'pengumuman-sekolah',
                    'icon'          => 'ti-clipboard',
                    'sort_order'    => 23,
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
            DB::table('pages')->where('key', 'pengumuman-sekolah')->delete();
        }

        Schema::dropIfExists('pengumuman_sekolahs');
    }
};
