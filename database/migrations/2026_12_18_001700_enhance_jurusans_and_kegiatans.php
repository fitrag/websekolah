<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('jurusans')) {
            Schema::table('jurusans', function (Blueprint $table) {
                if (!Schema::hasColumn('jurusans', 'kode')) {
                    $table->string('kode', 20)->nullable()->after('slug');
                }
                if (!Schema::hasColumn('jurusans', 'kaprog')) {
                    $table->string('kaprog', 150)->nullable()->after('kode');
                }
                if (!Schema::hasColumn('jurusans', 'gambar')) {
                    $table->string('gambar', 255)->nullable()->after('kaprog');
                }
                if (!Schema::hasColumn('jurusans', 'kompetensi')) {
                    $table->text('kompetensi')->nullable()->after('description');
                }
                if (!Schema::hasColumn('jurusans', 'prospek_kerja')) {
                    $table->text('prospek_kerja')->nullable()->after('kompetensi');
                }
                if (!Schema::hasColumn('jurusans', 'show_in_berita')) {
                    $table->boolean('show_in_berita')->default(false)->after('prospek_kerja');
                }
                if (!Schema::hasColumn('jurusans', 'status')) {
                    $table->enum('status', ['publish', 'pending'])->default('publish')->after('show_in_berita');
                }
            });

            // Perbaiki typo nama bawaan & isi kode singkat otomatis jika masih kosong.
            DB::table('jurusans')
                ->where('name', 'Teknki Komputer dan Jaringan')
                ->update(['name' => 'Teknik Komputer dan Jaringan']);

            foreach (DB::table('jurusans')->get(['id', 'slug', 'kode']) as $jur) {
                if (empty($jur->kode) && !empty($jur->slug)) {
                    DB::table('jurusans')
                        ->where('id', $jur->id)
                        ->update(['kode' => strtoupper($jur->slug)]);
                }
            }
        }

        if (!Schema::hasTable('jurusan_kegiatans')) {
            Schema::create('jurusan_kegiatans', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('jurusan_id');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('judul', 180);
                $table->longText('kegiatan');
                $table->text('gambar')->nullable();
                $table->string('embeded', 500)->nullable();
                $table->boolean('show_in_berita')->default(false);
                $table->unsignedInteger('views')->default(0);
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'jurusan-kegiatan'],
                [
                    'label'         => 'Kegiatan P. Keahlian',
                    'group_name'    => 'Master',
                    'url'           => 'jurusan-kegiatan',
                    'icon'          => 'ti-agenda',
                    'sort_order'    => 12,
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
            DB::table('pages')->where('key', 'jurusan-kegiatan')->delete();
        }
        Schema::dropIfExists('jurusan_kegiatans');
    }
};
