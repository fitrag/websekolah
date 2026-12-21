<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('akreditasis')) {
            Schema::create('akreditasis', function (Blueprint $table) {
                $table->id();
                $table->enum('kategori', ['akreditasi', 'penghargaan'])->default('akreditasi');
                $table->string('judul', 180);
                $table->string('peringkat', 60)->nullable();
                $table->string('nilai', 30)->nullable();
                $table->string('nomor_sk', 120)->nullable();
                $table->string('lembaga', 150)->nullable();
                $table->string('tahun', 20)->nullable();
                $table->string('masa_berlaku', 100)->nullable();
                $table->text('deskripsi')->nullable();
                $table->string('gambar', 200)->nullable();
                $table->unsignedInteger('urutan')->default(0);
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        if (DB::table('akreditasis')->count() === 0) {
            $grade = trim((string) (DB::table('pengaturans')->value('akreditasi') ?? ''));
            $grade = $grade !== '' ? $grade : 'A';
            $now = now();

            DB::table('akreditasis')->insert([
                'kategori'     => 'akreditasi',
                'judul'        => 'Akreditasi Sekolah SMKN 1 Seputih Agung',
                'peringkat'    => $grade,
                'nilai'        => null,
                'nomor_sk'     => null,
                'lembaga'      => 'BAN-S/M (Badan Akreditasi Nasional Sekolah/Madrasah)',
                'tahun'        => null,
                'masa_berlaku' => null,
                'deskripsi'    => 'SMKN 1 Seputih Agung telah terakreditasi sebagai komitmen nyata dalam menyelenggarakan pendidikan kejuruan yang berkualitas, relevan dengan dunia kerja, dan berdaya saing.',
                'gambar'       => null,
                'urutan'       => 1,
                'status'       => 'publish',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'akreditasi'],
                [
                    'label'         => 'Akreditasi & Penghargaan',
                    'group_name'    => 'Master',
                    'url'           => 'akreditasi',
                    'icon'          => 'ti-medall-alt',
                    'sort_order'    => 15,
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
            DB::table('pages')->where('key', 'akreditasi')->delete();
        }
        Schema::dropIfExists('akreditasis');
    }
};
