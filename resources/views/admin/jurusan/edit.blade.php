@extends('layout_adm.app')

@section('title','Edit Jurusan')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Edit Data Jurusan</h5>
                        <p class="m-b-0">Perbarui informasi jurusan {{ $jurusan->name }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="#">Master</a></li>
                        <li class="breadcrumb-item">
                           <a href="{{ route('admin.jurusan.index') }}">Edit jurusan</a>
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
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="card">
                        <div class="card-header">
                            <h5>Isilah data dengan lengkap</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('admin.jurusan.update', ['id' => $jurusan->id]) }}" method="POST" autocapitalize="off">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label>Slug</label>
                                    <input type="text" class="form-control" value="{{ $jurusan->slug }}" disabled>
                                </div>
                                <div class="form-group">
                                    <label for="name">Nama Jurusan</label>
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $jurusan->name) }}" required autofocus>
                                    @error('name')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="konten">Deskripsi</label>
                                    <textarea id="konten" class="form-control @error('description') is-invalid @enderror" name="description" rows="8" required>{{ old('description', $jurusan->description) }}</textarea>
                                    @error('description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('admin.jurusan.index') }}" class="btn btn-secondary">Kembali</a>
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
    var konten = document.getElementById("konten");
    if (konten && window.CKEDITOR) {
        CKEDITOR.replace(konten, {
            language: 'en-gb'
        });
        CKEDITOR.config.allowedContent = true;
    }
</script>
@endpush
