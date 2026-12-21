@extends('layout_adm.app')

@section('title', 'Akreditasi & Penghargaan')

@push('css')
<style>
    .ak-thumb { width: 64px; height: 48px; border-radius: 8px; object-fit: cover; background: #f1f5f9; box-shadow: 0 2px 6px rgba(0,0,0,.14); }
    .ak-thumb-empty { width: 64px; height: 48px; border-radius: 8px; background: #f4f7fb; color: #64748b; display: inline-flex; align-items: center; justify-content: center; font-size: 18px; border: 1px solid #e2e8f0; }
    .ak-cat-badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
    .ak-cat-akreditasi { background: #e3f9f1; color: #14916a; border: 1px solid #a7ebd4; }
    .ak-cat-penghargaan { background: #fff4de; color: #b87503; border: 1px solid #ffdca0; }
    .ak-grade-pill { display: inline-block; padding: 3px 10px; border-radius: 8px; background: #eaf3ff; color: #1f6fd1; font-weight: 700; font-size: 12px; }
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
                            <h5 class="m-b-10">Akreditasi &amp; Penghargaan</h5>
                            <p class="m-b-0">Kelola sertifikat akreditasi sekolah, nomor SK, dan daftar penghargaan yang tampil di web</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Master</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.akreditasi.index') }}">Akreditasi</a></li>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAkreditasiModal">
                                    <i class="fa fa-plus"></i> Tambah Data
                                </button>
                                <a href="{{ route('akreditasi') }}" target="_blank" class="btn btn-outline-primary btn-sm">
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
                                                <th>Sertifikat</th>
                                                <th>Judul &amp; Lembaga</th>
                                                <th>Jenis</th>
                                                <th>Peringkat &amp; Nilai</th>
                                                <th>SK / Tahun</th>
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
                                                        @if ($item->gambar_url)
                                                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="ak-thumb">
                                                        @else
                                                            <span class="ak-thumb-empty" title="Belum ada gambar">
                                                                <i class="fa {{ $item->kategori === 'penghargaan' ? 'fa-trophy' : 'fa-certificate' }}"></i>
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->judul }}</strong>
                                                        @if ($item->lembaga)
                                                            <br><small class="text-muted">{{ $item->lembaga }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="ak-cat-badge ak-cat-{{ $item->kategori }}">
                                                            {{ $item->kategori_label }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($item->peringkat)
                                                            <span class="ak-grade-pill">{{ $item->peringkat }}</span>
                                                        @endif
                                                        @if ($item->nilai)
                                                            <br><small class="text-muted">Nilai: {{ $item->nilai }}</small>
                                                        @endif
                                                        @if (!$item->peringkat && !$item->nilai)
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($item->nomor_sk)
                                                            <small class="d-block">{{ $item->nomor_sk }}</small>
                                                        @endif
                                                        @if ($item->tahun || $item->masa_berlaku)
                                                            <small class="text-muted">
                                                                {{ collect([$item->tahun, $item->masa_berlaku])->filter()->implode(' • ') }}
                                                            </small>
                                                        @endif
                                                        @if (!$item->nomor_sk && !$item->tahun && !$item->masa_berlaku)
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">{{ $item->urutan }}</td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ $item->status === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.akreditasi.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Jadikan Pending' : 'Publish ke Halaman' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editAkreditasiModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.akreditasi.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus data akreditasi/penghargaan ini?"
                                                              data-confirm-item="{{ $item->judul }}">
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
    <div class="modal fade info-modal" id="addAkreditasiModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.akreditasi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Akreditasi &amp; Penghargaan</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.akreditasi._form', [
                            'item'       => null,
                            'categories' => $categories,
                            'uid'        => 'add',
                            'useOld'     => $openModal === 'addAkreditasiModal',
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

    {{-- Modal edit --}}
    @foreach ($items as $item)
        <div class="modal fade info-modal" id="editAkreditasiModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.akreditasi.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Akreditasi &amp; Penghargaan</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.akreditasi._form', [
                                'item'       => $item,
                                'categories' => $categories,
                                'uid'        => 'e' . $item->id,
                                'useOld'     => $openModal === 'editAkreditasiModal' . $item->id,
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
        var target = @json($openModal ?: (request('tambah') ? 'addAkreditasiModal' : (request('edit') ? 'editAkreditasiModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
