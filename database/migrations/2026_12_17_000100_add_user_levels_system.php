<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan kolom level pada tabel users bisa menyimpan slug level dinamis.
        if (Schema::hasColumn('users', 'level')) {
            DB::statement("ALTER TABLE `users` MODIFY `level` VARCHAR(50) NOT NULL DEFAULT 'user'");
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->string('level', 50)->default('user')->after('password');
            });

            if (Schema::hasColumn('users', 'role')) {
                DB::table('users')->where('role', 'admin')->update(['level' => 'admin']);
            }
        }

        if (!Schema::hasTable('levels')) {
            Schema::create('levels', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->string('type', 20)->default('userjurusan'); // admin | userjurusan
                $table->string('department', 10)->nullable(); // tkj | dkv | tp | to
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        $now = now();
        $defaults = [
            [
                'name' => 'Administrator',
                'slug' => 'admin',
                'type' => 'admin',
                'department' => null,
                'description' => 'Akses penuh ke seluruh menu admin dan manajemen user.',
            ],
            [
                'name' => 'User Jurusan TKJ',
                'slug' => 'userjurusan_tkj',
                'type' => 'userjurusan',
                'department' => 'tkj',
                'description' => 'Akses terbatas: hanya mengelola data jurusan TKJ.',
            ],
            [
                'name' => 'User Jurusan DKV',
                'slug' => 'userjurusan_dkv',
                'type' => 'userjurusan',
                'department' => 'dkv',
                'description' => 'Akses terbatas: hanya mengelola data jurusan DKV.',
            ],
            [
                'name' => 'User Jurusan TP',
                'slug' => 'userjurusan_tp',
                'type' => 'userjurusan',
                'department' => 'tp',
                'description' => 'Akses terbatas: hanya mengelola data jurusan TP.',
            ],
            [
                'name' => 'User Jurusan TO',
                'slug' => 'userjurusan_to',
                'type' => 'userjurusan',
                'department' => 'to',
                'description' => 'Akses terbatas: hanya mengelola data jurusan TO.',
            ],
        ];

        foreach ($defaults as $level) {
            DB::table('levels')->updateOrInsert(
                ['slug' => $level['slug']],
                array_merge($level, ['created_at' => $now, 'updated_at' => $now])
            );
        }

        // Perbaiki slug jurusan lama yang sebelumnya semuanya tertulis "tkj"
        // agar hak akses userjurusan (tkj/dkv/tp/to) tepat sasaran.
        $jurusans = DB::table('jurusans')->get();
        foreach ($jurusans as $jurusan) {
            $name = strtolower(trim((string) $jurusan->name));
            $slug = (string) $jurusan->slug;

            if (str_contains($name, 'komputer') || str_contains($name, 'jaringan') || $name === 'tkj') {
                $slug = 'tkj';
            } elseif (str_contains($name, 'dkv') || str_contains($name, 'desain')) {
                $slug = 'dkv';
            } elseif (str_contains($name, 'kendaraan') || str_contains($name, 'otomotif') || str_contains($name, 'tkro')) {
                $slug = 'to';
            } elseif (str_contains($name, 'sepeda motor') || $name === 'tsm') {
                $slug = 'tsm';
            } elseif ($name === 'tp' || str_contains($name, 'tata pakaian') || str_contains($name, 'busana')) {
                $slug = 'tp';
            } elseif ($name === 'br' || str_contains($name, 'bisnis ritel')) {
                $slug = 'br';
            }

            if ($slug !== $jurusan->slug) {
                DB::table('jurusans')->where('id', $jurusan->id)->update([
                    'slug' => $slug,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('levels');

        if (Schema::hasColumn('users', 'level')) {
            DB::table('users')->whereNotIn('level', ['admin', 'user'])->update(['level' => 'user']);
            DB::statement("ALTER TABLE `users` MODIFY `level` ENUM('admin', 'user') NOT NULL DEFAULT 'user'");
        }
    }
};
