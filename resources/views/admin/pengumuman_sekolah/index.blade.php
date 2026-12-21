@extends('layout_adm.app')

@section('title', 'Pengumuman Sekolah')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .modal .note-editor.note-frame { border-radius: 10px; border-color: #dbe3ee; }
    .modal .note-editor .note-toolbar { border-radius: 9px 9px 0 0; }
    .modal .note-editor .note-editable { min-height: 160px; }
    .pn-thumb { width: 86px; height: 60px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.15); background: #f1f5f9; }
    .pn-thumb-btn { padding: 0; border: 0; background: none; line-height: 0; cursor: zoom-in; border-radius: 8px; transition: transform .2s ease; }
    .pn-thumb-btn:hover { transform: scale(1.05); }
    .pn-preview-img { max-width: 100%; max-height: 78vh; border-radius: 10px; box-shadow: 0 12px 32px rgba(0,0,0,.2); }
    .pn-pdf-thumb { width: 86px; height: 60px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px;
        background: linear-gradient(135deg, #fff1f1, #ffe3e3); color: #d32f2f; font-size: 26px; box-shadow: 0 2px 8px rgba(0,0,0,.12); }
    .pn-status-pills { display: flex; flex-wrap: wrap; gap: 10px; }
    .pn-status-pills label { margin: 0; cursor: pointer; }
    .pn-status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .pn-status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; font-size: 13px; transition: .15s; }
    .pn-status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .pn-status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }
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
                            <h5 class="m-b-10">Pengumuman Sekolah</h5>
                            <p class="m-b-0">Kelola pengumuman resmi sekolah berupa gambar dan PDF untuk halaman Informasi &rarr; Pengumuman</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Berita &amp; Informasi</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.pengumuman-sekolah.index') }}">Pengumuman Sekolah</a></li>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPengumumanModal">
                                    <i class="fa fa-plus"></i> Tambah Pengumuman
                                </button>
                                <a href="{{ route('pengumuman') }}" target="_blank" class="btn btn-outline-primary btn-sm">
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
                                <i class="fa fa-info-circle"></i> Pengumuman berstatus <strong>Publish</strong> otomatis tampil di halaman publik <strong>Pengumuman</strong>. Setiap pengumuman dapat memiliki beberapa lampiran gambar (JPG, PNG, WEBP) dan PDF sekaligus.
                            </div>

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Lampiran</th>
                                                <th>Judul &amp; Deskripsi</th>
                                                <th>Tanggal</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($items as $item)
                                                @php
                                                    $files = $item->files_list;
                                                    $firstImage = collect($files)->first(fn ($f) => \App\Models\PengumumanSekolah::isImage($f));
                                                @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        @if ($firstImage)
                                                            <button type="button" class="pn-thumb-btn" title="Lihat gambar"
                                                                    data-bs-toggle="modal" data-bs-target="#imagePreviewModal"
                                                                    data-image-url="{{ $item->getFileUrl($firstImage) }}"
                                                                    data-image-title="{{ $item->judul }}">
                                                                <img src="{{ $item->getFileUrl($firstImage) }}" alt="{{ $item->judul }}" class="pn-thumb">
                                                            </button>
                                                        @elseif ($item->pdf_count > 0)
                                                            <a href="{{ $item->getFileUrl(collect($files)->first()) }}" target="_blank" rel="noopener" class="pn-pdf-thumb" title="Lihat PDF">
                                                                <i class="fa fa-file-pdf-o"></i>
                                                            </a>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->judul }}</strong>
                                                        @if ($item->deskripsi)
                                                            <div class="small text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 90) }}</div>
                                                        @endif
                                                        <div class="mt-1">
                                                            @if ($item->image_count > 0)
                                                                <span class="badge badge-info"><i class="fa fa-picture-o"></i> {{ $item->image_count }} Gambar</span>
                                                            @endif
                                                            @if ($item->pdf_count > 0)
                                                                <span class="badge badge-danger"><i class="fa fa-file-pdf-o"></i> {{ $item->pdf_count }} PDF</span>
                                                            @endif
                                                            @if (count($files) === 0)
                                                                <span class="badge badge-light border">Tanpa Lampiran</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>{{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}</td>
                                                    <td>
                                                        <span class="badge {{ $item->status === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ $item->status === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.pengumuman-sekolah.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Jadikan Pending' : 'Publish' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editPengumumanModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.pengumuman-sekolah.destroy', ['id' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus pengumuman ini beserta semua lampirannya?"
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
                                        <div class="text-center text-muted py-4">Belum ada data pengumuman sekolah.</div>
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

    <div class="modal fade info-modal" id="addPengumumanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.pengumuman-sekolah.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Pengumuman Sekolah</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.pengumuman_sekolah._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addPengumumanModal'])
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
        <div class="modal fade info-modal" id="editPengumumanModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.pengumuman-sekolah.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Pengumuman Sekolah</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.pengumuman_sekolah._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editPengumumanModal' . $item->id])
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
                    <img id="imagePreviewSrc" src="" alt="" class="pn-preview-img">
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
            jQuery(scope).find('.pengumuman-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 200,
                    dialogsInBody: true,
                    placeholder: 'Tuliskan isi atau keterangan pengumuman...',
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

        // Inisialisasi editor saat modal dibuka agar ukuran toolbar & area ketik akurat
        document.querySelectorAll('.info-modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () {
                initEditors(modal);
            });
        });

        // Sinkronkan konten Summernote ke textarea sebelum form dikirim
        document.addEventListener('submit', function (e) {
            if (!window.jQuery || !jQuery.fn.summernote) return;
            jQuery(e.target).find('.pengumuman-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) {
                    $el.val($el.summernote('code'));
                }
            });
        });

        // Preview gambar lampiran dalam modal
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

        var target = @json($openModal ?: (request('tambah') ? 'addPengumumanModal' : (request('edit') ? 'editPengumumanModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
