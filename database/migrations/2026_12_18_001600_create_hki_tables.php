<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mous')) {
            Schema::table('mous', function (Blueprint $table) {
                if (!Schema::hasColumn('mous', 'jurusan_id')) {
                    $table->unsignedBigInteger('jurusan_id')->nullable()->after('id');
                }
                if (!Schema::hasColumn('mous', 'bidang_usaha')) {
                    $table->string('bidang_usaha', 120)->nullable()->after('nama');
                }
                if (!Schema::hasColumn('mous', 'lokasi')) {
                    $table->string('lokasi', 180)->nullable()->after('bidang_usaha');
                }
                if (!Schema::hasColumn('mous', 'link')) {
                    $table->string('link', 500)->nullable()->after('logo');
                }
                if (!Schema::hasColumn('mous', 'status')) {
                    $table->enum('status', ['publish', 'pending'])->default('publish')->after('link');
                }

                $table->text('deskripsi')->nullable()->change();
                $table->date('tgl')->nullable()->change();
                $table->string('logo', 255)->nullable()->change();
            });
        }

        if (!Schema::hasTable('hki_kegiatans')) {
            Schema::create('hki_kegiatans', function (Blueprint $table) {
                $table->id();
                $table->enum('jenis', ['prakerin', 'kunjungan-industri', 'magang']);
                $table->unsignedBigInteger('jurusan_id')->nullable();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('judul', 180);
                $table->string('mitra_industri', 160)->nullable();
                $table->string('lokasi', 180)->nullable();
                $table->string('tp', 30)->nullable();
                $table->date('tgl_mulai')->nullable();
                $table->date('tgl_selesai')->nullable();
                $table->string('peserta', 100)->nullable();
                $table->longText('deskripsi');
                $table->text('gambar')->nullable();
                $table->string('embeded', 500)->nullable();
                $table->unsignedInteger('views')->default(0);
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('pages')) {
            $now = now();
            $pages = [
                [
                    'key'           => 'mou-kerjasama',
                    'label'         => 'MoU Kerjasama',
                    'group_name'    => 'HKI',
                    'url'           => 'mou-kerjasama',
                    'icon'          => 'ti-medall',
                    'sort_order'    => 35,
                    'is_active'     => true,
                    'is_admin_only' => false,
                    'is_system'     => true,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
                [
                    'key'           => 'hki-kegiatan',
                    'label'         => 'Prakerin, Kunjungan & Magang',
                    'group_name'    => 'HKI',
                    'url'           => 'hki-kegiatan',
                    'icon'          => 'ti-briefcase',
                    'sort_order'    => 36,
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
            DB::table('pages')->whereIn('key', ['mou-kerjasama', 'hki-kegiatan'])->delete();
        }
        Schema::dropIfExists('hki_kegiatans');
    }
};
