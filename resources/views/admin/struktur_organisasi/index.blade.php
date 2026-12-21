@extends('layout_adm.app')

@section('title', 'Struktur Organisasi')

@push('css')
<style>
    .so-thumb { width: 46px; height: 46px; border-radius: 50%; object-fit: cover; background: #eef2f7; box-shadow: 0 2px 8px rgba(0,0,0,.14); }
    .so-unit-icon { width: 46px; height: 46px; border-radius: 50%; background: #f1f5f9; color: #64748b; display: inline-flex; align-items: center; justify-content: center; font-size: 16px; border: 1px solid #e2e8f0; }
    .so-level-badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .so-level-1 { background: #e6f4f1; color: #0f766e; border: 1px solid #99d5c9; }
    .so-level-2 { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .so-level-3 { background: #e6f4f1; color: #0f766e; border: 1px solid #99d5c9; }
    .so-level-4 { background: #fdf2ed; color: #9a4b2c; border: 1px solid #eabfa8; }
    .so-level-5 { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .so-level-6 { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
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
                            <h5 class="m-b-10">Struktur Organisasi</h5>
                            <p class="m-b-0">Kelola jabatan, bidang, dan pejabat pada bagan Struktur Organisasi sekolah</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Master</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.struktur-organisasi.index') }}">Struktur Organisasi</a></li>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addStrukturModal">
                                    <i class="fa fa-plus"></i> Tambah Data
                                </button>
                                <a href="{{ route('struktur-organisasi') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-external-link"></i> Lihat Bagan Publik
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
                                                <th>Foto</th>
                                                <th>Jabatan &amp; Bidang</th>
                                                <th>Nama Pejabat</th>
                                                <th>Tingkatan Bagan</th>
                                                <th class="text-center">Urutan</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        @if ($item->foto_url)
                                                            <img src="{{ $item->foto_url }}" alt="{{ $item->nama ?? $item->jabatan }}" class="so-thumb">
                                                        @else
                                                            <span class="so-unit-icon" title="Tanpa foto"><i class="fa fa-sitemap"></i></span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->jabatan }}</strong>
                                                        @if ($item->bidang)
                                                            <br><small class="text-muted">{{ $item->bidang }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($item->nama)
                                                            <span>{{ $item->nama }}</span>
                                                            @if ($item->nip)
                                                                <br><small class="text-muted">NIP. {{ $item->nip }}</small>
                                                            @endif
                                                        @else
                                                            <span class="text-muted font-italic">Unit / Kelompok</span>
                                                        @endif
                                                    </td>
                                                    <td data-order="{{ $item->tingkat }}">
                                                        <span class="so-level-badge so-level-{{ $item->tingkat }}">
                                                            Level {{ $item->tingkat }} &bull; {{ $item->level_label }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">{{ $item->urutan }}</td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ $item->status === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.struktur-organisasi.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Jadikan Pending' : 'Publish ke Bagan' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editStrukturModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.struktur-organisasi.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus data struktur organisasi ini?"
                                                              data-confirm-item="{{ $item->jabatan }}{{ $item->bidang ? ' (' . $item->bidang . ')' : '' }}{{ $item->nama ? ' — ' . $item->nama : '' }}">
                                                            @method('delete')
                                                            @csrf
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

    {{-- Modal tambah --}}
    <div class="modal fade info-modal" id="addStrukturModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.struktur-organisasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Data Struktur Organisasi</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.struktur_organisasi._form', [
                            'item'   => null,
                            'levels' => $levels,
                            'uid'    => 'add',
                            'useOld' => $openModal === 'addStrukturModal',
                        ])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal edit (satu per data) --}}
    @foreach ($items as $item)
        <div class="modal fade info-modal" id="editStrukturModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.struktur-organisasi.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data Struktur Organisasi</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.struktur_organisasi._form', [
                                'item'   => $item,
                                'levels' => $levels,
                                'uid'    => 'e' . $item->id,
                                'useOld' => $openModal === 'editStrukturModal' . $item->id,
                            ])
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
        var target = @json($openModal ?: (request('tambah') ? 'addStrukturModal' : (request('edit') ? 'editStrukturModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
