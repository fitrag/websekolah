<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('struktur_organisasis', function (Blueprint $table) {
            if (!Schema::hasColumn('struktur_organisasis', 'bidang')) {
                $table->string('bidang', 150)->nullable()->after('jabatan');
            }
            $table->string('nama', 150)->nullable()->change();
        });

        $now = now();

        // Sesuaikan data awal dari migrasi sebelumnya agar cocok dengan struktur 6 tingkat baru.
        $updates = [
            ['jabatan' => 'Waka Kurikulum',     'to' => ['tingkat' => 3, 'urutan' => 2, 'jabatan' => 'Waka',       'bidang' => 'Kurikulum']],
            ['jabatan' => 'Waka Kesiswaan',     'to' => ['tingkat' => 3, 'urutan' => 3, 'jabatan' => 'Waka',       'bidang' => 'Kesiswaan']],
            ['jabatan' => 'Waka Sarpras',       'to' => ['tingkat' => 3, 'urutan' => 4, 'jabatan' => 'Waka',       'bidang' => 'Sarana prasarana']],
            ['jabatan' => 'Waka HKI',           'to' => ['tingkat' => 3, 'urutan' => 5, 'jabatan' => 'Waka',       'bidang' => 'Hubin / humas']],
            ['jabatan' => 'Kaprog. DKV',        'to' => ['tingkat' => 4, 'urutan' => 1, 'jabatan' => 'Kaprog DKV', 'bidang' => 'Desain visual']],
            ['jabatan' => 'Kaprog. TKJ',        'to' => ['tingkat' => 4, 'urutan' => 2, 'jabatan' => 'Kaprog TKJ', 'bidang' => 'Jaringan']],
            ['jabatan' => 'Kaprog. Pengelasan', 'to' => ['tingkat' => 4, 'urutan' => 3, 'jabatan' => 'Kaprog TP',  'bidang' => 'Pengelasan']],
            ['jabatan' => 'Kaprog. Otomotif',   'to' => ['tingkat' => 4, 'urutan' => 4, 'jabatan' => 'Kaprog TO',  'bidang' => 'Otomotif']],
        ];

        foreach ($updates as $rule) {
            DB::table('struktur_organisasis')
                ->where('jabatan', $rule['jabatan'])
                ->update(array_merge($rule['to'], ['updated_at' => $now]));
        }

        // Pastikan node struktur dari bagan terbaru tersedia jika belum ada.
        $defaults = [
            ['tingkat' => 2, 'urutan' => 1, 'jabatan' => 'Komite sekolah',            'bidang' => null,             'nama' => null, 'foto' => null],
            ['tingkat' => 3, 'urutan' => 1, 'jabatan' => 'Kepala TU',                 'bidang' => 'Tata usaha',     'nama' => null, 'foto' => null],
            ['tingkat' => 4, 'urutan' => 5, 'jabatan' => 'Kaprog BR',                 'bidang' => 'Bisnis retail',  'nama' => null, 'foto' => null],
            ['tingkat' => 5, 'urutan' => 1, 'jabatan' => 'Guru, wali kelas, teknisi', 'bidang' => null,             'nama' => null, 'foto' => null],
            ['tingkat' => 6, 'urutan' => 1, 'jabatan' => 'Peserta didik',             'bidang' => null,             'nama' => null, 'foto' => null],
        ];

        foreach ($defaults as $row) {
            $exists = DB::table('struktur_organisasis')
                ->where('tingkat', $row['tingkat'])
                ->where('jabatan', $row['jabatan'])
                ->exists();

            if (!$exists) {
                DB::table('struktur_organisasis')->insert([
                    'nama'       => $row['nama'],
                    'jabatan'    => $row['jabatan'],
                    'bidang'     => $row['bidang'],
                    'tingkat'    => $row['tingkat'],
                    'nip'        => null,
                    'foto'       => $row['foto'],
                    'urutan'     => $row['urutan'],
                    'status'     => 'publish',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('struktur_organisasis', function (Blueprint $table) {
            if (Schema::hasColumn('struktur_organisasis', 'bidang')) {
                $table->dropColumn('bidang');
            }
        });
    }
};
