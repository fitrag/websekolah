@extends('layout_adm.app')

@section('title','Tambah')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Tambah Data Slider</h5>
                        <p class="m-b-0">Halaman untuk menambah slider</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.coursels') }}">Slider</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.coursels.tambah') }}">Tambah</a></li>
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
                    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

                    <div class="card">
                        <div class="card-header">
                            <h5>Isilah data dengan lengkap</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ url('admin/admin/coursels/store') }}" method="post" autocapitalize="off" enctype="multipart/form-data">
                                @csrf
                                @include('admin.coursel._form')
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('admin.coursels') }}" class="btn btn-secondary">Batal</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
