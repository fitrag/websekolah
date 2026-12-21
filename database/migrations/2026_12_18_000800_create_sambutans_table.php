<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sambutans')) {
            Schema::create('sambutans', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kepsek', 150);
                $table->string('jabatan', 100)->default('Kepala Sekolah');
                $table->string('nip', 50)->nullable();
                $table->string('judul', 200)->default('Sambutan Kepala Sekolah');
                $table->text('isi');
                $table->string('foto', 200)->nullable();
                $table->enum('status', ['publish', 'pending'])->default('publish');
                $table->timestamps();
            });
        }

        // Isi awal dari data Pengaturan & teks sambutan beranda agar tampilan publik tetap terjaga.
        if (DB::table('sambutans')->count() === 0) {
            $pengaturan = DB::table('pengaturans')->first();
            $defaultIsi = <<<'HTML'
<p>Assalamualaikum Warahmatullahi Wabarakatuh,<br>Selamat datang di website SMKN 1 Seputih Agung.</p>
<p>Sebagai Kepala SMKN 1 Seputih Agung, saya mengucapkan terima kasih atas kunjungan Anda. Sekolah kami berkomitmen untuk menghasilkan generasi terampil dan siap bersaing di dunia kerja. Kami menawarkan berbagai program keahlian yang mengedepankan kombinasi antara teori dan praktik.</p>
<p>Segala puji dan syukur kita panjatkan ke hadirat Allah SWT, Tuhan Yang Maha Esa, karena atas rahmat dan karunia-Nya, website resmi sekolah ini dapat hadir sebagai sarana informasi dan komunikasi yang bermanfaat bagi seluruh warga sekolah dan masyarakat luas.</p>
<p>Website ini merupakan salah satu bentuk komitmen kami dalam menjawab tuntutan kemajuan teknologi informasi yang semakin pesat. Di era digital seperti sekarang ini, keberadaan media daring sangat penting untuk menjembatani berbagai kebutuhan informasi, baik bagi siswa, guru, orang tua, maupun pihak lain yang berkepentingan.</p>
<p>Melalui website ini, kami berharap segala informasi terkait kegiatan belajar mengajar, prestasi siswa, agenda sekolah, hingga data akademik dapat tersampaikan secara cepat, tepat, dan transparan. Selain itu, website ini juga menjadi wadah promosi bagi sekolah dalam menunjukkan potensi dan kualitas yang dimiliki.</p>
<p>Kami menyadari bahwa keberhasilan pengelolaan website sekolah ini tidak lepas dari dukungan semua pihak — mulai dari tim pengelola IT, dewan guru, siswa, hingga orang tua. Oleh karena itu, kami mengajak seluruh warga sekolah untuk bersama-sama menjaga dan memanfaatkan website ini sebaik-baiknya. Akhir kata, semoga kehadiran website ini dapat menjadi langkah awal yang baik menuju transformasi digital di lingkungan sekolah kita tercinta.</p>
<p><strong>Wassalamualaikum Warahmatullahi Wabarakatuh.</strong></p>
HTML;

            DB::table('sambutans')->insert([
                'nama_kepsek' => $pengaturan->nm_kepsek ?? 'Kepala Sekolah',
                'jabatan'     => 'Kepala Sekolah',
                'nip'         => $pengaturan->nip_kepsek ?? null,
                'judul'       => 'Sambutan Kepala Sekolah',
                'isi'         => $defaultIsi,
                'foto'        => $pengaturan->foto_kepsek ?? null,
                'status'      => 'publish',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        // Daftarkan ke menu dinamis & akses level
        if (Schema::hasTable('pages')) {
            DB::table('pages')->updateOrInsert(
                ['key' => 'sambutan'],
                [
                    'label'         => 'Sambutan Kepsek',
                    'group_name'    => 'Pengaturan',
                    'url'           => 'sambutan',
                    'icon'          => 'ti-announcement',
                    'sort_order'    => 51,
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
            DB::table('pages')->where('key', 'sambutan')->delete();
        }
        Schema::dropIfExists('sambutans');
    }
};
