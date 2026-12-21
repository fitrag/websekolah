<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kurikulum_items')) {
            Schema::create('kurikulum_items', function (Blueprint $table) {
                $table->id();
                $table->string('kategori', 40)->index(); // kalender, kelas-industri, lsp, spektrum, tefa
                $table->string('judul', 200);
                $table->string('subjudul', 200)->nullable();
                $table->longText('deskripsi')->nullable();
                $table->string('gambar', 255)->nullable();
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
                'kalender' => [
                    'label'      => 'Kalender Pendidikan',
                    'group_name' => 'Kurikulum & Sarpras',
                    'url'        => 'kalender-pendidikan',
                    'icon'       => 'ti-agenda',
                    'sort_order' => 40,
                ],
                'spektrum' => [
                    'label'      => 'Spektrum Kurikulum',
                    'group_name' => 'Kurikulum & Sarpras',
                    'url'        => 'spektrum-kurikulum',
                    'icon'       => 'ti-book',
                    'sort_order' => 41,
                ],
                'kelas-industri' => [
                    'label'      => 'Kelas Industri',
                    'group_name' => 'Kurikulum & Sarpras',
                    'url'        => 'kelas-industri',
                    'icon'       => 'ti-layers',
                    'sort_order' => 42,
                ],
                'tefa' => [
                    'label'      => 'Tefa',
                    'group_name' => 'Kurikulum & Sarpras',
                    'url'        => 'tefa',
                    'icon'       => 'ti-layers',
                    'sort_order' => 43,
                ],
                'lsp' => [
                    'label'      => 'LSP',
                    'group_name' => 'Kurikulum & Sarpras',
                    'url'        => 'lsp',
                    'icon'       => 'ti-layers',
                    'sort_order' => 44,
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
                        'is_admin_only' => false, // dapat diatur per level di halaman akses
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
            DB::table('pages')
                ->whereIn('key', ['kalender', 'spektrum', 'kelas-industri', 'tefa', 'lsp'])
                ->update([
                    'url'           => '#',
                    'is_admin_only' => true,
                    'updated_at'    => now(),
                ]);
        }

        Schema::dropIfExists('kurikulum_items');
    }
};
