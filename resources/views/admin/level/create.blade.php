@extends('layout_adm.app')

@section('title', 'Tambah Level Akses')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Tambah Level Akses</h5>
                        <p class="m-b-0">Level baru langsung dapat dipilih saat menambah atau mengedit user</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.level.index') }}">Level Akses</a></li>
                        <li class="breadcrumb-item"><a href="#!">Tambah</a></li>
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
                            <h5>Isilah data dengan lengkap</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.level.store') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="name">Nama Level</label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="contoh: User Jurusan TKJ" required autofocus>
                                    @error('name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="type">Tipe Akses</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                        <option value="admin" {{ old('type') === 'admin' ? 'selected' : '' }}>Admin (akses penuh)</option>
                                        <option value="userjurusan" {{ old('type', 'userjurusan') === 'userjurusan' ? 'selected' : '' }}>User Jurusan (akses terbatas)</option>
                                    </select>
                                    <small class="form-text text-muted mt-1">
                                        Admin dapat mengakses seluruh menu termasuk manajemen user. User Jurusan mengelola data jurusannya dan halaman lain sesuai centang "Akses Halaman".
                                    </small>
                                    @error('type')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group" id="department-group">
                                    <label for="department">Jurusan</label>
                                    <select name="department" id="department" class="form-control @error('department') is-invalid @enderror">
                                        <option value="">-- Pilih Jurusan --</option>
                                        @foreach($departments as $key => $label)
                                            <option value="{{ $key }}" {{ old('department') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('department')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                @include('admin.level._permissions', ['selected' => []])
                                <div class="form-group">
                                    <label for="description">Deskripsi <small class="text-muted">(opsional)</small></label>
                                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                                    @error('description')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('admin.level.index') }}" class="btn btn-secondary">Batal</a>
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
        var type = document.getElementById('type');
        var group = document.getElementById('department-group');
        var department = document.getElementById('department');
        if (!type || !group || !department) return;

        function toggleDepartment() {
            var isJurusan = type.value === 'userjurusan';
            group.style.display = isJurusan ? '' : 'none';
            department.required = isJurusan;
            if (!isJurusan) {
                department.value = '';
            }
        }

        var permGroup = document.getElementById('permission-group');

        function togglePermissions() {
            if (permGroup) permGroup.style.display = type.value === 'userjurusan' ? '' : 'none';
        }


        type.addEventListener('change', function () { toggleDepartment(); togglePermissions(); });
        toggleDepartment();
        togglePermissions();
    })();
</script>
@endpush
