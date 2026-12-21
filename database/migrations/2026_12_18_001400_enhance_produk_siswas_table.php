<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk_siswas', function (Blueprint $table) {
            if (!Schema::hasColumn('produk_siswas', 'jurusan_id')) {
                $table->unsignedBigInteger('jurusan_id')->nullable()->after('id');
            }
            if (!Schema::hasColumn('produk_siswas', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('jurusan_id');
            }
            if (!Schema::hasColumn('produk_siswas', 'slug')) {
                $table->string('slug', 220)->nullable()->unique()->after('nama_produk');
            }
            if (!Schema::hasColumn('produk_siswas', 'kategori')) {
                $table->string('kategori', 80)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('produk_siswas', 'deskripsi')) {
                $table->longText('deskripsi')->nullable()->after('tgl');
            }
            if (!Schema::hasColumn('produk_siswas', 'harga')) {
                $table->string('harga', 60)->nullable()->after('deskripsi');
            }
            if (!Schema::hasColumn('produk_siswas', 'gambar')) {
                $table->text('gambar')->nullable()->after('harga');
            }
            if (!Schema::hasColumn('produk_siswas', 'link')) {
                $table->string('link', 500)->nullable()->after('gambar');
            }
            if (!Schema::hasColumn('produk_siswas', 'embeded')) {
                $table->string('embeded', 500)->nullable()->after('link');
            }
            if (!Schema::hasColumn('produk_siswas', 'views')) {
                $table->unsignedInteger('views')->default(0)->after('status');
            }

            $table->string('kelas', 50)->nullable()->change();
            $table->date('tgl')->nullable()->change();
            $table->string('status', 30)->default('publish')->change();
        });

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'produk-siswa'],
                [
                    'label'         => 'Produk Siswa',
                    'group_name'    => 'Kesiswaan',
                    'url'           => 'produk-siswa',
                    'icon'          => 'ti-package',
                    'sort_order'    => 32,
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
            DB::table('pages')->where('key', 'produk-siswa')->delete();
        }
    }
};
