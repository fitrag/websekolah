<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('peraturan_akademiks') && !Schema::hasColumn('peraturan_akademiks', 'files')) {
            Schema::table('peraturan_akademiks', function (Blueprint $table) {
                $table->json('files')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('peraturan_akademiks') && Schema::hasColumn('peraturan_akademiks', 'files')) {
            Schema::table('peraturan_akademiks', function (Blueprint $table) {
                $table->dropColumn('files');
            });
        }
    }
};
