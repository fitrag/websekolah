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
            if (!Schema::hasColumn('pengaturans', 'moto')) {
                $table->text('moto')->nullable()->after('misi');
            }
            if (!Schema::hasColumn('pengaturans', 'video_profil')) {
                $table->string('video_profil')->nullable()->after('moto');
            }
        });

        // Ganti nilai placeholder lama ('sdf') pada visi & misi serta isi moto/video default dari beranda.
        $pengaturan = DB::table('pengaturans')->first();
        if ($pengaturan) {
            $updates = [];

            if (in_array(strtolower(trim((string) $pengaturan->visi)), ['', 'sdf', '-'], true)) {
                $updates['visi'] = 'Terwujudnya Generasi Cerdas, Berakhlak dan Berbudaya serta Berdaya Saing Global menuju Indonesia Emas';
            }

            if (in_array(strtolower(trim((string) $pengaturan->misi)), ['', 'sdf', '-'], true)) {
                $updates['misi'] = <<<'HTML'
<ol type="a">
  <li>Mengembangkan kurikulum sesuai dengan kebutuhan dunia kerja</li>
  <li>Mengimplementasikan Sistem Informasi Manajemen (SIM) sekolah secara maksimal</li>
  <li>Mewujudkan sumber daya manusia yang profesional dan bersertifikat kompetensi, beriman dan bertaqwa kepada Tuhan Yang Maha Esa, berakhlak mulia, berkebinekaan global, gotong royong, mandiri, bernalar kritis dan kreatif</li>
  <li>Mengembangkan pembelajaran berbasis Kewirausahaan (enterpreneurship)</li>
  <li>Meningkatkan kemitraan (Link and Match) dengan dunia kerja baik tingkat lokal dan internasional</li>
  <li>Menciptakan lingkungan belajar yang berdaya kerja, 5R dan 7S</li>
</ol>
HTML;
            }

            if (blank($pengaturan->moto ?? null)) {
                $updates['moto'] = 'MAJU TERUS : | Mutu | Amanah | Jujur | Unggul | – | Tanggung Jawab | Empati | Rasional | Unjuk Kerja | Santun';
            }

            if (blank($pengaturan->video_profil ?? null)) {
                $updates['video_profil'] = 'https://www.youtube.com/watch?v=P19bjxy-PDk';
            }

            if (!empty($updates)) {
                $updates['updated_at'] = now();
                DB::table('pengaturans')->where('id', $pengaturan->id)->update($updates);
            }
        }

        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'sejarah-visi-misi'],
                [
                    'label'         => 'Sejarah, Visi & Misi',
                    'group_name'    => 'Pengaturan',
                    'url'           => 'sejarah-visi-misi',
                    'icon'          => 'ti-book',
                    'sort_order'    => 52,
                    'is_active'     => true,
                    'is_admin_only' => false,
                    'is_system'     => true,
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pages')) {
            DB::table('pages')->where('key', 'sejarah-visi-misi')->delete();
        }

        Schema::table('pengaturans', function (Blueprint $table) {
            if (Schema::hasColumn('pengaturans', 'video_profil')) {
                $table->dropColumn('video_profil');
            }
            if (Schema::hasColumn('pengaturans', 'moto')) {
                $table->dropColumn('moto');
            }
        });
    }
};
