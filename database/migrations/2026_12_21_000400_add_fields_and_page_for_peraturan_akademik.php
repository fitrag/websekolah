<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('peraturan_akademiks')) {
            if (!Schema::hasColumn('peraturan_akademiks', 'urutan')) {
                Schema::table('peraturan_akademiks', function (Blueprint $table) {
                    $table->unsignedInteger('urutan')->default(0)->after('ket');
                });
            }
            if (!Schema::hasColumn('peraturan_akademiks', 'status')) {
                Schema::table('peraturan_akademiks', function (Blueprint $table) {
                    $table->enum('status', ['publish', 'pending'])->default('publish')->after('urutan');
                });
            }
        }

        if (Schema::hasTable('pages')) {
            $now = now();
            $exists = DB::table('pages')->where('key', 'peraturan-akademik')->exists();
            $data = [
                'label'         => 'Peraturan Akademik',
                'group_name'    => 'Kesiswaan',
                'url'           => 'peraturan-akademik',
                'icon'          => 'ti-clipboard',
                'sort_order'    => 33,
                'is_active'     => true,
                'is_admin_only' => false,
                'updated_at'    => $now,
            ];

            if ($exists) {
                DB::table('pages')->where('key', 'peraturan-akademik')->update($data);
            } else {
                DB::table('pages')->insert(array_merge($data, [
                    'key'        => 'peraturan-akademik',
                    'is_system'  => true,
                    'created_at' => $now,
                ]));
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->where('key', 'peraturan-akademik')->delete();
        }

        if (Schema::hasTable('peraturan_akademiks')) {
            if (Schema::hasColumn('peraturan_akademiks', 'status')) {
                Schema::table('peraturan_akademiks', function (Blueprint $table) {
                    $table->dropColumn('status');
                });
            }
            if (Schema::hasColumn('peraturan_akademiks', 'urutan')) {
                Schema::table('peraturan_akademiks', function (Blueprint $table) {
                    $table->dropColumn('urutan');
                });
            }
        }
    }
};
