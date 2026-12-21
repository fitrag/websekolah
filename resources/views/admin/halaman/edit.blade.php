@extends('layout_adm.app')

@section('title', 'Edit Halaman Akses')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Edit Halaman</h5>
                        <p class="m-b-0">Perubahan langsung berlaku pada sidebar dan pilihan akses level</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.halaman.index') }}">Halaman Akses</a></li>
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
                        <div class="card-header"><h5>Edit: {{ $page->label }}</h5></div>
                        <div class="card-body">
                            <form action="{{ route('admin.halaman.update', ['id' => $page->id]) }}" method="POST">
                                @csrf
                                @method('PUT')
                                @include('admin.halaman._form')
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('admin.halaman.index') }}" class="btn btn-secondary">Batal</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
