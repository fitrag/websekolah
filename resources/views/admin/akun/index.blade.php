@extends('layout_adm.app')

@section('title', 'Pengaturan Akun')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Pengaturan Akun</h5>
                        <p class="m-b-0">Keamanan dan preferensi akun Anda</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="#!">Pengaturan Akun</a></li>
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
                        <div class="col-lg-7">
                            <div class="card">
                                <div class="card-header"><h5><i class="fa fa-key text-primary"></i> Ubah Password</h5></div>
                                <div class="card-block">
                                    <form action="{{ route('admin.akun.password') }}" method="POST" autocomplete="off">
                                        @csrf @method('PUT')
                                        <div class="form-group">
                                            <label for="current_password">Password Saat Ini</label>
                                            <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                                            @error('current_password')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="password">Password Baru</label>
                                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" required>
                                                @error('password')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="password_confirmation">Konfirmasi Password Baru</label>
                                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password" required>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted m-b-15">Minimal 6 karakter dan berbeda dari password saat ini.</small>
                                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Password</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card">
                                <div class="card-header"><h5><i class="fa fa-user text-primary"></i> Ringkasan Akun</h5></div>
                                <div class="card-block">
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr><td class="text-muted">Nama</td><td>{{ $user->name }}</td></tr>
                                        <tr><td class="text-muted">Username</td><td>{{ $user->username }}</td></tr>
                                        <tr><td class="text-muted">Level</td><td><span class="badge badge-primary">{{ $user->levelLabel() }}</span></td></tr>
                                    </table>
                                    <a href="{{ route('admin.profil') }}" class="btn btn-sm btn-outline-primary m-t-10"><i class="fa fa-pencil"></i> Edit Profil</a>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header"><h5><i class="fa fa-lock text-primary"></i> Kunci Layar</h5></div>
                                <div class="card-block">
                                    <p class="text-muted">Tinggalkan komputer sebentar? Kunci layar agar orang lain tidak bisa membuka dashboard tanpa password Anda.</p>
                                    <a href="{{ route('admin.lock') }}" class="btn btn-warning"><i class="fa fa-lock"></i> Kunci Sekarang</a>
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
