@extends('layout_adm.app')

@section('title', 'Ekstrakurikuler')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .eskul-thumb { width: 96px; height: 64px; object-fit: cover; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.15); }
    .thumb-wrap { position: relative; display: inline-block; }
    .thumb-wrap .count { position: absolute; right: -6px; bottom: -6px; background: #4099ff; color: #fff; font-size: 11px; font-weight: 700;
        border-radius: 12px; padding: 1px 7px; box-shadow: 0 2px 6px rgba(0,0,0,.2); }
    .info-modal .modal-content { border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
    .info-modal .modal-header { padding: 18px 24px; border-bottom: 1px solid #eef1f6; background: #fff; align-items: center; }
    .info-modal .modal-title { font-weight: 600; margin: 0; }
    .info-modal .modal-title i { color: #4099ff; margin-right: 8px; }
    .info-modal .modal-header .close { margin: 0; padding: 0; width: 34px; height: 34px; border-radius: 50%; font-size: 24px; line-height: 1;
        background: #f1f4f9; opacity: 1; color: #6b7a90; }
    .info-modal .modal-header .close:hover { background: #ffe8ec; color: #d6334f; }
    .info-modal .modal-body { padding: 22px 24px; max-height: calc(100vh - 210px); overflow-y: auto; }
    .info-modal .modal-footer { padding: 14px 24px; border-top: 1px solid #eef1f6; background: #fafbfd; }
    .info-modal .form-label { font-weight: 500; margin-bottom: 6px; display: block; }
    .status-pills { display: flex; gap: 10px; }
    .status-pills label { margin: 0; cursor: pointer; }
    .status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 18px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; transition: .15s; }
    .status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }

    .eskul-berita-check {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin: 0;
        padding: 10px 14px;
        border: 1px solid #dbe3ee;
        border-radius: 12px;
        background: #f8fafc;
        cursor: pointer;
        user-select: none;
        transition: .15s;
    }
    .eskul-berita-check:hover {
        border-color: #4099ff;
        background: #f0f7ff;
    }
    .eskul-berita-check input[type=checkbox] {
        position: static !important;
        opacity: 1 !important;
        visibility: visible !important;
        width: 18px;
        height: 18px;
        margin: 2px 0 0 !important;
        flex: none;
        cursor: pointer;
        accent-color: #4099ff;
    }
    .eskul-berita-check strong {
        display: block;
        font-size: 13.5px;
        color: #1e293b;
    }
    .eskul-berita-check small {
        display: block;
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
        margin-top: 2px;
    }
    .note-editor.note-frame { border-radius: 10px; border-color: #dce3ec; overflow: hidden; }
    .note-modal, .note-popover { z-index: 1065 !important; }
    .note-modal-backdrop { z-index: 1060 !important; }
</style>
@endpush

@section('kontent')
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Ekstrakurikuler</h5>
                            <p class="m-b-0">Halaman untuk mengelola kegiatan Ekstrakurikuler</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Kesiswaan</a></li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.eskul.index') }}">Ekstrakurikuler</a>
                            </li>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEskulModal">
                                    <i class="fa fa-plus"></i> Tambah
                                </button>
                            </div>
                            <br>
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                            @endif

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Thumbnail</th>
                                                <th>Ekstrakurikuler</th>
                                                <th>Kegiatan</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($eskul as $item)
                                                @php $imgs = $item->images; @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        @if(count($imgs))
                                                            <span class="thumb-wrap">
                                                                <img src="{{ asset('images/eskul/' . $imgs[0]) }}" alt="{{ $item->eks->name ?? 'Eskul' }}" class="eskul-thumb"
                                                                     onerror="this.onerror=null;this.src='{{ asset('images/avtr.jpg') }}'">
                                                                @if(count($imgs) > 1)<span class="count">+{{ count($imgs) - 1 }}</span>@endif
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->eks->name ?? '-' }}</td>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(trim(strip_tags($item->kegiatan)), 85) }}
                                                        <div>
                                                            @if($item->embed_url)
                                                                <span class="badge badge-danger"><i class="fa fa-play"></i> Video</span>
                                                            @endif
                                                            @if($item->show_in_berita)
                                                                <span class="badge badge-info"><i class="fa fa-newspaper-o"></i> Tampil di Berita</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $item->status == 'publish' ? 'bg-success badge-success' : 'bg-danger badge-danger' }}">{{ $item->status }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editEskulModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.eskul.destroy', ['eskul' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus kegiatan ekstrakurikuler ini?"
                                                              data-confirm-item="{{ ($item->eks->name ?? 'Eskul') . ' — ' . \Illuminate\Support\Str::limit(trim(strip_tags($item->kegiatan)), 50) }}">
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

    {{-- Modal tambah --}}
    @php $openModal = session('open_modal'); @endphp
    <div class="modal fade info-modal" id="addEskulModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.eskul.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Data Ekstrakurikuler</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.eskul._form', ['item' => null, 'uid' => 'add', 'eksList' => $eksList, 'useOld' => $openModal === 'addEskulModal'])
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
    @foreach ($eskul as $item)
        <div class="modal fade info-modal" id="editEskulModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.eskul.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data Ekstrakurikuler</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.eskul._form', ['item' => $item, 'uid' => 'e' . $item->id, 'eksList' => $eksList, 'useOld' => $openModal === 'editEskulModal' . $item->id])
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
        // tampilkan input nama baru saat memilih "Ekstrakurikuler baru"
        document.querySelectorAll('.eks-select').forEach(function (sel) {
            var box = sel.parentNode.querySelector('.eks-baru');
            function toggle() {
                var isNew = sel.value === 'new';
                box.style.display = isNew ? '' : 'none';
                box.required = isNew;
                if (isNew) box.focus();
            }
            sel.addEventListener('change', toggle);
            box.required = sel.value === 'new';
        });

        function initEditors(scope) {
            if (!window.jQuery || !jQuery.fn.summernote) return;
            jQuery(scope).find('.eskul-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 200,
                    dialogsInBody: true,
                    placeholder: 'Tulis uraian lengkap kegiatan ekstrakurikuler...'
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
            jQuery(e.target).find('.eskul-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) {
                    $el.val($el.summernote('code'));
                }
            });
        });

        // buka modal otomatis: setelah validasi gagal, atau lewat ?tambah=1 / ?edit={id}
        var target = @json($openModal ?: (request('tambah') ? 'addEskulModal' : (request('edit') ? 'editEskulModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
