@extends('layout_adm.app')

@section('title', 'Sejarah, Visi & Misi')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .ps-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        margin-bottom: 22px;
        overflow: hidden;
    }
    .ps-card .card-header {
        background: #fafbfd;
        border-bottom: 1px solid #eef2f7;
        padding: 15px 22px;
    }
    .ps-card .card-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 16px;
        color: #1e293b;
    }
    .ps-card .card-header h5 i {
        color: #4099ff;
        margin-right: 8px;
    }
    .ps-card .card-body {
        padding: 20px 22px;
    }
    .note-editor.note-frame {
        border-radius: 10px;
        border-color: #dce3ec;
        overflow: hidden;
    }
    .ps-video-preview {
        max-width: 360px;
        margin-top: 12px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
        background: #0f172a;
        aspect-ratio: 16 / 9;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ps-video-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .ps-save-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 22px;
        background: #ffffff;
        border-radius: 14px;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
    }
</style>
@endpush

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Sejarah, Visi &amp; Misi</h5>
                        <p class="m-b-0">Kelola profil sejarah, visi, misi, moto, dan video profil sekolah dalam satu form</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="#">Pengaturan</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.sejarah-visi-misi.index') }}">Sejarah, Visi &amp; Misi</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form action="{{ route('admin.sejarah-visi-misi.update') }}" method="POST" id="profilSekolahForm">
                        @csrf
                        @method('PUT')

                        {{-- 1. Sejarah --}}
                        <div class="card ps-card">
                            <div class="card-header">
                                <h5><i class="fa fa-history"></i> Sejarah Sekolah</h5>
                            </div>
                            <div class="card-body">
                                <textarea name="sejarah" id="sejarah" class="form-control ps-editor" rows="6">{{ old('sejarah', $pengaturan->sejarah ?? '') }}</textarea>
                                <small class="form-text text-muted mt-2">
                                    Ringkasan 250 karakter pertama tampil di beranda, sedangkan teks lengkap tampil di halaman detail Sejarah.
                                </small>
                                @error('sejarah')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- 2. Visi & Misi --}}
                        <div class="row">
                            <div class="col-lg-5">
                                <div class="card ps-card">
                                    <div class="card-header">
                                        <h5><i class="fa fa-eye"></i> Visi Sekolah</h5>
                                    </div>
                                    <div class="card-body">
                                        <textarea name="visi" id="visi" class="form-control @error('visi') is-invalid @enderror" rows="6" required
                                                  placeholder="Tulis visi sekolah...">{{ old('visi', trim(strip_tags((string) ($pengaturan->visi ?? '')))) }}</textarea>
                                        <small class="form-text text-muted mt-2">Visi utama yang menjadi tujuan sekolah.</small>
                                        @error('visi')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="card ps-card">
                                    <div class="card-header">
                                        <h5><i class="fa fa-bullseye"></i> Misi Sekolah</h5>
                                    </div>
                                    <div class="card-body">
                                        <textarea name="misi" id="misi" class="form-control ps-editor" rows="7">{{ old('misi', $pengaturan->misi ?? '') }}</textarea>
                                        <small class="form-text text-muted mt-2">Gunakan daftar bernomor/abjad (`ol` / `ul`) agar poin misi tersusun rapi.</small>
                                        @error('misi')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Moto & Video Profil --}}
                        <div class="card ps-card">
                            <div class="card-header">
                                <h5><i class="fa fa-star-o"></i> Moto &amp; Video Profil <small class="text-muted">(opsional)</small></h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="moto" class="font-weight-bold">Moto Sekolah</label>
                                    <input type="text" name="moto" id="moto" class="form-control @error('moto') is-invalid @enderror"
                                           maxlength="500" placeholder="contoh: MAJU TERUS : | Mutu | Amanah | Jujur | Unggul..."
                                           value="{{ old('moto', $pengaturan->moto ?? '') }}">
                                    @error('moto')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>

                                <div class="form-group mb-0">
                                    <label for="video_profil" class="font-weight-bold">Link Video YouTube Profil</label>
                                    <input type="text" name="video_profil" id="video_profil" class="form-control @error('video_profil') is-invalid @enderror"
                                           maxlength="500" placeholder="https://www.youtube.com/watch?v=..."
                                           value="{{ old('video_profil', $pengaturan->video_profil ?? '') }}">
                                    <small class="form-text text-muted">Video tampil di sebelah kanan/kiri bagian Sejarah, Visi &amp; Misi pada beranda.</small>
                                    @error('video_profil')<div class="text-danger mt-1">{{ $message }}</div>@enderror

                                    <div class="ps-video-preview" id="videoThumbBox">
                                        <img id="videoThumbImg" src="{{ $pengaturan->video_thumbnail_url }}" alt="Thumbnail Video Profil">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="ps-save-bar">
                            <a href="{{ url('sejarah') }}#sejarah" target="_blank" class="btn btn-outline-primary">
                                <i class="fa fa-external-link"></i> Lihat di Beranda
                            </a>
                            <button type="submit" class="btn btn-primary btn-lg px-4">
                                <i class="fa fa-save"></i> Simpan Semua Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    (function () {
        if (window.jQuery && jQuery.fn.summernote) {
            jQuery('#sejarah').summernote({
                height: 220,
                placeholder: 'Tulis sejarah lengkap sekolah...'
            });
            jQuery('#misi').summernote({
                height: 220,
                placeholder: 'Tulis poin-poin misi sekolah...'
            });

            jQuery('#profilSekolahForm').on('submit', function () {
                jQuery('#sejarah').val(jQuery('#sejarah').summernote('code'));
                jQuery('#misi').val(jQuery('#misi').summernote('code'));
            });
        }

        // Update pratinjau thumbnail YouTube secara langsung
        var vidInput = document.getElementById('video_profil');
        var vidImg = document.getElementById('videoThumbImg');
        function extractYtId(raw) {
            raw = (raw || '').trim();
            var m = raw.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i);
            return m ? m[1] : null;
        }
        if (vidInput && vidImg) {
            vidInput.addEventListener('input', function () {
                var id = extractYtId(vidInput.value) || 'P19bjxy-PDk';
                vidImg.src = 'https://img.youtube.com/vi/' + id + '/maxresdefault.jpg';
            });
        }
    })();
</script>
@endpush
