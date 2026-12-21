<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{DashboardController,AuthController,AdminController,CourselController,BeritaController, CategoryController, JurusanController, EventController, PengaturanController, TeksBerjalanController, EskulController, AlumniController, CommentController, ContactController, ContactMessageController, InfoController, KesiswaanController, UserController, LevelController, PageController, ProfileController, MessageController, LockScreenController, SambutanController, ProfilSekolahController, PortofolioController, StrukturOrganisasiController, AkreditasiController, ProdukSiswaController, MouController, HkiKegiatanController, HkiPublicController, JurusanKegiatanController, AgendaController, GaleriFotoController, GaleriVideoController, PengumumanSekolahController, KurikulumItemController, PeraturanAkademikController, MediaSekolahController};

//front
Route::get('/', [DashboardController::class,'index']);
Route::get('beranda', [DashboardController::class,'index']);
Route::get('sejarah', [DashboardController::class,'index']);
Route::get('portofolio', [DashboardController::class,'index']);
Route::get('portofolio/{id}', [DashboardController::class,'show_portofolio'])->name('portofolio.show');
Route::get('contact', [DashboardController::class,'index']);
Route::get('berita', [DashboardController::class,'index']);
Route::get('struktur/organisasi', [DashboardController::class,'struktur_organisasi'])->name('struktur-organisasi');
Route::get('logo', [DashboardController::class,'logo'])->name('logo');
Route::get('akreditasi', [DashboardController::class,'akreditasi'])->name('akreditasi');
Route::get('pengumuman', [DashboardController::class,'pengumuman'])->name('pengumuman');
Route::get('agenda', [DashboardController::class,'agenda'])->name('agenda');
Route::get('galeri_foto', [DashboardController::class,'galeri_foto'])->name('galeri_foto');
Route::get('galeri_video', [DashboardController::class,'galeri_video'])->name('galeri_video');

// front kurikulum & sarpras
Route::get('kalender-pendidikan', [DashboardController::class, 'kurikulum'])->name('kalender-pendidikan')->defaults('kategori', 'kalender');
Route::get('kelas-industri', [DashboardController::class, 'kurikulum'])->name('kelas-industri')->defaults('kategori', 'kelas-industri');
Route::get('lsp', [DashboardController::class, 'kurikulum'])->name('lsp')->defaults('kategori', 'lsp');
Route::get('spektrum-kurikulum', [DashboardController::class, 'kurikulum'])->name('spektrum-kurikulum')->defaults('kategori', 'spektrum');
Route::get('tefa', [DashboardController::class, 'kurikulum'])->name('tefa')->defaults('kategori', 'tefa');


Route::get('cari_berita',[DashboardController::class,'cari_berita']);
Route::get('all_berita',[DashboardController::class,'all_berita']);

Route::get('show/{id}', [DashboardController::class,'show']);
Route::get('showsejarah/{id}', [DashboardController::class,'showsejarah']);
// Route::get('galeri_foto', [DashboardController::class,'galeri_foto']);
Route::get('jurusan/{jurusan:slug}', [DashboardController::class,'jurusan'])->name('jurusan');
Route::get('jurusan-kegiatan/{id}', [DashboardController::class, 'show_jurusan_kegiatan'])->name('jurusan.kegiatan.show');
Route::get('event', [DashboardController::class,'event'])->name('event.index');
Route::get('event/{event:slug}', [DashboardController::class,'show_event'])->name('event.show');

Route::post('contact/store', [ContactController::class, 'store'])->name('contact.store');
Route::post('/komentar/cek-email', [CommentController::class, 'checkEmail'])->name('komentar.check-email');
Route::post('/komentar/{berita}', [CommentController::class, 'store'])->name('komentar.store');
Route::post('/berita/{id}/like', [BeritaController::class, 'like'])->name('berita.like');

