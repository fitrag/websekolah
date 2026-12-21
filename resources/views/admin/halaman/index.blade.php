@extends('layout_adm.app')

@section('title', 'Halaman Akses')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Halaman Akses</h5>
                        <p class="m-b-0">Kelola daftar halaman untuk menu sidebar dan pilihan akses pada Level</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.user.index') }}">Manajemen User</a></li>
                        <li class="breadcrumb-item"><a href="#!">Halaman Akses</a></li>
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
                            <a href="{{ route('admin.halaman.create') }}" class="btn btn-success">
                                <i class="fa fa-plus"></i> Tambah Halaman
                            </a>
                            <a href="{{ route('admin.level.index') }}" class="btn btn-outline-primary">
                                <i class="fa fa-lock"></i> Level Akses
                            </a>
                        </div>
                        <div class="card-block">
                            <div class="alert alert-info mb-3">
                                Halaman yang ditambahkan di sini langsung muncul di <b>menu sidebar</b> dan sebagai
                                <b>pilihan "Akses Halaman"</b> pada Level. Akses ke URL-nya otomatis dijaga sesuai izin level.
                                Pastikan URL mengarah ke route yang sudah ada.
                            </div>

                            @foreach($pages as $group => $items)
                                <h6 class="text-primary font-weight-bold mt-3 mb-2">{{ $group }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th style="width:60px">Urut</th>
                                                <th>Nama Halaman</th>
                                                <th>Kode</th>
                                                <th>URL</th>
                                                <th>Hak Akses</th>
                                                <th>Status</th>
                                                <th class="text-center" style="width:110px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($items as $item)
                                                <tr class="{{ $item->is_active ? '' : 'text-muted' }}">
                                                    <td>{{ $item->sort_order }}</td>
                                                    <td><i class="{{ $item->icon }}"></i> {{ $item->label }}</td>
                                                    <td><code>{{ $item->key }}</code></td>
                                                    <td>{{ $item->hasUrl() ? '/admin/' . $item->url : '-' }}</td>
                                                    <td>
                                                        @if($item->is_admin_only)
                                                            <span class="badge badge-primary">Khusus Admin</span>
                                                        @else
                                                            <span class="badge badge-info">Bisa diatur per level</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $item->is_active ? 'badge-success' : 'badge-secondary' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                                        @if($item->is_system)
                                                            <span class="badge badge-light border">Bawaan</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('admin.halaman.edit', ['id' => $item->id]) }}" class="btn btn-primary btn-sm" title="Edit"><i class="fa fa-pencil"></i></a>
                                                        @unless($item->is_system)
                                                            <form action="{{ route('admin.halaman.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST" data-confirm="Yakin ingin menghapus halaman ini? Izin pada semua level juga akan dihapus." data-confirm-item="{{ $item->label }}">
                                                                @method('delete')
                                                                @csrf
                                                                <button class="btn btn-danger btn-sm" title="Hapus"><i class="fa fa-trash"></i></button>
                                                            </form>
                                                        @endunless
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
