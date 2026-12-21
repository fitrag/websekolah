@extends('layout_adm.app')

@section('title', 'Edit User')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Edit User</h5>
                        <p class="m-b-0">Perbarui data user dan level aksesnya</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.user.index') }}">User</a></li>
                        <li class="breadcrumb-item"><a href="#!">Edit</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    <div class="card">
                        <div class="card-header">
                            <h5>Edit Data User</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.user.update', ['id' => $user->id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="name">Nama Lengkap</label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus>
                                    @error('name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" required>
                                    @error('username')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                                    @error('email')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="level">Level Akses</label>
                                    <select name="level" id="level" class="form-control @error('level') is-invalid @enderror" required {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <option value="">-- Pilih Level --</option>
                                        @foreach($levels as $item)
                                            <option value="{{ $item->slug }}"
                                                data-type="{{ $item->type }}"
                                                data-department="{{ $item->department }}"
                                                data-permissions="{{ implode(', ', $item->permissionLabels()) }}"
                                                {{ old('level', $user->level) === $item->slug ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if($user->id === auth()->id())
                                        <input type="hidden" name="level" value="{{ $user->level }}">
                                        <small class="form-text text-muted mt-1">Level akun sendiri tidak dapat diubah.</small>
                                    @endif
                                    <small id="level-hint" class="form-text text-muted mt-1"></small>
                                    @error('level')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="password">Password Baru <small class="text-muted">(opsional)</small></label>
                                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                                        <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                                        @error('password')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('admin.user.index') }}" class="btn btn-secondary">Batal</a>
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
    (function () {
        var select = document.getElementById('level');
        var hint = document.getElementById('level-hint');
        if (!select || !hint) return;

        function updateHint() {
            var opt = select.options[select.selectedIndex];
            if (!opt || !opt.value) {
                hint.textContent = '';
                return;
            }
            if (opt.getAttribute('data-type') === 'admin') {
                hint.textContent = 'Akses penuh ke seluruh menu admin.';
            } else if (opt.getAttribute('data-type') === 'userjurusan') {
                hint.textContent = 'Akses: Data Jurusan ' + (opt.getAttribute('data-department') || '-').toUpperCase() + (opt.getAttribute('data-permissions') ? ', ' + opt.getAttribute('data-permissions') : '') + '.';
            } else {
                hint.textContent = '';
            }
        }

        select.addEventListener('change', updateHint);
        updateHint();
    })();
</script>
@endpush
