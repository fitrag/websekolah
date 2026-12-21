@extends('components.layouts.app')
@section('title', 'Isi Data Alumni')
@section('content')

<section id="alumni-form-page" class="contact">
    <div class="hero-berita" style="background-image: url('{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}'); height: 190px;">
        <div class="overlay-berita">
            <div class="container">
                <br>
                <h1>Formulir Data Alumni</h1>
                <br>
                <nav class="mb-6 mt-4" aria-label="Breadcrumb">
                    <a href="{{ url('beranda') }}">Beranda</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('alumni.public') }}">Alumni</a>
                    <span class="mx-2">/</span>
                    <span>Isi Data Alumni</span>
                </nav>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="af-card">
                    <div class="af-head">
                        <div class="af-head-icon"><i class="bx bxs-graduation"></i></div>
                        <div>
                            <h2 class="af-title mb-1">Pendataan Alumni {{ $pengaturan->nama_sekolah ?? 'SMKN 1 Seputih Agung' }}</h2>
                            <p class="af-sub mb-0">
                                Silakan lengkapi data diri dan pesan kesan Anda selama menempuh pendidikan di sekolah. Data yang dikirim akan diverifikasi admin sebelum ditampilkan.
                            </p>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                            <i class="bx bx-check-circle" style="font-size: 22px;"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger mb-4">
                            <strong>Mohon periksa kembali isian berikut:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('alumni.form.submit', ['token' => $token]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-4 text-center">
                                <label class="form-label fw-bold d-block mb-2">Foto Profil <small class="text-muted fw-normal">(opsional)</small></label>
                                <div class="af-photo-wrap" id="afDrop">
                                    <input type="file" name="foto" id="afFotoInput" class="af-photo-input" accept="image/jpeg,image/png,image/webp">
                                    <div class="af-photo-empty">
                                        <i class="bx bx-camera"></i>
                                        <b>Pilih Foto</b>
                                        <small>Min. 200×200 px</small>
                                    </div>
                                    <img id="afPreviewImg" src="" alt="Preview Foto" style="display:none;">
                                </div>
                                <div id="afPhotoInfo" class="small text-muted mt-2">JPG, PNG, WEBP &bull; maks 5 MB</div>
                                <button type="button" id="afResetBtn" class="btn btn-sm btn-outline-danger mt-2" style="display:none;">Hapus Pilihan</button>
                            </div>

                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-7 mb-3">
                                        <label for="af_nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" id="af_nama" name="nama" class="form-control" maxlength="100" required
                                               placeholder="Nama lengkap sesuai ijazah" value="{{ old('nama') }}">
                                    </div>
                                    <div class="col-md-5 mb-3">
                                        <label for="af_jurusan" class="form-label fw-semibold">Jurusan</label>
                                        <select id="af_jurusan" name="jurusan_id" class="form-select form-control">
                                            <option value="">-- Pilih Jurusan --</option>
                                            @foreach ($jurusans as $jur)
                                                <option value="{{ $jur->id }}" {{ (string) old('jurusan_id') === (string) $jur->id ? 'selected' : '' }}>
                                                    {{ $jur->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="af_angkatan" class="form-label fw-semibold">Tahun Lulus / Angkatan <span class="text-danger">*</span></label>
                                        <input type="text" id="af_angkatan" name="angkatan" class="form-control" maxlength="8" required
                                               placeholder="contoh: 2024" value="{{ old('angkatan') }}">
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <label for="af_kerja" class="form-label fw-semibold">Status Saat Ini <span class="text-danger">*</span></label>
                                        <input type="text" id="af_kerja" name="status_kerja" class="form-control" maxlength="255" required
                                               placeholder="contoh: Karyawan Swasta / Kuliah / Wirausaha" value="{{ old('status_kerja') }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-7 mb-3">
                                        <label for="af_instansi" class="form-label fw-semibold">Nama Perusahaan / Kampus / Usaha</label>
                                        <input type="text" id="af_instansi" name="instansi" class="form-control" maxlength="150"
                                               placeholder="contoh: PT Astra Honda / Unila" value="{{ old('instansi') }}">
                                    </div>
                                    <div class="col-md-5 mb-3">
                                        <label for="af_hp" class="form-label fw-semibold">No. WhatsApp / HP</label>
                                        <input type="text" id="af_hp" name="no_hp" class="form-control" maxlength="30"
                                               placeholder="0812... (privat untuk admin)" value="{{ old('no_hp') }}">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="af_pesan" class="form-label fw-semibold">Kesan &amp; Pesan untuk Sekolah <span class="text-danger">*</span></label>
                                    <textarea id="af_pesan" name="pesan" class="form-control" rows="4" maxlength="255" required
                                              placeholder="Tuliskan pengalaman berkesan atau motivasi untuk adik tingkat...">{{ old('pesan') }}</textarea>
                                    <div class="small text-muted text-end mt-1"><span id="afPesanCount">0</span> / 255 karakter</div>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <a href="{{ route('alumni.public') }}" class="btn btn-outline-secondary">
                                        <i class="bx bx-arrow-back"></i> Lihat Halaman Alumni
                                    </a>
                                    <button type="submit" class="btn btn-orange px-4 fw-bold">
                                        <i class="bx bx-send"></i> Kirim Data Alumni
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('css')
<style>
    .af-card {
        background: #fff;
        border: 1px solid var(--site-border-soft, #f0e4dc);
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 12px 32px rgba(60, 35, 20, 0.07);
    }

    .af-head {
        display: flex;
        align-items: center;
        gap: 16px;
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #f1f5f9;
    }

    .af-head-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: linear-gradient(145deg, var(--site-accent-light, #ff7a33), var(--site-accent-dark, #e64d12));
        color: var(--site-accent-contrast, #fff);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        flex-shrink: 0;
    }

    .af-title {
        font-size: 20px;
        font-weight: 700;
        color: #1f2937;
    }

    .af-sub {
        font-size: 13.5px;
        color: #6b7280;
        line-height: 1.5;
    }

    .af-photo-wrap {
        position: relative;
        width: 175px;
        height: 175px;
        margin: 0 auto;
        border-radius: 50%;
        border: 3px dashed #f8bfa4;
        background: var(--site-accent-tint-2, #fff9f5);
        overflow: hidden;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .af-photo-wrap:hover {
        border-color: var(--site-accent, #ff5821);
        box-shadow: 0 0 0 5px rgba(var(--site-accent-rgb, 255, 88, 33), 0.12);
    }

    .af-photo-input {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
    }

    .af-photo-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        color: #6b7280;
        pointer-events: none;
    }

    .af-photo-empty i {
        font-size: 34px;
        color: var(--site-accent-ink, #ff5821);
        margin-bottom: 4px;
    }

    .af-photo-empty b {
        font-size: 13px;
        color: #1f2937;
    }

    .af-photo-empty small {
        font-size: 11px;
    }

    .af-photo-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: relative;
        z-index: 2;
    }

    @media (max-width: 767.98px) {
        .af-card { padding: 18px; }
        .af-head { flex-direction: column; text-align: center; }
    }
</style>
@endpush

@push('js')
<script>
    (function () {
        var ta = document.getElementById('af_pesan');
        var cnt = document.getElementById('afPesanCount');
        if (ta && cnt) {
            var upd = function () { cnt.textContent = ta.value.length; };
            ta.addEventListener('input', upd);
            upd();
        }

        var input = document.getElementById('afFotoInput');
        var img = document.getElementById('afPreviewImg');
        var empty = document.querySelector('.af-photo-empty');
        var info = document.getElementById('afPhotoInfo');
        var reset = document.getElementById('afResetBtn');
        var objUrl = null;

        function clearPreview() {
            if (objUrl) { URL.revokeObjectURL(objUrl); objUrl = null; }
            if (input) input.value = '';
            if (img) { img.style.display = 'none'; img.src = ''; }
            if (empty) empty.style.display = 'flex';
            if (info) info.textContent = 'JPG, PNG, WEBP • maks 5 MB';
            if (reset) reset.style.display = 'none';
        }

        if (input) {
            input.addEventListener('change', function () {
                var file = input.files[0];
                if (!file) { clearPreview(); return; }
                if (file.size > 5 * 1024 * 1024) {
                    clearPreview();
                    info.innerHTML = '<span class="text-danger">Ukuran foto melebihi 5 MB</span>';
                    return;
                }
                var u = URL.createObjectURL(file);
                var probe = new Image();
                probe.onload = function () {
                    if (probe.naturalWidth < 200 || probe.naturalHeight < 200) {
                        URL.revokeObjectURL(u);
                        clearPreview();
                        info.innerHTML = '<span class="text-danger">Minimal 200×200 px</span>';
                        return;
                    }
                    if (objUrl) URL.revokeObjectURL(objUrl);
                    objUrl = u;
                    img.src = u;
                    img.style.display = 'block';
                    empty.style.display = 'none';
                    info.textContent = file.name + ' (' + probe.naturalWidth + '×' + probe.naturalHeight + ' px)';
                    reset.style.display = 'inline-block';
                };
                probe.onerror = function () { URL.revokeObjectURL(u); clearPreview(); };
                probe.src = u;
            });
        }

        if (reset) reset.addEventListener('click', clearPreview);
    })();
</script>
@endpush
