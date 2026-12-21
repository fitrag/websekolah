@extends('layout_adm.app')

@section('title','Edit')


@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Pengaturan</h5>
                        <p class="m-b-0">Halaman untuk mengatur aplikasi</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ url('home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="#">Pengaturan</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    
                    <!-- Pengaturan Tampilan Website -->
                    <style>
                        #tampilan-website .preset-btn { margin-bottom: 10px; min-height: 64px; }
                        #tampilan-website .preset-btn.active { box-shadow: 0 0 0 3px rgba(0,0,0,0.25); font-weight: 700; }
                        #tampilan-website .theme-color-input { height: 42px; padding: 4px; cursor: pointer; }
                        #tampilan-website .theme-hex-input { font-family: monospace; }
                    </style>
                    <div class="card" id="tampilan-website">
                        <div class="card-header">
                            <h5><i class="fa fa-paint-brush"></i> Pengaturan Tampilan Website</h5>
                            <span class="badge badge-info float-right" id="themePresetBadge">{{ $themePresets[$themeSettings['theme_preset']]['label'] ?? 'Custom' }}</span>
                        </div>
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                </div>
                            @endif

                            @php
                                $themeErrorKeys = ['theme_preset','navbar_bg_color','topbar_bg_color','theme_accent_color','navbar_text_color','site_font_family','heading_font_family','site_font_size','navbar_font_size'];
                                $themeErrors = [];
                                foreach ($themeErrorKeys as $themeErrorKey) {
                                    if ($errors->has($themeErrorKey)) { $themeErrors[] = $errors->first($themeErrorKey); }
                                }
                            @endphp
                            @if ($themeErrors)
                                <div class="alert alert-danger">
                                    <strong>Gagal menyimpan tampilan:</strong>
                                    <ul class="mb-0 mt-1">
                                        @foreach (array_unique($themeErrors) as $themeError)
                                            <li>{{ $themeError }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <p class="text-muted mb-3">Atur warna otomatis menu bar, bar atas, warna aksen, ukuran &amp; jenis huruf. Perubahan langsung tampil di website publik setelah disimpan.</p>

                            <form action="{{ route('admin.pengaturan.tampilan.update') }}" method="post" id="theme-form">
                                @method('PUT')
                                @csrf
                                <input type="hidden" name="theme_preset" id="theme_preset_hidden" value="{{ old('theme_preset', $themeSettings['theme_preset'] ?? 'custom') }}">

                                <ul class="nav nav-tabs" id="tampilan-tabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="tampilan-preset-tab" data-toggle="tab" href="#tampilan-preset" role="tab" aria-controls="tampilan-preset" aria-selected="true">Preset Premium</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tampilan-custom-tab" data-toggle="tab" href="#tampilan-custom" role="tab" aria-controls="tampilan-custom" aria-selected="false">Warna &amp; Huruf</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="tampilan-preview-tab" data-toggle="tab" href="#tampilan-preview" role="tab" aria-controls="tampilan-preview" aria-selected="false">Preview</a>
                                    </li>
                                </ul>

                                <div class="tab-content border border-top-0 p-3 mb-3" id="tampilan-tab-content">

                                    <!-- Preset -->
                                    <div class="tab-pane fade show active" id="tampilan-preset" role="tabpanel" aria-labelledby="tampilan-preset-tab">
                                        <h6 class="text-muted">Klik preset untuk mengisi warna &amp; huruf secara otomatis, lalu klik <strong>Simpan</strong>.</h6>
                                        <div class="row">
                                            @foreach ($themePresets as $key => $preset)
                                            <div class="col-md-3 col-sm-6">
                                                <button type="button"
                                                    class="btn btn-block preset-btn {{ (old('theme_preset', $themeSettings['theme_preset'] ?? '') === $key) ? 'active' : '' }}"
                                                    data-preset="{{ $key }}"
                                                    style="background: {{ $preset['navbar_bg_color'] }}; color: {{ $preset['navbar_text_color'] }}; border: 2px solid {{ $preset['theme_accent_color'] }}; text-align: left;">
                                                    <span style="display:inline-block;width:14px;height:14px;border-radius:50%;background:{{ $preset['theme_accent_color'] }};border:1px solid rgba(0,0,0,0.2);vertical-align:middle;"></span>
                                                    <strong>{{ $preset['label'] }}</strong>
                                                    <small style="display:block;opacity:0.8;">{{ $preset['tagline'] }}</small>
                                                </button>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- Custom -->
                                    <div class="tab-pane fade" id="tampilan-custom" role="tabpanel" aria-labelledby="tampilan-custom-tab">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="navbar_bg_color">Warna Background Menu Bar</label>
                                                    <div class="input-group">
                                                        <input type="color" name="navbar_bg_color" id="navbar_bg_color" class="form-control theme-color-input" value="{{ old('navbar_bg_color', $themeSettings['navbar_bg_color'] ?? '#ffffff') }}">
                                                        <input type="text" id="navbar_bg_color_hex" class="form-control theme-hex-input" data-color="navbar_bg_color" value="{{ old('navbar_bg_color', $themeSettings['navbar_bg_color'] ?? '#ffffff') }}" maxlength="7" spellcheck="false">
                                                    </div>
                                                    @error('navbar_bg_color')<small class="text-danger">{{ $message }}</small>@enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="topbar_bg_color">Warna Bar Atas (Topbar)</label>
                                                    <div class="input-group">
                                                        <input type="color" name="topbar_bg_color" id="topbar_bg_color" class="form-control theme-color-input" value="{{ old('topbar_bg_color', $themeSettings['topbar_bg_color'] ?? '#241814') }}">
                                                        <input type="text" id="topbar_bg_color_hex" class="form-control theme-hex-input" data-color="topbar_bg_color" value="{{ old('topbar_bg_color', $themeSettings['topbar_bg_color'] ?? '#241814') }}" maxlength="7" spellcheck="false">
                                                    </div>
                                                    @error('topbar_bg_color')<small class="text-danger">{{ $message }}</small>@enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="theme_accent_color">Warna Aksen (Tombol, Ikon, Judul)</label>
                                                    <div class="input-group">
                                                        <input type="color" name="theme_accent_color" id="theme_accent_color" class="form-control theme-color-input" value="{{ old('theme_accent_color', $themeSettings['theme_accent_color'] ?? '#ff5821') }}">
                                                        <input type="text" id="theme_accent_color_hex" class="form-control theme-hex-input" data-color="theme_accent_color" value="{{ old('theme_accent_color', $themeSettings['theme_accent_color'] ?? '#ff5821') }}" maxlength="7" spellcheck="false">
                                                    </div>
                                                    @error('theme_accent_color')<small class="text-danger">{{ $message }}</small>@enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="navbar_text_color">Warna Teks Menu Bar</label>
                                                    <div class="input-group">
                                                        <input type="color" name="navbar_text_color" id="navbar_text_color" class="form-control theme-color-input" value="{{ old('navbar_text_color', $themeSettings['navbar_text_color'] ?? '#4b3d37') }}">
                                                        <input type="text" id="navbar_text_color_hex" class="form-control theme-hex-input" data-color="navbar_text_color" value="{{ old('navbar_text_color', $themeSettings['navbar_text_color'] ?? '#4b3d37') }}" maxlength="7" spellcheck="false">
                                                    </div>
                                                    @error('navbar_text_color')<small class="text-danger">{{ $message }}</small>@enderror
                                                </div>

                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" type="checkbox" name="navbar_auto_text" id="navbar_auto_text" value="1" {{ old('navbar_auto_text', $themeSettings['navbar_auto_text'] ?? true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="navbar_auto_text">Otomatiskan kontras teks menu (disarankan)</label>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="site_font_family">Jenis Huruf Isi (Body)</label>
                                                    <select name="site_font_family" id="site_font_family" class="form-control">
                                                        @foreach ($themeFonts as $key => $font)
                                                        <option value="{{ $key }}" {{ old('site_font_family', $themeSettings['site_font_family'] ?? 'Open Sans') === $key ? 'selected' : '' }}>{{ $font['label'] }} — {{ $font['style'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('site_font_family')<small class="text-danger">{{ $message }}</small>@enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="heading_font_family">Jenis Huruf Judul (Heading)</label>
                                                    <select name="heading_font_family" id="heading_font_family" class="form-control">
                                                        @foreach ($themeFonts as $key => $font)
                                                        <option value="{{ $key }}" {{ old('heading_font_family', $themeSettings['heading_font_family'] ?? 'Poppins') === $key ? 'selected' : '' }}>{{ $font['label'] }} — {{ $font['style'] }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('heading_font_family')<small class="text-danger">{{ $message }}</small>@enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="site_font_size">Ukuran Huruf Isi: <strong id="site_font_size_out">{{ old('site_font_size', $themeSettings['site_font_size'] ?? 16) }} px</strong></label>
                                                    <input type="range" name="site_font_size" id="site_font_size" class="form-control-range" min="14" max="20" step="1" value="{{ old('site_font_size', $themeSettings['site_font_size'] ?? 16) }}">
                                                    @error('site_font_size')<small class="text-danger d-block">{{ $message }}</small>@enderror
                                                </div>

                                                <div class="form-group">
                                                    <label for="navbar_font_size">Ukuran Huruf Menu: <strong id="navbar_font_size_out">{{ old('navbar_font_size', $themeSettings['navbar_font_size'] ?? 14) }} px</strong></label>
                                                    <input type="range" name="navbar_font_size" id="navbar_font_size" class="form-control-range" min="12" max="18" step="1" value="{{ old('navbar_font_size', $themeSettings['navbar_font_size'] ?? 14) }}">
                                                    @error('navbar_font_size')<small class="text-danger d-block">{{ $message }}</small>@enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Preview -->
                                    <div class="tab-pane fade" id="tampilan-preview" role="tabpanel" aria-labelledby="tampilan-preview-tab">
                                        <h6 class="text-muted">Preview langsung dari warna &amp; huruf yang dipilih:</h6>
                                        <div style="border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;">
                                            <div id="pvTopbar" style="padding:8px 14px;font-size:13px;">SMKN 1 Seputih Agung &nbsp;•&nbsp; Jl. Raya Dono Arum, Lampung Tengah</div>
                                            <div id="pvNavbar" style="padding:12px 14px;display:flex;align-items:center;justify-content:space-between;">
                                                <span id="pvNavBrand" style="font-weight:700;">SMKN 1 Seputih Agung</span>
                                                <span id="pvNavLinks"><a href="#" onclick="return false;">Beranda</a> &nbsp; <a href="#" onclick="return false;">Profil</a> &nbsp; <a href="#" onclick="return false;">Jurusan</a> &nbsp; <a href="#" onclick="return false;">Informasi</a></span>
                                            </div>
                                            <div style="padding:16px 14px;background:#fff;">
                                                <h4 id="pvHeading" style="margin:0 0 6px;">Selamat Datang di Website Sekolah</h4>
                                                <p id="pvBody" style="margin:0 0 10px;color:#555;">Contoh teks isi website. Ukuran dan jenis huruf di sini mengikuti pengaturan yang dipilih.</p>
                                                <span id="pvButton" style="display:inline-block;padding:7px 16px;border-radius:999px;font-weight:700;">Tombol Aksen</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm" id="tampilan-reset-btn">Reset ke Default</button>
                                    <button type="submit" class="btn btn-primary" id="theme-submit-btn"><i class="fa fa-save"></i> Simpan Pengaturan Tampilan</button>
                                </div>
                                <small class="text-muted d-block mt-2">Klik preset premium untuk mengisi otomatis, atau atur manual di tab «Warna &amp; Huruf». Mengubah warna/huruf apa pun akan menandai tema sebagai «Custom».</small>
                            </form>

                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h5>Isilah data dengan lengkap</h5>
                        </div>
                        <div class="card-body">

                            <form action="{{ route('admin.pengaturan.update') }}" method="post" autocapitalize="off" enctype="multipart/form-data">
                                @method('PUT')
                                @csrf

                                <div class="form-group">
                                    <label for="nama_aplikasi">Nama Aplikasi</label>
                                    <input type="text" name="nama_aplikasi" id="nama_aplikasi" class="form-control" value="{{ old('nama_aplikasi', $pengaturan->nama_aplikasi ?? '') }}"> 
                                    @error('nama_aplikasi')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="nama_sekolah">Nama Sekolah</label>
                                    <input type="text" name="nama_sekolah" id="nama_sekolah" class="form-control" value="{{ old('nama_sekolah', $pengaturan->nama_sekolah ?? '') }}"> 
                                    @error('nama_sekolah')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="npsn">NPSN</label>
                                    <input type="text" name="npsn" id="npsn" class="form-control" value="{{ old('npsn', $pengaturan->npsn ?? '') }}"> 
                                    @error('npsn')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="alamat_sekolah">Alamat Sekolah</label>
                                    <input type="text" name="alamat_sekolah" id="alamat_sekolah" class="form-control" value="{{ old('alamat_sekolah', $pengaturan->alamat_sekolah ?? '') }}"> 
                                    @error('alamat_sekolah')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="nm_kepsek">Nama Kepala Sekolah</label>
                                    <input type="text" name="nm_kepsek" id="nm_kepsek" class="form-control" value="{{ old('nm_kepsek', $pengaturan->nm_kepsek ?? '') }}"> 
                                    @error('nm_kepsek')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="nip_kepsek">NIP Kepala Sekolah</label>
                                    <input type="text" name="nip_kepsek" id="nip_kepsek" class="form-control" value="{{ old('nip_kepsek', $pengaturan->nip_kepsek ?? '') }}"> 
                                    @error('nip_kepsek')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="akreditasi">Akreditasi</label>
                                    <input type="text" name="akreditasi" id="akreditasi" class="form-control" value="{{ old('akreditasi', $pengaturan->akreditasi ?? '') }}"> 
                                    @error('akreditasi')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="facebook">Alamat Facebook</label>
                                    <input type="url" name="facebook" id="facebook" class="form-control" placeholder="https://www.facebook.com/..." value="{{ old('facebook', $pengaturan->facebook ?? '') }}">
                                    @error('facebook')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="twitter">Alamat Twitter</label>
                                    <input type="url" name="twitter" id="twitter" class="form-control" placeholder="https://twitter.com/..." value="{{ old('twitter', $pengaturan->twitter ?? '') }}">
                                    @error('twitter')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="instagram">Alamat Instagram</label>
                                    <input type="url" name="instagram" id="instagram" class="form-control" placeholder="https://www.instagram.com/..." value="{{ old('instagram', $pengaturan->instagram ?? '') }}">
                                    @error('instagram')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="youtube">Alamat YouTube</label>
                                    <input type="url" name="youtube" id="youtube" class="form-control" placeholder="https://www.youtube.com/..." value="{{ old('youtube', $pengaturan->youtube ?? '') }}">
                                    @error('youtube')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="google_review_url">Link Review Google</label>
                                    <input type="url" name="google_review_url" id="google_review_url" class="form-control" placeholder="https://g.page/r/.../review" value="{{ old('google_review_url', $pengaturan->google_review_url ?? '') }}">
                                    <small class="text-muted d-block mt-1">Tombol "Tulis Review Kamu" di footer mengarah ke link ini.</small>
                                    @error('google_review_url')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="google_rating">Rating Google</label>
                                    <input type="number" name="google_rating" id="google_rating" class="form-control" min="0" max="5" step="0.1" placeholder="4.8" value="{{ old('google_rating', $pengaturan->google_rating ?? '4.8') }}">
                                    <small class="text-muted d-block mt-1">Ditampilkan pada kartu "Review Kami di Google" di footer (skala 0–5).</small>
                                    @error('google_rating')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <img id="headerPreview" src="{{ asset('images/header/' . ($pengaturan->header_content ?? '')) }}" alt="Gambar Header Halaman" style="max-width: 360px; max-height: 140px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;">
                                </div>
                                <div class="form-group">
                                    <label for="header_content">Gambar Header Halaman</label>
                                    @php
                                        $headerFile = public_path('images/header/' . ($pengaturan->header_content ?? ''));
                                        $headerSize = (filled($pengaturan->header_content ?? null) && is_file($headerFile)) ? @getimagesize($headerFile) : null;
                                    @endphp
                                    @if ($headerSize)
                                        <div class="mb-1">
                                            <span class="badge badge-info" style="font-size: 12px;">Ukuran gambar saat ini: {{ $headerSize[0] }} × {{ $headerSize[1] }} px</span>
                                        </div>
                                    @endif
                                    <input type="file" name="header_content" id="header_content" class="form-control-file" accept="image/*">
                                    <small class="text-muted d-block mt-1">
                                        Gambar ini tampil sebagai background header/banner di halaman-halaman sekolah (tinggi tampilan 200 px).
                                        <strong>Ukuran disarankan: 1600 × 250 px</strong> (rasio ±6,5:1, minimal 1353 × 207 px).
                                        Format JPG, PNG, atau WEBP, maksimal 4 MB.
                                    </small>
                                    @error('header_content')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <img id="logoPreview" src="{{ asset('images/berita/'.$pengaturan->logo ?? '') }}" alt="Logo Sekolah" style="max-width: 200px; max-height: 200px;">
                                </div>
                                <div class="form-group">
                                    <label for="logo">Logo Sekolah</label>
                                    <input type="file" name="logo" id="logo" class="form-control-file">
                                    @error('logo')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <img id="fotoKepsekPreview" src="{{ asset('images/kepsek/'.$pengaturan->foto_kepsek ?? '') }}" alt="Foto Kepala Sekolah" style="max-width: 200px; max-height: 200px;">
                                </div>
                                <div class="form-group">
                                    <label for="foto_kepsek">Foto Kepala Sekolah</label>
                                    <input type="file" name="foto_kepsek" id="foto_kepsek" class="form-control-file">
                                    @error('foto_kepsek')
                                            <div class="mt-2 text-danger">
                                                {{ $message }}
                                            </div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </form>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize any JavaScript plugins or custom scripts here
        //create a function for handle preview logo Sekolah
        function previewLogoSekolah(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#logoPreview').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        function previewFotoKepsek(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#fotoKepsekPreview').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
        function previewHeader(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#headerPreview').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        $('#header_content').change(function() {
            previewHeader(this);
        });
        $('#logo').change(function() {
            previewLogoSekolah(this);
        });
        $('#foto_kepsek').change(function() {
            previewFotoKepsek(this);
        });
        
        // ===== Pengaturan Tampilan Website =====
        var THEME_PRESETS = @json($themePresets);
        var THEME_FONTS = @json($themeFonts);
        var THEME_DEFAULT_KEY = 'signature';

        function themeNormalizeHex(v) {
            v = String(v || '').trim();
            if (v.charAt(0) !== '#') { v = '#' + v; }
            var short = v.match(/^#([0-9a-fA-F]{3})$/);
            if (short) {
                var h = short[1].toLowerCase();
                return '#' + h[0] + h[0] + h[1] + h[1] + h[2] + h[2];
            }
            var long = v.match(/^#([0-9a-fA-F]{6})$/);
            return long ? ('#' + long[1].toLowerCase()) : null;
        }

        function themeRgb(hex) {
            hex = themeNormalizeHex(hex) || '#000000';
            return [parseInt(hex.substr(1, 2), 16), parseInt(hex.substr(3, 2), 16), parseInt(hex.substr(5, 2), 16)];
        }

        function themeLuminance(hex) {
            var c = themeRgb(hex).map(function (ch) {
                ch = ch / 255;
                return ch <= 0.03928 ? ch / 12.92 : Math.pow((ch + 0.055) / 1.055, 2.4);
            });
            return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
        }

        function themeContrast(a, b) {
            var la = themeLuminance(a), lb = themeLuminance(b);
            var light = Math.max(la, lb), dark = Math.min(la, lb);
            return (light + 0.05) / (dark + 0.05);
        }

        // Sama dengan SiteTheme::autoText() di PHP
        function themeAutoText(bg) {
            return themeContrast('#ffffff', bg) >= themeContrast('#241c18', bg) ? '#ffffff' : '#241c18';
        }

        // Sama dengan SiteTheme::accentTextColor() di PHP
        function themeAccentText(bg) {
            return themeContrast('#ffffff', bg) >= 3.0 ? '#ffffff' : '#241c18';
        }

        function themeFontStack(family) {
            return (THEME_FONTS[family] && THEME_FONTS[family].stack) ? THEME_FONTS[family].stack : '"Open Sans", sans-serif';
        }

        function themeLoadFont(family) {
            if (!THEME_FONTS[family] || !THEME_FONTS[family].google) { return; }
            var link = document.getElementById('themePreviewFont');
            if (!link) {
                link = document.createElement('link');
                link.id = 'themePreviewFont';
                link.rel = 'stylesheet';
                document.head.appendChild(link);
            }
            var href = 'https://fonts.googleapis.com/css2?family=' + THEME_FONTS[family].google.replace(/\s+/g, '+') + '&display=swap';
            if (link.getAttribute('href') !== href) { link.setAttribute('href', href); }
        }

        function themeSetColorValue(colorId, hex) {
            var normalized = themeNormalizeHex(hex);
            if (!normalized) { return false; }
            $('#' + colorId).val(normalized);
            $('#' + colorId + '_hex').val(normalized);
            return true;
        }

        function themeBadge(presetKey) {
            var label = (presetKey && THEME_PRESETS[presetKey]) ? THEME_PRESETS[presetKey].label : 'Custom';
            $('#themePresetBadge').text(label);
            $('#theme_preset_hidden').val(presetKey || 'custom');
            $('.preset-btn').removeClass('active');
            if (presetKey && THEME_PRESETS[presetKey]) {
                $('.preset-btn[data-preset="' + presetKey + '"]').addClass('active');
            }
        }

        function themeMarkCustom() {
            themeBadge('custom');
        }

        function themeUpdatePreview() {
            var navbarBg = themeNormalizeHex($('#navbar_bg_color').val()) || '#ffffff';
            var topbarBg = themeNormalizeHex($('#topbar_bg_color').val()) || '#241814';
            var accent = themeNormalizeHex($('#theme_accent_color').val()) || '#ff5821';
            var auto = $('#navbar_auto_text').is(':checked');
            var navbarText = auto ? themeAutoText(navbarBg) : (themeNormalizeHex($('#navbar_text_color').val()) || '#241c18');
            var topbarText = themeAutoText(topbarBg);
            var bodyFont = $('#site_font_family').val();
            var headingFont = $('#heading_font_family').val();

            themeLoadFont(bodyFont);
            themeLoadFont(headingFont);

            $('#pvTopbar').css({ 'background': topbarBg, 'color': topbarText });
            $('#pvNavbar').css({ 'background': navbarBg, 'border-bottom': '1px solid rgba(0,0,0,0.08)' });
            $('#pvNavBrand').css({ 'color': navbarText, 'font-family': themeFontStack(headingFont) });
            $('#pvNavLinks a').css({ 'color': navbarText, 'font-family': themeFontStack(headingFont), 'font-size': $('#navbar_font_size').val() + 'px', 'text-decoration': 'none' });
            $('#pvHeading').css({ 'color': navbarText, 'font-family': themeFontStack(headingFont) });
            $('#pvBody').css({ 'font-family': themeFontStack(bodyFont), 'font-size': $('#site_font_size').val() + 'px', 'line-height': '1.6' });
            $('#pvButton').css({ 'background': accent, 'color': themeAccentText(accent), 'font-family': themeFontStack(headingFont) });

            $('#site_font_size_out').text($('#site_font_size').val() + ' px');
            $('#navbar_font_size_out').text($('#navbar_font_size').val() + ' px');
        }

        function themeApplyValues(data, presetKey) {
            themeSetColorValue('navbar_bg_color', data.navbar_bg_color);
            themeSetColorValue('topbar_bg_color', data.topbar_bg_color);
            themeSetColorValue('theme_accent_color', data.theme_accent_color);
            themeSetColorValue('navbar_text_color', data.navbar_text_color);
            $('#navbar_auto_text').prop('checked', !!data.navbar_auto_text);
            if (data.site_font_family && THEME_FONTS[data.site_font_family]) { $('#site_font_family').val(data.site_font_family); }
            if (data.heading_font_family && THEME_FONTS[data.heading_font_family]) { $('#heading_font_family').val(data.heading_font_family); }
            if (data.site_font_size) { $('#site_font_size').val(data.site_font_size); }
            if (data.navbar_font_size) { $('#navbar_font_size').val(data.navbar_font_size); }
            themeBadge(presetKey);
            themeUpdatePreview();
        }

        // Klik preset premium
        $('.preset-btn').on('click', function () {
            var key = $(this).data('preset');
            if (THEME_PRESETS[key]) { themeApplyValues(THEME_PRESETS[key], key); }
        });

        // Warna berubah (manual) -> custom, preview langsung
        $('.theme-color-input').on('input change', function () {
            var id = this.id;
            var hex = themeNormalizeHex($(this).val());
            if (hex) { $('#' + id + '_hex').val(hex); }
            if (id === 'navbar_text_color' && $('#navbar_auto_text').is(':checked')) {
                $('#navbar_auto_text').prop('checked', false);
            }
            themeMarkCustom();
            themeUpdatePreview();
        });

        // Input hex manual
        $('.theme-hex-input').on('change', function () {
            var colorId = $(this).data('color');
            var hex = themeNormalizeHex($(this).val());
            if (!hex) {
                $(this).val($('#' + colorId).val());
                return;
            }
            $('#' + colorId).val(hex);
            $(this).val(hex);
            if (colorId === 'navbar_text_color' && $('#navbar_auto_text').is(':checked')) {
                $('#navbar_auto_text').prop('checked', false);
            }
            themeMarkCustom();
            themeUpdatePreview();
        });

        // Auto contrast teks menu
        $('#navbar_auto_text').on('change', function () {
            if ($(this).is(':checked')) {
                var bg = themeNormalizeHex($('#navbar_bg_color').val()) || '#ffffff';
                themeSetColorValue('navbar_text_color', themeAutoText(bg));
            }
            themeMarkCustom();
            themeUpdatePreview();
        });

        // Font & ukuran berubah -> custom
        $('#site_font_family, #heading_font_family, #site_font_size, #navbar_font_size').on('input change', function () {
            themeMarkCustom();
            themeUpdatePreview();
        });

        // Reset ke preset default
        $('#tampilan-reset-btn').on('click', function () {
            if (THEME_PRESETS[THEME_DEFAULT_KEY]) { themeApplyValues(THEME_PRESETS[THEME_DEFAULT_KEY], THEME_DEFAULT_KEY); }
        });

        // Preview awal
        themeUpdatePreview();
    });
</script>
@endpush