@extends('layout_adm.app')

@section('title', $cfg['label'])

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .kr-thumb { width: 86px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.15); background: #f1f5f9; }
    .kr-thumb-btn { padding: 0; border: 0; background: none; line-height: 0; cursor: zoom-in; border-radius: 8px; transition: transform .2s ease; }
    .kr-thumb-btn:hover { transform: scale(1.05); }
    .kr-noimg { width: 86px; height: 60px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;
        background: #f1f5f9; color: #b0bccb; font-size: 22px; }
    .kr-preview-img { max-width: 100%; max-height: 78vh; border-radius: 10px; box-shadow: 0 12px 32px rgba(0,0,0,.2); }
    .kr-status-pills { display: flex; flex-wrap: wrap; gap: 10px; }
    .kr-status-pills label { margin: 0; cursor: pointer; }
    .kr-status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .kr-status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; font-size: 13px; transition: .15s; }
    .kr-status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .kr-status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }
    .modal .note-editor.note-frame { border-radius: 10px; border-color: #dbe3ee; }
    .modal .note-editor .note-toolbar { border-radius: 9px 9px 0 0; }
    .modal .note-editor .note-editable { min-height: 160px; }
    .kr-file-box { border: 1px dashed #dbe3ee; border-radius: 10px; padding: 12px; background: #fafbfd; }
    .kr-file-preview { max-width: 100%; max-height: 120px; border-radius: 8px; border: 1px solid #e5e7eb; display: block; margin-bottom: 8px; }
</style>
@endpush

@section('kontent')
    @include('admin.partials.modal-style')
    @php $routePrefix = 'admin.' . $cfg['slug']; @endphp
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="page-header-title">
                            <h5 class="m-b-10">{{ $cfg['label'] }}</h5>
                            <p class="m-b-0">{{ $cfg['admin_description'] }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Kurikulum &amp; Sarpras</a></li>
                            <li class="breadcrumb-item"><a href="{{ route($routePrefix . '.index') }}">{{ $cfg['label'] }}</a></li>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addKurikulumModal">
                                    <i class="fa fa-plus"></i> Tambah {{ $cfg['label'] }}
                                </button>
                                <a href="{{ route($cfg['slug']) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-external-link"></i> Lihat Halaman Publik
                                </a>
                            </div>
                            <br>
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger mx-3" role="alert">
                                    <strong>Periksa kembali data yang diisi:</strong>
                                    <ul class="mb-0 mt-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="alert alert-info mx-3 mb-0" role="alert">
                                <i class="fa fa-info-circle"></i> Data berstatus <strong>Publish</strong> otomatis tampil di halaman publik <strong>{{ $cfg['label'] }}</strong>. Setiap data dapat memiliki gambar, deskripsi, dan lampiran PDF.
                            </div>

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Gambar</th>
                                                <th>Judul &amp; Keterangan</th>
                                                <th>Tanggal</th>
                                                <th>Lampiran</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        @if ($item->image_url)
                                                            <button type="button" class="kr-thumb-btn" title="Lihat gambar"
                                                                    data-bs-toggle="modal" data-bs-target="#imagePreviewModal"
                                                                    data-image-url="{{ $item->image_url }}"
                                                                    data-image-title="{{ $item->judul }}">
                                                                <img src="{{ $item->image_url }}" alt="{{ $item->judul }}" class="kr-thumb">
                                                            </button>
                                                        @else
                                                            <span class="kr-noimg"><i class="fa fa-picture-o"></i></span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->judul }}</strong>
                                                        @if ($item->subjudul)
                                                            <div class="small text-primary">{{ $item->subjudul }}</div>
                                                        @endif
                                                        @if ($item->deskripsi)
                                                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit(\App\Support\RichText::plain($item->deskripsi), 90) }}</div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}
                                                        <br><small class="text-muted">Urutan: {{ $item->urutan }}</small>
                                                    </td>
                                                    <td>
                                                        @if ($item->pdf_url)
                                                            <a href="{{ $item->pdf_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger" title="Buka PDF">
                                                                <i class="fa fa-file-pdf-o"></i> PDF
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ $item->status === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route($routePrefix . '.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Jadikan Pending' : 'Publish' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editKurikulumModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route($routePrefix . '.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus data ini beserta lampirannya?"
                                                              data-confirm-item="{{ $item->judul }}">
                                                            @method('delete') @csrf
                                                            <button class="btn btn-danger btn-sm" title="Hapus"><i class="fa fa-trash"></i></button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if ($items->isEmpty())
                                        <div class="text-center text-muted py-4">Belum ada data {{ $cfg['label'] }}.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @php $openModal = session('open_modal'); @endphp

    <div class="modal fade info-modal" id="addKurikulumModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route($routePrefix . '.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah {{ $cfg['label'] }}</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.kurikulum._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addKurikulumModal', 'cfg' => $cfg])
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
        <div class="modal fade info-modal" id="editKurikulumModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route($routePrefix . '.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit {{ $cfg['label'] }}</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.kurikulum._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editKurikulumModal' . $item->id, 'cfg' => $cfg])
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

    <div class="modal fade info-modal" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagePreviewTitle">Preview Gambar</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                </div>
                <div class="modal-body text-center bg-light">
                    <img id="imagePreviewSrc" src="" alt="" class="kr-preview-img">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    (function () {
        function initEditors(scope) {
            if (!window.jQuery || !jQuery.fn.summernote) return;
            jQuery(scope).find('.kurikulum-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 200,
                    dialogsInBody: true,
                    placeholder: 'Tuliskan keterangan atau deskripsi...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture']],
                        ['view', ['fullscreen', 'codeview']]
                    ]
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
            jQuery(e.target).find('.kurikulum-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) {
                    $el.val($el.summernote('code'));
                }
            });
        });

        var previewModal = document.getElementById('imagePreviewModal');
        if (previewModal) {
            previewModal.addEventListener('show.bs.modal', function (event) {
                var trigger = event.relatedTarget;
                if (!trigger) return;
                var src = trigger.getAttribute('data-image-url') || '';
                var title = trigger.getAttribute('data-image-title') || 'Preview Gambar';
                var img = previewModal.querySelector('#imagePreviewSrc');
                img.src = src;
                img.alt = title;
                previewModal.querySelector('#imagePreviewTitle').textContent = title;
            });
            previewModal.addEventListener('hidden.bs.modal', function () {
                previewModal.querySelector('#imagePreviewSrc').src = '';
            });
        }

        var target = @json($openModal ?: (request('tambah') ? 'addKurikulumModal' : (request('edit') ? 'editKurikulumModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
