<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('portofolios')) {
            Schema::create('portofolios', function (Blueprint $table) {
                $table->id();
                $table->foreignId('jurusan_id')->nullable()->constrained('jurusans')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('kategori', 60)->default('Karya Siswa');
                $table->string('judul', 200);
                $table->string('slug', 220)->unique();
                $table->string('pembuat', 150)->nullable();
                $table->string('tahun', 10)->nullable();
                $table->text('deskripsi');
                $table->text('gambar'); // JSON array nama file di public/images/portofolio
                $table->string('embeded', 500)->nullable();
                $table->string('link', 500)->nullable();
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        // Daftarkan ke menu dinamis & akses level (bisa dibuka admin atau level yang diberi izin)
        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'portofolio'],
                [
                    'label'         => 'Portofolio',
                    'group_name'    => 'Master',
                    'url'           => 'portofolio',
                    'icon'          => 'ti-gallery',
                    'sort_order'    => 13,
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
            DB::table('pages')->where('key', 'portofolio')->delete();
        }
        Schema::dropIfExists('portofolios');
    }
};
