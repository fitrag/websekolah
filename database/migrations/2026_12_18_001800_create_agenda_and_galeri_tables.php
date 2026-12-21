<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('agendas')) {
            Schema::create('agendas', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 180);
                $table->string('kategori', 60)->nullable();
                $table->date('tgl_mulai');
                $table->date('tgl_selesai')->nullable();
                $table->string('waktu', 60)->nullable();
                $table->string('lokasi', 180)->nullable();
                $table->string('penyelenggara', 150)->nullable();
                $table->text('deskripsi')->nullable();
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('galeri_fotos')) {
            Schema::create('galeri_fotos', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 180);
                $table->string('kategori', 60)->nullable();
                $table->date('tanggal')->nullable();
                $table->text('keterangan')->nullable();
                $table->text('gambar');
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('galeri_videos')) {
            Schema::create('galeri_videos', function (Blueprint $table) {
                $table->id();
                $table->string('judul', 180);
                $table->string('kategori', 60)->nullable();
                $table->date('tanggal')->nullable();
                $table->string('embed_url', 500);
                $table->text('deskripsi')->nullable();
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('pages')) {
            $now = now();
            $pages = [
                [
                    'key'           => 'agenda-sekolah',
                    'label'         => 'Agenda Sekolah',
                    'group_name'    => 'Berita & Informasi',
                    'url'           => 'agenda-sekolah',
                    'icon'          => 'ti-calendar',
                    'sort_order'    => 24,
                    'is_active'     => true,
                    'is_admin_only' => false,
                    'is_system'     => true,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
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

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->whereIn('key', ['agenda-sekolah', 'galeri-foto', 'galeri-video'])->delete();
        }
        Schema::dropIfExists('galeri_videos');
        Schema::dropIfExists('galeri_fotos');
        Schema::dropIfExists('agendas');
    }
};
