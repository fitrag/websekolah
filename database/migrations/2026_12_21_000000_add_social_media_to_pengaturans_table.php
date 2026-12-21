<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaturans', 'facebook')) {
                $table->string('facebook')->nullable()->after('nip_kepsek');
            }
            if (!Schema::hasColumn('pengaturans', 'twitter')) {
                $table->string('twitter')->nullable()->after('facebook');
            }
            if (!Schema::hasColumn('pengaturans', 'instagram')) {
                $table->string('instagram')->nullable()->after('twitter');
            }
            if (!Schema::hasColumn('pengaturans', 'youtube')) {
                $table->string('youtube')->nullable()->after('instagram');
            }
        });

        // Pertahankan tautan sosial media yang sebelumnya sudah tampil di website.
        $pengaturan = DB::table('pengaturans')->first();
        if ($pengaturan) {
            $updates = [];
            if (blank($pengaturan->facebook ?? null)) {
                $updates['facebook'] = 'https://www.facebook.com/officialskansaseputihagung';
            }
            if (blank($pengaturan->instagram ?? null)) {
                $updates['instagram'] = 'https://www.instagram.com/official_smkn1seputihagung?igsh=amQzMnY5MTB2bm4=';
            }
            if (!empty($updates)) {
                $updates['updated_at'] = now();
                DB::table('pengaturans')->where('id', $pengaturan->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        Schema::table('pengaturans', function (Blueprint $table) {
            foreach (['facebook', 'twitter', 'instagram', 'youtube'] as $column) {
                if (Schema::hasColumn('pengaturans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
