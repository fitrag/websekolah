@extends('layout_adm.app')

@section('title', 'Detail Komentar')

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Detail Komentar Berita</h5>
                        <p class="m-b-0">{{ $message->berita->title ?? 'Berita tidak ditemukan' }}</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.pesan.index') }}">Pesan Masuk</a></li>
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
                                <i class="fa fa-newspaper-o text-primary mr-1"></i>
                                @if($message->berita)
                                    <a href="{{ url('show/' . $message->berita->id) }}" target="_blank">{{ $message->berita->title }}</a>
                                @else
                                    Berita telah dihapus
                                @endif
                            </h5>
                            @if($message->berita)
                                <a href="{{ url('show/' . $message->berita->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-external-link"></i> Lihat Berita
                                </a>
                            @endif
                        </div>
                        <div class="card-block">
                            @if($message->parent)
                                <div class="alert alert-light border mb-3">
                                    <small class="text-muted d-block mb-1"><i class="fa fa-reply"></i> Membalas komentar dari <strong>{{ $message->parent->nama }}</strong>:</small>
                                    <div>{{ $message->parent->komentar }}</div>
                                </div>
                            @endif

                            <div class="media m-b-20">
                                <div class="d-flex align-items-center justify-content-center text-white m-r-15"
                                     style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#7367f0,#9e95f5);font-weight:700;font-size:18px;flex:none;">
                                    {{ strtoupper(substr($message->nama, 0, 1)) }}
                                </div>
                                <div class="media-body">
                                    <h6 class="m-b-0">{{ $message->nama }}</h6>
                                    @if($message->email)
                                        <div class="small"><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
                                    @endif
                                    <small class="text-muted">{{ $message->created_at?->translatedFormat('l, d F Y H:i') }} ({{ $message->created_at?->diffForHumans() }})</small>
                                </div>
                            </div>

                            <div class="p-3 border rounded bg-light" style="white-space:pre-line;line-height:1.7">{{ $message->komentar }}</div>

                            @if($message->replies->count() > 0)
                                <div class="m-t-25">
                                    <h6 class="font-weight-bold text-primary mb-2"><i class="fa fa-comments-o"></i> Balasan ({{ $message->replies->count() }})</h6>
                                    @foreach($message->replies as $reply)
                                        <div class="p-3 mb-2 border rounded bg-white">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong>{{ $reply->nama }}</strong>
                                                <small class="text-muted">{{ $reply->created_at?->diffForHumans() }}</small>
                                            </div>
                                            <div style="white-space:pre-line;">{{ $reply->komentar }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <hr class="my-4">

                            <form action="{{ route('admin.pesan.reply', ['id' => $message->id]) }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label for="komentar" class="font-weight-bold">Balas Komentar <small class="text-muted">(atas nama {{ auth()->user()->name }})</small></label>
                                    <textarea name="komentar" id="komentar" rows="3" class="form-control @error('komentar') is-invalid @enderror"
                                              placeholder="Tulis balasan untuk komentar ini..." required>{{ old('komentar') }}</textarea>
                                    @error('komentar')<div class="text-danger mt-1">{{ $message }}</div>@enderror
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fa fa-reply"></i> Kirim Balasan</button>
                            </form>

                            <div class="m-t-20 pt-3 border-top">
                                <form action="{{ route('admin.pesan.toggle', ['id' => $message->id]) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <button class="btn btn-outline-secondary"><i class="fa fa-envelope"></i> Tandai Belum Dibaca</button>
                                </form>
                                <form action="{{ route('admin.pesan.destroy', ['id' => $message->id]) }}" method="POST" class="d-inline"
                                      data-confirm="Apakah Anda yakin ingin menghapus komentar ini?"
                                      data-confirm-item="{{ $message->nama }}: {{ \Illuminate\Support\Str::limit($message->komentar, 60) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="fa fa-trash"></i> Hapus</button>
                                </form>
                                <a href="{{ route('admin.pesan.index') }}" class="btn btn-light">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
