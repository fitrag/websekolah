@extends('layout_adm.app')

@section('title', 'Edit Level Akses')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Edit Level Akses</h5>
                        <p class="m-b-0">Perubahan hak akses langsung berlaku untuk semua user dengan level ini</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.level.index') }}">Level Akses</a></li>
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
                            <h5>Edit Level: {{ $level->name }}</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.level.update', ['id' => $level->id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label>Slug</label>
                                    <input type="text" class="form-control" value="{{ $level->slug }}" disabled>
                                    <small class="text-muted">Slug tidak dapat diubah.</small>
                                </div>
                                <div class="form-group">
                                    <label for="name">Nama Level</label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $level->name) }}" required autofocus>
                                    @error('name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group">
                                    <label for="type">Tipe Akses</label>
                                    <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                                        <option value="admin" {{ old('type', $level->type) === 'admin' ? 'selected' : '' }}>Admin (akses penuh)</option>
                                        <option value="userjurusan" {{ old('type', $level->type) === 'userjurusan' ? 'selected' : '' }}>User Jurusan (akses terbatas)</option>
                                    </select>
                                    @error('type')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <div class="form-group" id="department-group">
                                    <label for="department">Jurusan</label>
                                    <select name="department" id="department" class="form-control @error('department') is-invalid @enderror">
                                        <option value="">-- Pilih Jurusan --</option>
                                        @foreach($departments as $key => $label)
                                            <option value="{{ $key }}" {{ old('department', $level->department) === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('department')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                @include('admin.level._permissions', ['selected' => $level->permissions ?? []])
                                <div class="form-group">
                                    <label for="description">Deskripsi <small class="text-muted">(opsional)</small></label>
                                    <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $level->description) }}</textarea>
                                    @error('description')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
