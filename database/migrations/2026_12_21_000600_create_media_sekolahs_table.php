<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('media_sekolahs')) {
            Schema::create('media_sekolahs', function (Blueprint $table) {
                $table->id();
                $table->string('kategori', 30)->index(); // majalah, brosur
                $table->string('judul', 200);
                $table->string('edisi', 150)->nullable();
                $table->string('gambar', 255)->nullable();   // cover
                $table->string('file_pdf', 255)->nullable();
                $table->date('tanggal')->nullable();
                $table->unsignedInteger('urutan')->default(0);
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('pages')) {
            $now = now();
            $pages = [
                'majalah-sekolah' => [
                    'label'      => 'Majalah Sekolah',
                    'group_name' => 'Berita & Informasi',
                    'url'        => 'majalah-sekolah',
                    'icon'       => 'ti-book',
                    'sort_order' => 27,
                ],
                'brosur' => [
                    'label'      => 'Brosur',
                    'group_name' => 'Berita & Informasi',
                    'url'        => 'brosur',
                    'icon'       => 'ti-files',
                    'sort_order' => 28,
                ],
            ];

            foreach ($pages as $key => $data) {
                $exists = DB::table('pages')->where('key', $key)->exists();

                if ($exists) {
                    DB::table('pages')->where('key', $key)->update([
                        'label'         => $data['label'],
                        'group_name'    => $data['group_name'],
                        'url'           => $data['url'],
                        'icon'          => $data['icon'],
                        'sort_order'    => $data['sort_order'],
                        'is_active'     => true,
                        'is_admin_only' => false,
                        'updated_at'    => $now,
                    ]);
                } else {
                    DB::table('pages')->insert([
                        'key'           => $key,
                        'label'         => $data['label'],
                        'group_name'    => $data['group_name'],
                        'url'           => $data['url'],
                        'icon'          => $data['icon'],
                        'sort_order'    => $data['sort_order'],
                        'is_active'     => true,
                        'is_admin_only' => false,
                        'is_system'     => true,
                        'created_at'    => $now,
                        'updated_at'    => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->whereIn('key', ['majalah-sekolah', 'brosur'])->delete();
        }

        Schema::dropIfExists('media_sekolahs');
    }
};
