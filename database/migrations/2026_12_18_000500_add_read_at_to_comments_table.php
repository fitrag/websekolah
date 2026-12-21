<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('comments', 'read_at')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->timestamp('read_at')->nullable()->after('komentar');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('comments', 'read_at')) {
            Schema::table('comments', function (Blueprint $table) {
                $table->dropColumn('read_at');
            });
        }
    }
};
