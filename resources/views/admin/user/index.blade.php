@extends('layout_adm.app')

@section('title', 'Manajemen User')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Manajemen User</h5>
                        <p class="m-b-0">Kelola akun admin dan user jurusan beserta level aksesnya</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                        </li>
                        <li class="breadcrumb-item"><a href="#!">Manajemen User</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.user.index') }}">User</a></li>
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
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <a href="{{ route('admin.user.create') }}" class="btn btn-success">
                                    <i class="fa fa-plus"></i> Tambah User
                                </a>
                                <a href="{{ route('admin.level.index') }}" class="btn btn-outline-primary">
                                    <i class="fa fa-shield"></i> Level Akses
                                </a>
                            </div>
                        </div>
                        <div class="card-block table-border-style">
                            <div class="table-responsive">
                                <table id="example1" class="table table-sm table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Level Akses</th>
                                            <th>Hak Akses</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $item)
                                            @php $level = $item->levelRef; @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->username }}</td>
                                                <td>{{ $item->email }}</td>
                                                <td>
                                                    <span class="badge {{ $level && $level->type === 'admin' ? 'badge-primary' : 'badge-info' }}">
                                                        {{ $level->name ?? $item->level }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($level && $level->type === 'admin')
                                                        Akses penuh (semua menu)
                                                    @elseif($level && $level->type === 'userjurusan')
                                                        Data jurusan {{ strtoupper($level->department ?? '-') }}
                                                        @foreach($level->permissionLabels() as $perm)
                                                            &bull; {{ $perm }}
                                                        @endforeach
                                                    @else
                                                        <span class="text-danger">Level tidak valid</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a href="{{ route('admin.user.edit', ['id' => $item->id]) }}" class="btn btn-primary btn-sm" title="Edit">
                                                        <i class="fa fa-pencil"></i>
                                                    </a>
                                                    @if($item->id !== auth()->id())
                                                        <form action="{{ route('admin.user.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST" data-confirm="Apakah Anda yakin ingin menghapus akun user ini?" data-confirm-item="{{ $item->name }} ({{ $item->username }})">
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
