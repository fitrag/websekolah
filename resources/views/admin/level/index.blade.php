@extends('layout_adm.app')

@section('title', 'Level Akses')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Level Akses</h5>
                        <p class="m-b-0">Atur level dan hak akses yang akan diberikan ke user</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.user.index') }}">Manajemen User</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.level.index') }}">Level Akses</a></li>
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
                            <a href="{{ route('admin.level.create') }}" class="btn btn-success">
                                <i class="fa fa-plus"></i> Tambah Level
                            </a>
                            <a href="{{ route('admin.user.index') }}" class="btn btn-outline-primary">
                                <i class="fa fa-users"></i> Daftar User
                            </a>
                        </div>
                        <div class="card-block table-border-style">
                            <div class="table-responsive">
                                <table id="example1" class="table table-sm table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama Level</th>
                                            <th>Slug</th>
                                            <th>Tipe Akses</th>
                                            <th>Jurusan</th>
                                            <th>Akses Halaman</th>
                                            <th>Jumlah User</th>
                                            <th>Deskripsi</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($levels as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->name }}</td>
                                                <td><code>{{ $item->slug }}</code></td>
                                                <td>
                                                    @if($item->type === 'admin')
                                                        <span class="badge badge-primary">Admin</span>
                                                    @else
                                                        <span class="badge badge-info">User Jurusan</span>
                                                    @endif
                                                </td>
                                                <td>{{ $item->department ? strtoupper($item->department) : '-' }}</td>
                                                <td>
                                                    @if($item->type === 'admin')
                                                        <span class="badge badge-success">Semua halaman</span>
                                                    @else
                                                        <span class="badge badge-secondary">Data Jurusan {{ strtoupper($item->department) }}</span>
                                                        @foreach($item->permissionLabels() as $label)
                                                            <span class="badge badge-light border">{{ $label }}</span>
                                                        @endforeach
                                                    @endif
                                                </td>
                                                <td>{{ $item->users_count }}</td>
                                                <td>{{ $item->description ?: '-' }}</td>
                                                <td class="text-center">
                                                    <a href="{{ route('admin.level.edit', ['id' => $item->id]) }}" class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    @if($item->slug !== 'admin')
                                                        <form action="{{ route('admin.level.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST" data-confirm="Apakah Anda yakin ingin menghapus level akses ini?" data-confirm-item="{{ $item->name }}">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="btn btn-danger btn-sm" title="Hapus">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
