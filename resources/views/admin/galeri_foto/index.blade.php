@extends('layout_adm.app')

@section('title', 'Galeri Foto')

@push('css')
<style>
    .gf-thumb { width: 86px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.15); background: #f1f5f9; }
    .thumb-wrap { position: relative; display: inline-block; }
    .thumb-wrap .count { position: absolute; right: -6px; bottom: -6px; background: #4099ff; color: #fff; font-size: 11px; font-weight: 700;
        border-radius: 12px; padding: 1px 7px; box-shadow: 0 2px 6px rgba(0,0,0,.2); }
    .status-pills { display: flex; flex-wrap: wrap; gap: 10px; }
    .status-pills label { margin: 0; cursor: pointer; }
    .status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; font-size: 13px; transition: .15s; }
    .status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }
</style>
@endpush

@section('kontent')
    @include('admin.partials.modal-style')
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Galeri Foto Sekolah</h5>
                            <p class="m-b-0">Kelola album dokumentasi foto kegiatan sekolah untuk menu Informasi &rarr; Galeri Foto</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Berita &amp; Informasi</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.galeri-foto.index') }}">Galeri Foto</a></li>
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
                            <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addGaleriFotoModal">
                                    <i class="fa fa-plus"></i> Tambah Album Foto
                                </button>
                                <a href="{{ route('galeri_foto') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-external-link"></i> Lihat Halaman Publik
                                </a>
                            </div>
                            <br>
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                            @endif

                            <div class="alert alert-info mx-3 mb-0" role="alert">
                                <i class="fa fa-info-circle"></i> Halaman publik <strong>Galeri Foto</strong> otomatis menghimpun foto dari seluruh <strong>Berita</strong> berstatus Publish beserta album tambahan yang diunggah di sini.
                            </div>

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Cover</th>
                                                <th>Judul &amp; Kategori</th>
                                                <th>Tanggal</th>
                                                <th>Jumlah Foto</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                @php $imgs = $item->images; @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        <div class="thumb-wrap">
                                                            <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}" class="gf-thumb">
                                                            @if(count($imgs) > 1)<span class="count">{{ count($imgs) }}</span>@endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->judul }}</strong><br>
                                                        <span class="badge badge-info">{{ $item->kategori }}</span>
                                                    </td>
                                                    <td>{{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}</td>
                                                    <td><span class="badge badge-light border">{{ count($imgs) }} Foto</span></td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ $item->status === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.galeri-foto.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Jadikan Pending' : 'Publish' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editGaleriFotoModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.galeri-foto.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus album foto ini?"
                                                              data-confirm-item="{{ $item->judul }}">
                                                            @method('delete') @csrf
                                                            <button class="btn btn-danger btn-sm" title="Hapus"><i class="fa fa-trash"></i></button>
                                                        </form>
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

    @php $openModal = session('open_modal'); @endphp

    <div class="modal fade info-modal" id="addGaleriFotoModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.galeri-foto.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Album Galeri Foto</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.galeri_foto._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addGaleriFotoModal'])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @foreach ($items as $item)
        <div class="modal fade info-modal" id="editGaleriFotoModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.galeri-foto.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Album Galeri Foto</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.galeri_foto._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editGaleriFotoModal' . $item->id])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    (function () {
        var target = @json($openModal ?: (request('tambah') ? 'addGaleriFotoModal' : (request('edit') ? 'editGaleriFotoModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
