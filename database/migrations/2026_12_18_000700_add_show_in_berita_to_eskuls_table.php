<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('eskuls', 'show_in_berita')) {
            Schema::table('eskuls', function (Blueprint $table) {
                $table->boolean('show_in_berita')->default(false)->after('status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('eskuls', 'show_in_berita')) {
            Schema::table('eskuls', function (Blueprint $table) {
                $table->dropColumn('show_in_berita');
            });
        }
    }
};
