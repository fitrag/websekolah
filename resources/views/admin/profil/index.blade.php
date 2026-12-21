@extends('layout_adm.app')

@section('title', 'Profil Saya')

@push('css')
<style>
    .profile-cover { height: 110px; background: linear-gradient(120deg,#4099ff 0%,#6a5acd 100%); border-radius: 14px 14px 0 0; }
    .profile-card { border: 0; border-radius: 14px; box-shadow: 0 4px 16px rgba(0,0,0,.07); overflow: hidden; }
    .profile-avatar { width: 112px; height: 112px; border-radius: 50%; object-fit: cover; border: 4px solid #fff;
        margin-top: -56px; background: #fff; box-shadow: 0 4px 12px rgba(0,0,0,.15); }
    .profile-meta li { display: flex; justify-content: space-between; padding: 9px 0; border-bottom: 1px dashed #eceff3; font-size: 14px; }
    .profile-meta li:last-child { border-bottom: 0; }
    .profile-meta span:first-child { color: #8a94a6; }
</style>
@endpush

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Profil Saya</h5>
                        <p class="m-b-0">Kelola data diri dan foto profil Anda</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="#!">Profil</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card profile-card">
                                <div class="profile-cover"></div>
                                <div class="card-block text-center">
                                    <img src="{{ $user->avatarUrl() }}" class="profile-avatar" alt="Foto profil">
                                    <h4 class="m-t-15 m-b-5">{{ $user->name }}</h4>
                                    <span class="badge badge-primary">{{ $user->levelLabel() }}</span>
                                    @if($user->avatar)
                                        <form action="{{ route('admin.profil.foto.hapus') }}" method="POST" class="m-t-15" data-confirm="Apakah Anda yakin ingin menghapus foto profil?" data-confirm-note="Foto akan kembali ke avatar bawaan.">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i> Hapus Foto</button>
                                        </form>
                                    @endif
                                    <ul class="list-unstyled profile-meta text-left m-t-25">
                                        <li><span>Username</span><span>{{ $user->username }}</span></li>
                                        <li><span>Email</span><span>{{ $user->email }}</span></li>
                                        <li><span>Jurusan</span><span>{{ $user->department() ? strtoupper($user->department()) : '-' }}</span></li>
                                        <li><span>Bergabung</span><span>{{ $user->created_at?->translatedFormat('d F Y') }}</span></li>
                                    </ul>
                                    <div class="text-left">
                                        <small class="text-muted d-block m-b-5">Akses halaman</small>
                                        @forelse($labels as $label)
                                            <span class="badge badge-light border m-r-5 m-b-5">{{ $label }}</span>
                                        @empty
                                            <span class="text-muted small">Hanya Data Jurusan</span>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="card profile-card">
                                <div class="card-header"><h5>Ubah Data Profil</h5></div>
                                <div class="card-block">
                                    <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <div class="form-group">
                                            <label for="name">Nama Lengkap</label>
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                                            @error('name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="username">Username</label>
                                                <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" required>
                                                @error('username')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="email">Email</label>
                                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                                @error('email')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="avatar">Foto Profil <small class="text-muted">(JPG/PNG/WEBP, maks 2 MB)</small></label>
                                            <input type="file" name="avatar" id="avatar" accept="image/*" class="form-control @error('avatar') is-invalid @enderror">
                                            @error('avatar')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                                        <a href="{{ route('admin.akun') }}" class="btn btn-outline-secondary"><i class="fa fa-key"></i> Ubah Password</a>
                                    </form>
                                </div>
                            </div>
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
    (function () {
        var input = document.getElementById('avatar');
        var img = document.querySelector('.profile-avatar');
        if (!input || !img) return;
        input.addEventListener('change', function () {
            if (input.files && input.files[0]) img.src = URL.createObjectURL(input.files[0]);
        });
    })();
</script>
@endpush
