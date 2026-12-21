<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            if (!Schema::hasColumn('alumnis', 'jurusan_id')) {
                $table->unsignedBigInteger('jurusan_id')->nullable()->after('nama');
            }
            if (!Schema::hasColumn('alumnis', 'instansi')) {
                $table->string('instansi', 150)->nullable()->after('status_kerja');
            }
            if (!Schema::hasColumn('alumnis', 'no_hp')) {
                $table->string('no_hp', 30)->nullable()->after('instansi');
            }
            if (!Schema::hasColumn('alumnis', 'sumber')) {
                $table->enum('sumber', ['admin', 'siswa'])->default('admin')->after('foto');
            }
            if (!Schema::hasColumn('alumnis', 'status')) {
                $table->enum('status', ['publish', 'pending'])->default('publish')->after('sumber');
            }

            $table->string('foto', 255)->nullable()->change();
        });

        if (Schema::hasTable('pengaturans')) {
            Schema::table('pengaturans', function (Blueprint $table) {
                if (!Schema::hasColumn('pengaturans', 'alumni_form_token')) {
                    $table->string('alumni_form_token', 40)->nullable()->after('akreditasi');
                }
            });

            $pengaturan = DB::table('pengaturans')->first();
            if ($pengaturan && empty($pengaturan->alumni_form_token)) {
                DB::table('pengaturans')
                    ->where('id', $pengaturan->id)
                    ->update(['alumni_form_token' => Str::random(16)]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('alumnis', function (Blueprint $table) {
            foreach (['jurusan_id', 'instansi', 'no_hp', 'sumber', 'status'] as $col) {
                if (Schema::hasColumn('alumnis', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        if (Schema::hasTable('pengaturans') && Schema::hasColumn('pengaturans', 'alumni_form_token')) {
            Schema::table('pengaturans', function (Blueprint $table) {
                $table->dropColumn('alumni_form_token');
            });
        }
    }
};
