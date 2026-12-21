<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('struktur_organisasis')) {
            Schema::create('struktur_organisasis', function (Blueprint $table) {
                $table->id();
                $table->string('nama', 150);
                $table->string('jabatan', 150);
                $table->unsignedTinyInteger('tingkat')->default(2); // 1=Kepsek, 2=Waka, 3=Kaprog, 4=TU/Staf
                $table->string('nip', 50)->nullable();
                $table->string('foto', 200)->nullable();
                $table->unsignedInteger('urutan')->default(0);
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        // Isi data awal sesuai struktur organisasi yang tampil saat ini.
        if (DB::table('struktur_organisasis')->count() === 0) {
            $now = now();
            $rows = [
                [1, 1, 'Kepala Sekolah',       'TEGUH SETIAWAN, S.T., M.M.Pd', 'teguh.png'],
                [2, 1, 'Waka Kurikulum',       'Okta Veronika, S.Pd',          'default-w.png'],
                [2, 2, 'Waka Kesiswaan',       'Miswanto, S.T',                'default.png'],
                [2, 3, 'Waka Sarpras',         'Septi Haryani, S.Pd',          'default-w.png'],
                [2, 4, 'Waka HKI',             'Khoirul Abror, M.Pd',          'abror.jpg'],
                [3, 1, 'Kaprog. Otomotif',     'Bukhori, M.Pd',                'default.png'],
                [3, 2, 'Kaprog. Pengelasan',   'Bahtera Dian Anggara, S.Pd.T', 'default.png'],
                [3, 3, 'Kaprog. DKV',          'Drs. Supriyadi',               'supri.jpg'],
                [3, 4, 'Kaprog. TKJ',          'Handono Suwarno, S.Si',        'handono.jpg'],
            ];

            foreach ($rows as [$tingkat, $urutan, $jabatan, $nama, $foto]) {
                DB::table('struktur_organisasis')->insert([
                    'nama'       => $nama,
                    'jabatan'    => $jabatan,
                    'tingkat'    => $tingkat,
                    'nip'        => null,
                    'foto'       => $foto,
                    'urutan'     => $urutan,
                    'status'     => 'publish',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'struktur-organisasi'],
                [
                    'label'         => 'Struktur Organisasi',
                    'group_name'    => 'Master',
                    'url'           => 'struktur-organisasi',
                    'icon'          => 'ti-layout-list-thumb',
                    'sort_order'    => 14,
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
            DB::table('pages')->where('key', 'struktur-organisasi')->delete();
        }
        Schema::dropIfExists('struktur_organisasis');
    }
};
