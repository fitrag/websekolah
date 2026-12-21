<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('pengaturans')) {
            return;
        }

        Schema::table('pengaturans', function (Blueprint $table) {
            if (!Schema::hasColumn('pengaturans', 'theme_preset')) {
                $table->string('theme_preset', 50)->nullable()->default('signature');
            }
            if (!Schema::hasColumn('pengaturans', 'navbar_bg_color')) {
                $table->string('navbar_bg_color', 20)->nullable()->default('#ffffff');
            }
            if (!Schema::hasColumn('pengaturans', 'topbar_bg_color')) {
                $table->string('topbar_bg_color', 20)->nullable()->default('#241814');
            }
            if (!Schema::hasColumn('pengaturans', 'navbar_text_color')) {
                $table->string('navbar_text_color', 20)->nullable()->default('#4b3d37');
            }
            if (!Schema::hasColumn('pengaturans', 'navbar_auto_text')) {
                $table->boolean('navbar_auto_text')->default(true);
            }
            if (!Schema::hasColumn('pengaturans', 'theme_accent_color')) {
                $table->string('theme_accent_color', 20)->nullable()->default('#ff5821');
            }
            if (!Schema::hasColumn('pengaturans', 'site_font_family')) {
                $table->string('site_font_family', 100)->nullable()->default('Open Sans');
            }
            if (!Schema::hasColumn('pengaturans', 'heading_font_family')) {
                $table->string('heading_font_family', 100)->nullable()->default('Poppins');
            }
            if (!Schema::hasColumn('pengaturans', 'site_font_size')) {
                $table->unsignedSmallInteger('site_font_size')->nullable()->default(16);
            }
            if (!Schema::hasColumn('pengaturans', 'navbar_font_size')) {
                $table->unsignedSmallInteger('navbar_font_size')->nullable()->default(14);
            }
        });

        $pengaturan = DB::table('pengaturans')->first();
        if ($pengaturan) {
            $updates = [];
            $defaults = [
                'theme_preset' => 'signature',
                'navbar_bg_color' => '#ffffff',
                'topbar_bg_color' => '#241814',
                'navbar_text_color' => '#4b3d37',
                'navbar_auto_text' => 1,
                'theme_accent_color' => '#ff5821',
                'site_font_family' => 'Open Sans',
                'heading_font_family' => 'Poppins',
                'site_font_size' => 16,
                'navbar_font_size' => 14,
            ];
            foreach ($defaults as $column => $value) {
                if (!isset($pengaturan->{$column}) || $pengaturan->{$column} === '') {
                    $updates[$column] = $value;
                }
            }
            if ($updates) {
                $updates['updated_at'] = now();
                DB::table('pengaturans')->where('id', $pengaturan->id)->update($updates);
            }
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('pengaturans')) {
            return;
        }

        Schema::table('pengaturans', function (Blueprint $table) {
            $columns = [
                'theme_preset',
                'navbar_bg_color',
                'topbar_bg_color',
                'navbar_text_color',
                'navbar_auto_text',
                'theme_accent_color',
                'site_font_family',
                'heading_font_family',
                'site_font_size',
                'navbar_font_size',
            ];
            foreach ($columns as $column) {
                if (Schema::hasColumn('pengaturans', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
