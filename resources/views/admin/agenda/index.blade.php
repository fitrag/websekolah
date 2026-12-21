@extends('layout_adm.app')

@section('title', 'Agenda Sekolah')

@push('css')
<style>
    .ag-date-pill { display: inline-block; padding: 4px 10px; border-radius: 8px; background: #fff3ec; color: #d9480f; font-weight: 700; font-size: 12px; }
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
                            <h5 class="m-b-10">Agenda Sekolah</h5>
                            <p class="m-b-0">Kelola jadwal agenda kegiatan sekolah yang tampil pada menu Informasi &rarr; Agenda Sekolah</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Berita &amp; Informasi</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.agenda-sekolah.index') }}">Agenda Sekolah</a></li>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAgendaModal">
                                    <i class="fa fa-plus"></i> Tambah Agenda
                                </button>
                                <a href="{{ route('agenda') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-external-link"></i> Lihat Halaman Publik
                                </a>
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
                                                <th>Tanggal &amp; Waktu</th>
                                                <th>Judul Agenda &amp; Kategori</th>
                                                <th>Lokasi &amp; Unit</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td data-order="{{ $item->tgl_mulai?->format('Y-m-d') }}">
                                                        <span class="ag-date-pill">
                                                            {{ $item->tgl_mulai?->format('d M Y') }}@if($item->tgl_selesai && $item->tgl_selesai->ne($item->tgl_mulai)) – {{ $item->tgl_selesai->format('d M Y') }}@endif
                                                        </span>
                                                        @if ($item->waktu)
                                                            <br><small class="text-muted">{{ $item->waktu }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->judul }}</strong><br>
                                                        <span class="badge badge-info">{{ $item->kategori }}</span>
                                                    </td>
                                                    <td>
                                                        <span>{{ $item->lokasi ?: '-' }}</span>
                                                        @if ($item->penyelenggara)
                                                            <br><small class="text-muted">{{ $item->penyelenggara }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ $item->status === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.agenda-sekolah.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Jadikan Pending' : 'Publish' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editAgendaModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.agenda-sekolah.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus agenda ini?"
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

    <div class="modal fade info-modal" id="addAgendaModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.agenda-sekolah.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Agenda Sekolah</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.agenda._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addAgendaModal'])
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
        <div class="modal fade info-modal" id="editAgendaModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.agenda-sekolah.update', ['id' => $item->id]) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Agenda Sekolah</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.agenda._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editAgendaModal' . $item->id])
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
        var target = @json($openModal ?: (request('tambah') ? 'addAgendaModal' : (request('edit') ? 'editAgendaModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
