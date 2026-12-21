<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengaturans')) {
            Schema::table('pengaturans', function (Blueprint $table) {
                if (!Schema::hasColumn('pengaturans', 'google_review_url')) {
                    $table->string('google_review_url', 500)->nullable()->after('youtube');
                }
                if (!Schema::hasColumn('pengaturans', 'google_rating')) {
                    $table->string('google_rating', 10)->nullable()->after('google_review_url');
                }
            });

            $pengaturan = DB::table('pengaturans')->first();
            if ($pengaturan) {
                $updates = [];
                if (blank($pengaturan->google_review_url ?? null)) {
                    $updates['google_review_url'] = 'https://www.google.com/maps/search/?api=1&query=' . urlencode('SMKN 1 Seputih Agung');
                }
                if (blank($pengaturan->google_rating ?? null)) {
                    $updates['google_rating'] = '4.8';
                }
                if (!empty($updates)) {
                    $updates['updated_at'] = now();
                    DB::table('pengaturans')->where('id', $pengaturan->id)->update($updates);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengaturans')) {
            Schema::table('pengaturans', function (Blueprint $table) {
                foreach (['google_review_url', 'google_rating'] as $column) {
                    if (Schema::hasColumn('pengaturans', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