Route::get('login', [AuthController::class, 'index'])->name('login');
Route::post('proses_login', [AuthController::class, 'proses_login'])->name('proses_login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// front kesiswaan
Route::get('/eskul', [KesiswaanController::class,'eskul'])->name('eskul');
Route::get('peraturan-akademik', [DashboardController::class, 'peraturan_akademik'])->name('peraturan-akademik');
Route::get('show-eskul/{id}', [KesiswaanController::class,'show_eskul']);
Route::get('prestasi-siswa', [KesiswaanController::class, 'prestasi'])->name('prestasi.siswa');
Route::get('produk-siswa', [KesiswaanController::class, 'produk'])->name('produk.siswa');
Route::get('produk-siswa/{id}', [KesiswaanController::class, 'show_produk'])->name('produk.siswa.show');
Route::get('alumni', [KesiswaanController::class, 'alumni'])->name('alumni.public');
Route::get('alumni/isi/{token}', [KesiswaanController::class, 'alumniForm'])->name('alumni.form');
Route::post('alumni/isi/{token}', [KesiswaanController::class, 'alumniStorePublic'])->name('alumni.form.submit');

// front HKI (Hubungan Kerjasama Industri)
Route::get('hki/mou', [HkiPublicController::class, 'mou'])->name('hki.mou');
Route::get('show-logo-mou/{id}', [HkiPublicController::class, 'showMou'])->name('hki.mou.show');
Route::get('hki/prakerin', [HkiPublicController::class, 'prakerin'])->name('hki.prakerin');
Route::get('hki/kunjungan-industri', [HkiPublicController::class, 'kunjungan'])->name('hki.kunjungan');
Route::get('hki/magang', [HkiPublicController::class, 'magang'])->name('hki.magang');
Route::get('hki/kegiatan/{id}', [HkiPublicController::class, 'showKegiatan'])->name('hki.kegiatan.show');

Route::middleware('auth')->group(function(){
  Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['screen.unlocked', 'page.access']],function(){
    Route::get('home', [AdminController::class, 'index'])->name('home');

    // akun user yang sedang login (semua level)
    Route::get('profil', [ProfileController::class, 'profil'])->name('profil');
    Route::put('profil', [ProfileController::class, 'updateProfil'])->name('profil.update');
    Route::delete('profil/foto', [ProfileController::class, 'hapusFoto'])->name('profil.foto.hapus');
    Route::get('akun', [ProfileController::class, 'akun'])->name('akun');
    Route::put('akun/password', [ProfileController::class, 'updatePassword'])->name('akun.password');
    Route::get('lock', [LockScreenController::class, 'lock'])->name('lock');
    Route::post('unlock', [LockScreenController::class, 'unlock'])->name('unlock');

    // jurusan: admin & userjurusan (pembatasan per jurusan ada di controller)
    Route::get('jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
    Route::get('jurusan/tambah', [JurusanController::class, 'create'])->name('jurusan.tambah');
    Route::post('jurusan/store', [JurusanController::class, 'store'])->name('jurusan.store');
    Route::get('jurusan/{id}/edit', [JurusanController::class, 'edit'])->name('jurusan.edit');
    Route::put('jurusan/{id}/edit', [JurusanController::class, 'update'])->name('jurusan.update');
    Route::put('jurusan/{id}/status', [JurusanController::class, 'toggleStatus'])->name('jurusan.status');
    Route::delete('jurusan/{jurusan:slug}', [JurusanController::class, 'destroy'])->name('jurusan.destroy');

    Route::middleware('permission:jurusan-kegiatan')->group(function () {
      Route::get('jurusan-kegiatan', [JurusanKegiatanController::class, 'index'])->name('jurusan-kegiatan.index');
      Route::get('jurusan-kegiatan/tambah', [JurusanKegiatanController::class, 'create'])->name('jurusan-kegiatan.tambah');
      Route::post('jurusan-kegiatan/store', [JurusanKegiatanController::class, 'store'])->name('jurusan-kegiatan.store');
      Route::get('jurusan-kegiatan/{id}/edit', [JurusanKegiatanController::class, 'edit'])->name('jurusan-kegiatan.edit');
      Route::put('jurusan-kegiatan/{id}/edit', [JurusanKegiatanController::class, 'update'])->name('jurusan-kegiatan.update');
      Route::put('jurusan-kegiatan/{id}/status', [JurusanKegiatanController::class, 'toggleStatus'])->name('jurusan-kegiatan.status');
      Route::delete('jurusan-kegiatan/{id}', [JurusanKegiatanController::class, 'destroy'])->name('jurusan-kegiatan.destroy');
    });


    // Halaman yang aksesnya dapat diatur per level (lihat Level::PERMISSIONS)
    Route::middleware('permission:slider')->group(function () {
      Route::get('coursels', [CourselController::class, 'index'])->name('coursels');
      Route::get('coursel/{id}/edit',[CourselController::class, 'edit']);
      Route::get('admin/coursels/tambah',[CourselController::class, 'create'])->name('coursels.tambah');
      Route::post('admin/coursels/store', [CourselController::class, 'store']);
      Route::put('admin/coursel/{id}/edit', [CourselController::class, 'update'])->name('admin.coursel.update');
      Route::delete('admin/coursel/{coursel}', [CourselController::class, 'destroy']);
    });

    Route::middleware('permission:event')->group(function () {
      Route::get('event', [EventController::class, 'index'])->name('event.index');
      Route::get('event/{id}/edit', [EventController::class, 'edit'])->name('event.edit');
      Route::get('event/tambah', [EventController::class, 'create'])->name('event.tambah');
      Route::post('event/store', [EventController::class, 'store'])->name('event.store');
      Route::put('event/{id}/edit', [EventController::class, 'update'])->name('event.update');
      Route::put('event/{id}/status', [EventController::class, 'toggleStatus'])->name('event.status');
      Route::delete('event/{event:slug}', [EventController::class, 'destroy'])->name('event.destroy');
    });

    Route::middleware('permission:pengaturan')->group(function () {
      Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
      Route::put('pengaturan/update', [PengaturanController::class, 'update'])->name('pengaturan.update');
      Route::put('pengaturan/tampilan', [PengaturanController::class, 'updateTampilan'])->name('pengaturan.tampilan.update');
    });

    Route::middleware('permission:teks-berjalan')->group(function () {
      Route::get('teks-berjalan', [TeksBerjalanController::class, 'index'])->name('teks-berjalan.index');
      Route::get('teks-berjalan/tambah', [TeksBerjalanController::class, 'create'])->name('teks-berjalan.tambah');
      Route::post('teks-berjalan/store', [TeksBerjalanController::class, 'store'])->name('teks-berjalan.store');
      Route::get('teks-berjalan/{id}/edit', [TeksBerjalanController::class, 'edit'])->name('teks-berjalan.edit');
      Route::put('teks-berjalan/{id}/edit', [TeksBerjalanController::class, 'update'])->name('teks-berjalan.update');
      Route::put('teks-berjalan/{id}/status', [TeksBerjalanController::class, 'toggleStatus'])->name('teks-berjalan.status');
      Route::delete('teks-berjalan/{id}', [TeksBerjalanController::class, 'destroy'])->name('teks-berjalan.destroy');
    });

    Route::middleware('permission:sejarah-visi-misi')->group(function () {
      Route::get('sejarah-visi-misi', [ProfilSekolahController::class, 'index'])->name('sejarah-visi-misi.index');
      Route::put('sejarah-visi-misi', [ProfilSekolahController::class, 'update'])->name('sejarah-visi-misi.update');
    });

    Route::middleware('permission:sambutan')->group(function () {
      Route::get('sambutan', [SambutanController::class, 'index'])->name('sambutan.index');
      Route::get('sambutan/tambah', [SambutanController::class, 'create'])->name('sambutan.tambah');
      Route::post('sambutan/store', [SambutanController::class, 'store'])->name('sambutan.store');
      Route::get('sambutan/{id}/edit', [SambutanController::class, 'edit'])->name('sambutan.edit');
      Route::put('sambutan/{id}/edit', [SambutanController::class, 'update'])->name('sambutan.update');
      Route::put('sambutan/{id}/status', [SambutanController::class, 'toggleStatus'])->name('sambutan.status');
      Route::delete('sambutan/{id}', [SambutanController::class, 'destroy'])->name('sambutan.destroy');
    });

    Route::middleware('permission:eskul')->group(function () {
      Route::get('eskul', [EskulController::class, 'index'])->name('eskul.index');
      Route::get('eskul/{id}/edit', [EskulController::class, 'edit'])->name('eskul.edit');
      Route::get('eskul/tambah', [EskulController::class, 'create'])->name('eskul.tambah');
      Route::post('eskul/store', [EskulController::class, 'store'])->name('eskul.store');
      Route::put('eskul/{id}/edit', [EskulController::class, 'update'])->name('eskul.update');
      Route::delete('eskul/{eskul:id}', [EskulController::class, 'destroy'])->name('eskul.destroy');
    });

    Route::middleware('permission:alumni')->group(function () {
      Route::get('alumni', [AlumniController::class, 'index'])->name('alumni.index');
      Route::get('alumni/tambah', [AlumniController::class, 'create'])->name('alumni.tambah');
      Route::post('alumni/store', [AlumniController::class, 'store'])->name('alumni.store');
      Route::post('alumni/reset-link', [AlumniController::class, 'resetLink'])->name('alumni.reset-link');
      Route::get('alumni/{id}/edit', [AlumniController::class, 'edit'])->name('alumni.edit');
      Route::put('alumni/{id}/edit', [AlumniController::class, 'update'])->name('alumni.update');
      Route::put('alumni/{id}/status', [AlumniController::class, 'toggleStatus'])->name('alumni.status');
      Route::delete('alumni/{alumni:id}', [AlumniController::class, 'destroy'])->name('alumni.destroy');
    });

    Route::middleware('permission:berita')->group(function () {
      Route::resource('berita', BeritaController::class);
      Route::get('publish/{id}', [BeritaController::class, 'update_publish']);
    });

    Route::middleware('permission:info')->group(function () {
      Route::resource('info', InfoController::class);
      Route::put('/data/{id}/update-status', [InfoController::class, 'updateStatus'])->name('data.updateStatus');
    });

    Route::middleware('permission:pesan')->group(function () {
      Route::get('pesan', [MessageController::class, 'index'])->name('pesan.index');
      Route::post('pesan/baca-semua', [MessageController::class, 'markAllRead'])->name('pesan.read-all');
      Route::delete('pesan/bulk-hapus', [MessageController::class, 'bulkDestroy'])->name('pesan.bulk-destroy');
      Route::get('pesan/{id}', [MessageController::class, 'show'])->name('pesan.show');
      Route::post('pesan/{id}/balas', [MessageController::class, 'reply'])->name('pesan.reply');
      Route::put('pesan/{id}/status', [MessageController::class, 'toggleRead'])->name('pesan.toggle');
      Route::delete('pesan/{id}', [MessageController::class, 'destroy'])->name('pesan.destroy');
    });

    Route::middleware('permission:pesan-kontak')->group(function () {
      Route::get('pesan-kontak', [ContactMessageController::class, 'index'])->name('pesan-kontak.index');
      Route::post('pesan-kontak/baca-semua', [ContactMessageController::class, 'markAllRead'])->name('pesan-kontak.read-all');
      Route::delete('pesan-kontak/bulk-hapus', [ContactMessageController::class, 'bulkDestroy'])->name('pesan-kontak.bulk-destroy');
      Route::get('pesan-kontak/{id}', [ContactMessageController::class, 'show'])->name('pesan-kontak.show');
      Route::put('pesan-kontak/{id}/status', [ContactMessageController::class, 'toggleRead'])->name('pesan-kontak.toggle');
      Route::delete('pesan-kontak/{id}', [ContactMessageController::class, 'destroy'])->name('pesan-kontak.destroy');
    });

    Route::middleware('permission:kategori')->group(function () {
      Route::resource('kategori', CategoryController::class);
    });

    Route::middleware('permission:agenda-sekolah')->group(function () {
      Route::get('agenda-sekolah', [AgendaController::class, 'index'])->name('agenda-sekolah.index');
      Route::get('agenda-sekolah/tambah', [AgendaController::class, 'create'])->name('agenda-sekolah.tambah');
      Route::post('agenda-sekolah/store', [AgendaController::class, 'store'])->name('agenda-sekolah.store');
      Route::get('agenda-sekolah/{id}/edit', [AgendaController::class, 'edit'])->name('agenda-sekolah.edit');
      Route::put('agenda-sekolah/{id}/edit', [AgendaController::class, 'update'])->name('agenda-sekolah.update');
      Route::put('agenda-sekolah/{id}/status', [AgendaController::class, 'toggleStatus'])->name('agenda-sekolah.status');
      Route::delete('agenda-sekolah/{id}', [AgendaController::class, 'destroy'])->name('agenda-sekolah.destroy');
    });

    Route::middleware('permission:galeri-foto')->group(function () {
      Route::get('galeri-foto', [GaleriFotoController::class, 'index'])->name('galeri-foto.index');
      Route::get('galeri-foto/tambah', [GaleriFotoController::class, 'create'])->name('galeri-foto.tambah');
      Route::post('galeri-foto/store', [GaleriFotoController::class, 'store'])->name('galeri-foto.store');
      Route::get('galeri-foto/{id}/edit', [GaleriFotoController::class, 'edit'])->name('galeri-foto.edit');
      Route::put('galeri-foto/{id}/edit', [GaleriFotoController::class, 'update'])->name('galeri-foto.update');
      Route::put('galeri-foto/{id}/status', [GaleriFotoController::class, 'toggleStatus'])->name('galeri-foto.status');
      Route::delete('galeri-foto/{id}', [GaleriFotoController::class, 'destroy'])->name('galeri-foto.destroy');
    });

    Route::middleware('permission:galeri-video')->group(function () {
      Route::get('galeri-video', [GaleriVideoController::class, 'index'])->name('galeri-video.index');
      Route::get('galeri-video/tambah', [GaleriVideoController::class, 'create'])->name('galeri-video.tambah');
      Route::post('galeri-video/store', [GaleriVideoController::class, 'store'])->name('galeri-video.store');
      Route::get('galeri-video/{id}/edit', [GaleriVideoController::class, 'edit'])->name('galeri-video.edit');
      Route::put('galeri-video/{id}/edit', [GaleriVideoController::class, 'update'])->name('galeri-video.update');
      Route::put('galeri-video/{id}/status', [GaleriVideoController::class, 'toggleStatus'])->name('galeri-video.status');
      Route::delete('galeri-video/{id}', [GaleriVideoController::class, 'destroy'])->name('galeri-video.destroy');
    });

    Route::middleware('permission:pengumuman-sekolah')->group(function () {
      Route::get('pengumuman-sekolah', [PengumumanSekolahController::class, 'index'])->name('pengumuman-sekolah.index');
      Route::get('pengumuman-sekolah/tambah', [PengumumanSekolahController::class, 'create'])->name('pengumuman-sekolah.tambah');
      Route::post('pengumuman-sekolah/store', [PengumumanSekolahController::class, 'store'])->name('pengumuman-sekolah.store');
      Route::get('pengumuman-sekolah/{id}/edit', [PengumumanSekolahController::class, 'edit'])->name('pengumuman-sekolah.edit');
      Route::put('pengumuman-sekolah/{id}/edit', [PengumumanSekolahController::class, 'update'])->name('pengumuman-sekolah.update');
      Route::put('pengumuman-sekolah/{id}/status', [PengumumanSekolahController::class, 'toggleStatus'])->name('pengumuman-sekolah.status');
      Route::delete('pengumuman-sekolah/{id}', [PengumumanSekolahController::class, 'destroy'])->name('pengumuman-sekolah.destroy');
    });

    // Kurikulum & Sarpras
    Route::middleware('permission:kalender')->group(function () {
      Route::get('kalender-pendidikan', [KurikulumItemController::class, 'index'])->name('kalender-pendidikan.index')->defaults('kategori', 'kalender');
      Route::get('kalender-pendidikan/tambah', [KurikulumItemController::class, 'create'])->name('kalender-pendidikan.tambah')->defaults('kategori', 'kalender');
      Route::post('kalender-pendidikan/store', [KurikulumItemController::class, 'store'])->name('kalender-pendidikan.store')->defaults('kategori', 'kalender');
      Route::get('kalender-pendidikan/{id}/edit', [KurikulumItemController::class, 'edit'])->name('kalender-pendidikan.edit')->defaults('kategori', 'kalender');
      Route::put('kalender-pendidikan/{id}/edit', [KurikulumItemController::class, 'update'])->name('kalender-pendidikan.update')->defaults('kategori', 'kalender');
      Route::put('kalender-pendidikan/{id}/status', [KurikulumItemController::class, 'toggleStatus'])->name('kalender-pendidikan.status')->defaults('kategori', 'kalender');
      Route::delete('kalender-pendidikan/{id}', [KurikulumItemController::class, 'destroy'])->name('kalender-pendidikan.destroy')->defaults('kategori', 'kalender');
    });

    Route::middleware('permission:kelas-industri')->group(function () {
      Route::get('kelas-industri', [KurikulumItemController::class, 'index'])->name('kelas-industri.index')->defaults('kategori', 'kelas-industri');
      Route::get('kelas-industri/tambah', [KurikulumItemController::class, 'create'])->name('kelas-industri.tambah')->defaults('kategori', 'kelas-industri');
      Route::post('kelas-industri/store', [KurikulumItemController::class, 'store'])->name('kelas-industri.store')->defaults('kategori', 'kelas-industri');
      Route::get('kelas-industri/{id}/edit', [KurikulumItemController::class, 'edit'])->name('kelas-industri.edit')->defaults('kategori', 'kelas-industri');
      Route::put('kelas-industri/{id}/edit', [KurikulumItemController::class, 'update'])->name('kelas-industri.update')->defaults('kategori', 'kelas-industri');
      Route::put('kelas-industri/{id}/status', [KurikulumItemController::class, 'toggleStatus'])->name('kelas-industri.status')->defaults('kategori', 'kelas-industri');
      Route::delete('kelas-industri/{id}', [KurikulumItemController::class, 'destroy'])->name('kelas-industri.destroy')->defaults('kategori', 'kelas-industri');
    });

    Route::middleware('permission:lsp')->group(function () {
      Route::get('lsp', [KurikulumItemController::class, 'index'])->name('lsp.index')->defaults('kategori', 'lsp');
      Route::get('lsp/tambah', [KurikulumItemController::class, 'create'])->name('lsp.tambah')->defaults('kategori', 'lsp');
      Route::post('lsp/store', [KurikulumItemController::class, 'store'])->name('lsp.store')->defaults('kategori', 'lsp');
      Route::get('lsp/{id}/edit', [KurikulumItemController::class, 'edit'])->name('lsp.edit')->defaults('kategori', 'lsp');
      Route::put('lsp/{id}/edit', [KurikulumItemController::class, 'update'])->name('lsp.update')->defaults('kategori', 'lsp');
      Route::put('lsp/{id}/status', [KurikulumItemController::class, 'toggleStatus'])->name('lsp.status')->defaults('kategori', 'lsp');
      Route::delete('lsp/{id}', [KurikulumItemController::class, 'destroy'])->name('lsp.destroy')->defaults('kategori', 'lsp');
    });

    Route::middleware('permission:spektrum')->group(function () {
      Route::get('spektrum-kurikulum', [KurikulumItemController::class, 'index'])->name('spektrum-kurikulum.index')->defaults('kategori', 'spektrum');
      Route::get('spektrum-kurikulum/tambah', [KurikulumItemController::class, 'create'])->name('spektrum-kurikulum.tambah')->defaults('kategori', 'spektrum');
      Route::post('spektrum-kurikulum/store', [KurikulumItemController::class, 'store'])->name('spektrum-kurikulum.store')->defaults('kategori', 'spektrum');
      Route::get('spektrum-kurikulum/{id}/edit', [KurikulumItemController::class, 'edit'])->name('spektrum-kurikulum.edit')->defaults('kategori', 'spektrum');
      Route::put('spektrum-kurikulum/{id}/edit', [KurikulumItemController::class, 'update'])->name('spektrum-kurikulum.update')->defaults('kategori', 'spektrum');
      Route::put('spektrum-kurikulum/{id}/status', [KurikulumItemController::class, 'toggleStatus'])->name('spektrum-kurikulum.status')->defaults('kategori', 'spektrum');
      Route::delete('spektrum-kurikulum/{id}', [KurikulumItemController::class, 'destroy'])->name('spektrum-kurikulum.destroy')->defaults('kategori', 'spektrum');
    });

    Route::middleware('permission:tefa')->group(function () {
      Route::get('tefa', [KurikulumItemController::class, 'index'])->name('tefa.index')->defaults('kategori', 'tefa');
      Route::get('tefa/tambah', [KurikulumItemController::class, 'create'])->name('tefa.tambah')->defaults('kategori', 'tefa');
      Route::post('tefa/store', [KurikulumItemController::class, 'store'])->name('tefa.store')->defaults('kategori', 'tefa');
      Route::get('tefa/{id}/edit', [KurikulumItemController::class, 'edit'])->name('tefa.edit')->defaults('kategori', 'tefa');
      Route::put('tefa/{id}/edit', [KurikulumItemController::class, 'update'])->name('tefa.update')->defaults('kategori', 'tefa');
      Route::put('tefa/{id}/status', [KurikulumItemController::class, 'toggleStatus'])->name('tefa.status')->defaults('kategori', 'tefa');
      Route::delete('tefa/{id}', [KurikulumItemController::class, 'destroy'])->name('tefa.destroy')->defaults('kategori', 'tefa');
    });

    Route::middleware('permission:peraturan-akademik')->group(function () {
      Route::get('peraturan-akademik', [PeraturanAkademikController::class, 'index'])->name('peraturan-akademik.index');
      Route::get('peraturan-akademik/tambah', [PeraturanAkademikController::class, 'create'])->name('peraturan-akademik.tambah');
      Route::post('peraturan-akademik/store', [PeraturanAkademikController::class, 'store'])->name('peraturan-akademik.store');
      Route::get('peraturan-akademik/{id}/edit', [PeraturanAkademikController::class, 'edit'])->name('peraturan-akademik.edit');
      Route::put('peraturan-akademik/{id}/edit', [PeraturanAkademikController::class, 'update'])->name('peraturan-akademik.update');
      Route::put('peraturan-akademik/{id}/status', [PeraturanAkademikController::class, 'toggleStatus'])->name('peraturan-akademik.status');
      Route::delete('peraturan-akademik/{id}', [PeraturanAkademikController::class, 'destroy'])->name('peraturan-akademik.destroy');
    });

    // Media Sekolah (Footer): Majalah Sekolah & Brosur
    Route::middleware('permission:majalah-sekolah')->group(function () {
      Route::get('majalah-sekolah', [MediaSekolahController::class, 'index'])->name('majalah-sekolah.index')->defaults('kategori', 'majalah');
      Route::get('majalah-sekolah/tambah', [MediaSekolahController::class, 'create'])->name('majalah-sekolah.tambah')->defaults('kategori', 'majalah');
      Route::post('majalah-sekolah/store', [MediaSekolahController::class, 'store'])->name('majalah-sekolah.store')->defaults('kategori', 'majalah');
      Route::get('majalah-sekolah/{id}/edit', [MediaSekolahController::class, 'edit'])->name('majalah-sekolah.edit')->defaults('kategori', 'majalah');
      Route::put('majalah-sekolah/{id}/edit', [MediaSekolahController::class, 'update'])->name('majalah-sekolah.update')->defaults('kategori', 'majalah');
      Route::put('majalah-sekolah/{id}/status', [MediaSekolahController::class, 'toggleStatus'])->name('majalah-sekolah.status')->defaults('kategori', 'majalah');
      Route::delete('majalah-sekolah/{id}', [MediaSekolahController::class, 'destroy'])->name('majalah-sekolah.destroy')->defaults('kategori', 'majalah');
    });

    Route::middleware('permission:brosur')->group(function () {
      Route::get('brosur', [MediaSekolahController::class, 'index'])->name('brosur.index')->defaults('kategori', 'brosur');
      Route::get('brosur/tambah', [MediaSekolahController::class, 'create'])->name('brosur.tambah')->defaults('kategori', 'brosur');
      Route::post('brosur/store', [MediaSekolahController::class, 'store'])->name('brosur.store')->defaults('kategori', 'brosur');
      Route::get('brosur/{id}/edit', [MediaSekolahController::class, 'edit'])->name('brosur.edit')->defaults('kategori', 'brosur');
      Route::put('brosur/{id}/edit', [MediaSekolahController::class, 'update'])->name('brosur.update')->defaults('kategori', 'brosur');
      Route::put('brosur/{id}/status', [MediaSekolahController::class, 'toggleStatus'])->name('brosur.status')->defaults('kategori', 'brosur');
      Route::delete('brosur/{id}', [MediaSekolahController::class, 'destroy'])->name('brosur.destroy')->defaults('kategori', 'brosur');
    });

    Route::middleware('permission:mou-kerjasama')->group(function () {
      Route::get('mou-kerjasama', [MouController::class, 'index'])->name('mou-kerjasama.index');
      Route::get('mou-kerjasama/tambah', [MouController::class, 'create'])->name('mou-kerjasama.tambah');
      Route::post('mou-kerjasama/store', [MouController::class, 'store'])->name('mou-kerjasama.store');
      Route::get('mou-kerjasama/{id}/edit', [MouController::class, 'edit'])->name('mou-kerjasama.edit');
      Route::put('mou-kerjasama/{id}/edit', [MouController::class, 'update'])->name('mou-kerjasama.update');
      Route::put('mou-kerjasama/{id}/status', [MouController::class, 'toggleStatus'])->name('mou-kerjasama.status');
      Route::delete('mou-kerjasama/{id}', [MouController::class, 'destroy'])->name('mou-kerjasama.destroy');
    });

    Route::middleware('permission:hki-kegiatan')->group(function () {
      Route::get('hki-kegiatan', [HkiKegiatanController::class, 'index'])->name('hki-kegiatan.index');
      Route::get('hki-kegiatan/tambah', [HkiKegiatanController::class, 'create'])->name('hki-kegiatan.tambah');
      Route::post('hki-kegiatan/store', [HkiKegiatanController::class, 'store'])->name('hki-kegiatan.store');
      Route::get('hki-kegiatan/{id}/edit', [HkiKegiatanController::class, 'edit'])->name('hki-kegiatan.edit');
      Route::put('hki-kegiatan/{id}/edit', [HkiKegiatanController::class, 'update'])->name('hki-kegiatan.update');
      Route::put('hki-kegiatan/{id}/status', [HkiKegiatanController::class, 'toggleStatus'])->name('hki-kegiatan.status');
      Route::delete('hki-kegiatan/{id}', [HkiKegiatanController::class, 'destroy'])->name('hki-kegiatan.destroy');
    });

    Route::middleware('permission:produk-siswa')->group(function () {
      Route::get('produk-siswa', [ProdukSiswaController::class, 'index'])->name('produk-siswa.index');
      Route::get('produk-siswa/tambah', [ProdukSiswaController::class, 'create'])->name('produk-siswa.tambah');
      Route::post('produk-siswa/store', [ProdukSiswaController::class, 'store'])->name('produk-siswa.store');
      Route::get('produk-siswa/{id}/edit', [ProdukSiswaController::class, 'edit'])->name('produk-siswa.edit');
      Route::put('produk-siswa/{id}/edit', [ProdukSiswaController::class, 'update'])->name('produk-siswa.update');
      Route::put('produk-siswa/{id}/status', [ProdukSiswaController::class, 'toggleStatus'])->name('produk-siswa.status');
      Route::delete('produk-siswa/{id}', [ProdukSiswaController::class, 'destroy'])->name('produk-siswa.destroy');
    });

    Route::middleware('permission:akreditasi')->group(function () {
      Route::get('akreditasi', [AkreditasiController::class, 'index'])->name('akreditasi.index');
      Route::get('akreditasi/tambah', [AkreditasiController::class, 'create'])->name('akreditasi.tambah');
      Route::post('akreditasi/store', [AkreditasiController::class, 'store'])->name('akreditasi.store');
      Route::get('akreditasi/{id}/edit', [AkreditasiController::class, 'edit'])->name('akreditasi.edit');
      Route::put('akreditasi/{id}/edit', [AkreditasiController::class, 'update'])->name('akreditasi.update');
      Route::put('akreditasi/{id}/status', [AkreditasiController::class, 'toggleStatus'])->name('akreditasi.status');
      Route::delete('akreditasi/{id}', [AkreditasiController::class, 'destroy'])->name('akreditasi.destroy');
    });

    Route::middleware('permission:struktur-organisasi')->group(function () {
      Route::get('struktur-organisasi', [StrukturOrganisasiController::class, 'index'])->name('struktur-organisasi.index');
      Route::get('struktur-organisasi/tambah', [StrukturOrganisasiController::class, 'create'])->name('struktur-organisasi.tambah');
      Route::post('struktur-organisasi/store', [StrukturOrganisasiController::class, 'store'])->name('struktur-organisasi.store');
      Route::get('struktur-organisasi/{id}/edit', [StrukturOrganisasiController::class, 'edit'])->name('struktur-organisasi.edit');
      Route::put('struktur-organisasi/{id}/edit', [StrukturOrganisasiController::class, 'update'])->name('struktur-organisasi.update');
      Route::put('struktur-organisasi/{id}/status', [StrukturOrganisasiController::class, 'toggleStatus'])->name('struktur-organisasi.status');
      Route::delete('struktur-organisasi/{id}', [StrukturOrganisasiController::class, 'destroy'])->name('struktur-organisasi.destroy');
    });

    Route::middleware('permission:portofolio')->group(function () {
      Route::get('portofolio', [PortofolioController::class, 'index'])->name('portofolio.index');
      Route::get('portofolio/tambah', [PortofolioController::class, 'create'])->name('portofolio.tambah');
      Route::post('portofolio/store', [PortofolioController::class, 'store'])->name('portofolio.store');
      Route::get('portofolio/{id}/edit', [PortofolioController::class, 'edit'])->name('portofolio.edit');
      Route::put('portofolio/{id}/edit', [PortofolioController::class, 'update'])->name('portofolio.update');
      Route::put('portofolio/{id}/status', [PortofolioController::class, 'toggleStatus'])->name('portofolio.status');
      Route::delete('portofolio/{id}', [PortofolioController::class, 'destroy'])->name('portofolio.destroy');
    });

    // Khusus Administrator
    Route::middleware('admin.only')->group(function () {
      // manajemen user & level akses
      Route::get('user', [UserController::class, 'index'])->name('user.index');
      Route::get('user/tambah', [UserController::class, 'create'])->name('user.create');
      Route::post('user/store', [UserController::class, 'store'])->name('user.store');
      Route::get('user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
      Route::put('user/{id}/edit', [UserController::class, 'update'])->name('user.update');
      Route::delete('user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

      Route::get('level', [LevelController::class, 'index'])->name('level.index');
      Route::get('level/tambah', [LevelController::class, 'create'])->name('level.create');
      Route::post('level/store', [LevelController::class, 'store'])->name('level.store');
      Route::get('level/{id}/edit', [LevelController::class, 'edit'])->name('level.edit');
      Route::put('level/{id}/edit', [LevelController::class, 'update'])->name('level.update');
      Route::delete('level/{id}', [LevelController::class, 'destroy'])->name('level.destroy');

      // halaman akses (menu & izin dinamis)
      Route::get('halaman', [PageController::class, 'index'])->name('halaman.index');
      Route::get('halaman/tambah', [PageController::class, 'create'])->name('halaman.create');
      Route::post('halaman/store', [PageController::class, 'store'])->name('halaman.store');
      Route::get('halaman/{id}/edit', [PageController::class, 'edit'])->name('halaman.edit');
      Route::put('halaman/{id}/edit', [PageController::class, 'update'])->name('halaman.update');
      Route::delete('halaman/{id}', [PageController::class, 'destroy'])->name('halaman.destroy');
    });
  });
});
