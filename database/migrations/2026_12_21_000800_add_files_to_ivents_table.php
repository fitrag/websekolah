<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ivents') && !Schema::hasColumn('ivents', 'files')) {
            Schema::table('ivents', function (Blueprint $table) {
                $table->text('files')->nullable()->after('isi'); // JSON array nama file (gambar / pdf)
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ivents') && Schema::hasColumn('ivents', 'files')) {
            Schema::table('ivents', function (Blueprint $table) {
                $table->dropColumn('files');
            });
        }
    }
};
