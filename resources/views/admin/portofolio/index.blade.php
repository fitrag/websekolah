@extends('layout_adm.app')

@section('title', 'Portofolio')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .pf-thumb { width: 92px; height: 64px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
    .thumb-wrap { position: relative; display: inline-block; }
    .thumb-wrap .count { position: absolute; right: -6px; bottom: -6px; background: #4099ff; color: #fff; font-size: 11px; font-weight: 700;
        border-radius: 12px; padding: 1px 7px; box-shadow: 0 2px 6px rgba(0,0,0,.2); }
    .status-pills { display: flex; gap: 10px; }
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
                            <h5 class="m-b-10">Portofolio Sekolah</h5>
                            <p class="m-b-0">
                                Kelola karya siswa, fasilitas, prestasi, dan kegiatan yang tampil pada galeri portofolio
                                @if($userJurusan) &bull; Jurusan {{ $userJurusan->name }}@endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Master</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.portofolio.index') }}">Portofolio</a></li>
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
                            <div class="card-header">
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPortofolioModal">
                                    <i class="fa fa-plus"></i> Tambah Portofolio
                                </button>
                                <a href="{{ url('portofolio') }}#portfolio" target="_blank" class="btn btn-outline-primary">
                                    <i class="fa fa-external-link"></i> Lihat di Beranda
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
                                                <th>Judul &amp; Kategori</th>
                                                <th>Pembuat / Tahun</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($portofolios as $item)
                                                @php $imgs = $item->images; @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        <span class="thumb-wrap">
                                                            <img src="{{ $item->cover_url }}" alt="{{ $item->judul }}" class="pf-thumb">
                                                            @if(count($imgs) > 1)<span class="count">+{{ count($imgs) - 1 }}</span>@endif
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->judul }}</strong>
                                                        <div class="mt-1">
                                                            <span class="badge badge-info">{{ $item->kategori }}</span>
                                                            @if($item->jurusan)
                                                                <span class="badge badge-primary">{{ strtoupper($item->jurusan->slug ?: $item->jurusan->name) }}</span>
                                                            @endif
                                                            @if($item->embed_url)
                                                                <span class="badge badge-danger"><i class="fa fa-play"></i> Video</span>
                                                            @endif
                                                        </div>
                                                        <small class="text-muted d-block mt-1">
                                                            {{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($item->deskripsi), ENT_QUOTES, 'UTF-8')), 75) }}
                                                        </small>
                                                    </td>
                                                    <td>
                                                        {{ $item->pembuat ?: '-' }}
                                                        @if($item->tahun)<br><small class="text-muted">{{ $item->tahun }}</small>@endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-danger badge-danger' }}">
                                                            {{ $item->status }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.portofolio.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Ubah ke Pending' : 'Publish' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editPortofolioModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.portofolio.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus portofolio ini?"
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
    <div class="modal fade info-modal" id="addPortofolioModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.portofolio.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Data Portofolio</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.portofolio._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addPortofolioModal'])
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
    @foreach ($portofolios as $item)
        <div class="modal fade info-modal" id="editPortofolioModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.portofolio.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data Portofolio</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.portofolio._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editPortofolioModal' . $item->id])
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
            jQuery(scope).find('.portofolio-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 200,
                    dialogsInBody: true,
                    placeholder: 'Jelaskan karya, fasilitas, atau pencapaian ini...'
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
            jQuery(e.target).find('.portofolio-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) {
                    $el.val($el.summernote('code'));
                }
            });
        });

        var target = @json($openModal ?: (request('tambah') ? 'addPortofolioModal' : (request('edit') ? 'editPortofolioModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
