@extends('layout_adm.app')

@section('title', 'Prakerin, Kunjungan & Magang (HKI)')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .hki-thumb { width: 86px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.15); background: #f1f5f9; }
    .thumb-wrap { position: relative; display: inline-block; }
    .thumb-wrap .count { position: absolute; right: -6px; bottom: -6px; background: #4099ff; color: #fff; font-size: 11px; font-weight: 700;
        border-radius: 12px; padding: 1px 7px; box-shadow: 0 2px 6px rgba(0,0,0,.2); }
    .jenis-badge { display: inline-block; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .jenis-prakerin { background: #eaf3ff; color: #1f6fd1; }
    .jenis-kunjungan-industri { background: #e3f9f1; color: #14916a; }
    .jenis-magang { background: #fff4de; color: #b87503; }
    .status-pills { display: flex; flex-wrap: wrap; gap: 10px; }
    .status-pills label { margin: 0; cursor: pointer; }
    .status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 18px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; transition: .15s; }
    .status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }
    .note-editor.note-frame { border-radius: 10px; border-color: #dce3ec; overflow: hidden; }
    .note-modal, .note-popover { z-index: 1065 !important; }
    .note-modal-backdrop { z-index: 1060 !important; }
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
                            <h5 class="m-b-10">Prakerin, Kunjungan Industri &amp; Magang</h5>
                            <p class="m-b-0">
                                Kelola kegiatan HKI sekolah yang tampil di menu Praktik Kerja Industri, Kunjungan Industri, dan Magang
                                @if($userJurusan) &bull; Jurusan {{ $userJurusan->name }}@endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">HKI</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.hki-kegiatan.index') }}">Kegiatan HKI</a></li>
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
                                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addHkiModal">
                                        <i class="fa fa-plus"></i> Tambah Kegiatan HKI
                                    </button>
                                    <a href="{{ route('admin.hki-kegiatan.index') }}" class="btn btn-sm {{ !$jenisFilter ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                                    @foreach ($types as $tKey => $tLabel)
                                        <a href="{{ route('admin.hki-kegiatan.index', ['jenis' => $tKey]) }}" class="btn btn-sm {{ $jenisFilter === $tKey ? 'btn-primary' : 'btn-outline-secondary' }}">
                                            {{ $tLabel }}
                                        </a>
                                    @endforeach
                                </div>
                                <div class="d-flex flex-wrap" style="gap: 6px;">
                                    <a href="{{ route('hki.prakerin') }}" target="_blank" class="btn btn-outline-primary btn-sm">Prakerin <i class="fa fa-external-link"></i></a>
                                    <a href="{{ route('hki.kunjungan') }}" target="_blank" class="btn btn-outline-primary btn-sm">Kunjungan <i class="fa fa-external-link"></i></a>
                                    <a href="{{ route('hki.magang') }}" target="_blank" class="btn btn-outline-primary btn-sm">Magang <i class="fa fa-external-link"></i></a>
                                </div>
                            </div>
                            <br>
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                            @endif

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Foto</th>
                                                <th>Judul &amp; Program</th>
                                                <th>Mitra &amp; Lokasi</th>
                                                <th>Periode / Peserta</th>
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
                                                            <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}" class="hki-thumb">
                                                            @if(count($imgs) > 1)<span class="count">{{ count($imgs) }}</span>@endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <strong>{{ \Illuminate\Support\Str::limit($item->judul, 48) }}</strong><br>
                                                        <span class="jenis-badge jenis-{{ $item->jenis }}">{{ $item->jenis_label }}</span>
                                                        @if($item->jurusan)<span class="badge badge-light border">{{ $item->jurusan->name }}</span>@endif
                                                    </td>
                                                    <td>
                                                        <span>{{ $item->mitra_industri ?: '-' }}</span>
                                                        @if ($item->lokasi)
                                                            <br><small class="text-muted">{{ $item->lokasi }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($item->tgl_mulai)
                                                            <small class="d-block">{{ $item->tgl_mulai->format('d M Y') }}@if($item->tgl_selesai) – {{ $item->tgl_selesai->format('d M Y') }}@endif</small>
                                                        @endif
                                                        <small class="text-muted">{{ collect([$item->tp, $item->peserta])->filter()->implode(' • ') ?: '-' }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ $item->status === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.hki-kegiatan.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Jadikan Pending' : 'Publish' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editHkiModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.hki-kegiatan.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus kegiatan HKI ini?"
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

    <div class="modal fade info-modal" id="addHkiModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.hki-kegiatan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Kegiatan HKI</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.hki.kegiatan._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addHkiModal'])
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
        <div class="modal fade info-modal" id="editHkiModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.hki-kegiatan.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Kegiatan HKI</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.hki.kegiatan._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editHkiModal' . $item->id])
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
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    (function () {
        function initEditors(scope) {
            if (!window.jQuery || !jQuery.fn.summernote) return;
            jQuery(scope).find('.hki-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 200,
                    dialogsInBody: true,
                    placeholder: 'Tuliskan deskripsi, jadwal, tujuan, atau laporan kegiatan HKI...'
                });
            });
        }

        document.querySelectorAll('.info-modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () {
                initEditors(modal);
            });
        });

        document.addEventListener('submit', function (e) {
            if (!window.jQuery || !jQuery.fn.summernote) return;
            jQuery(e.target).find('.hki-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) {
                    $el.val($el.summernote('code'));
                }
            });
        });

        var target = @json($openModal ?: (request('tambah') ? 'addHkiModal' : (request('edit') ? 'editHkiModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
