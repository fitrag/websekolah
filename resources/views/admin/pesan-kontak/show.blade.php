@extends('layout_adm.app')

@section('title', 'Detail Pesan Kontak')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Detail Pesan Kontak</h5>
                        <p class="m-b-0">{{ \Illuminate\Support\Str::limit($message->subject, 90) }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.pesan-kontak.index') }}">Pesan Kontak</a></li>
                        <li class="breadcrumb-item"><a href="#!">Detail</a></li>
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

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="fa fa-envelope text-primary mr-1"></i>
                                {{ $message->subject }}
                            </h5>
                            <span class="badge {{ $message->read_at ? 'badge-secondary' : 'badge-danger' }}">
                                {{ $message->read_at ? 'Dibaca' : 'Baru' }}
                            </span>
                        </div>
                        <div class="card-block">
                            <div class="media m-b-20">
                                <div class="d-flex align-items-center justify-content-center text-white m-r-15"
                                     style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#4099ff,#6366f1);font-weight:700;font-size:18px;flex:none;">
                                    {{ strtoupper(substr(trim($message->name) ?: '?', 0, 1)) }}
                                </div>
                                <div class="media-body">
                                    <h6 class="m-b-0">{{ $message->name }}</h6>
                                    <div class="small"><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
                                    <small class="text-muted">
                                        {{ $message->created_at?->translatedFormat('l, d F Y H:i') }}
                                        ({{ $message->created_at?->diffForHumans() }})
                                    </small>
                                </div>
                            </div>

                            <div class="p-3 border rounded bg-light" style="white-space:pre-line;line-height:1.7">{{ $message->message }}</div>

                            <div class="m-t-20 pt-3 border-top d-flex flex-wrap align-items-center" style="gap:8px;">
                                <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}"
                                   class="btn btn-primary">
                                    <i class="fa fa-reply"></i> Balas via Email
                                </a>

                                <form action="{{ route('admin.pesan-kontak.toggle', ['id' => $message->id]) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <button class="btn btn-outline-secondary">
                                        <i class="fa fa-envelope"></i> Tandai {{ $message->read_at ? 'Belum Dibaca' : 'Sudah Dibaca' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.pesan-kontak.destroy', ['id' => $message->id]) }}" method="POST" class="d-inline"
                                      data-confirm="Apakah Anda yakin ingin menghapus pesan kontak ini?"
                                      data-confirm-item="{{ $message->name }}: {{ \Illuminate\Support\Str::limit($message->subject, 60) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="fa fa-trash"></i> Hapus</button>
                                </form>

                                <a href="{{ route('admin.pesan-kontak.index') }}" class="btn btn-light">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
