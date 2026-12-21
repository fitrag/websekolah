@extends('layout_adm.app')

@section('title', 'Berita')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .status-pills { display: flex; gap: 10px; }
    .status-pills label { margin: 0; cursor: pointer; }
    .status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 18px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; transition: .15s; }
    .status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }
    .berita-thumb { width: 120px; height: 72px; object-fit: cover; border-radius: 8px; background: #f1f5f9; box-shadow: 0 2px 8px rgba(0,0,0,.12); }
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
                            <h5 class="m-b-10">Berita</h5>
                            <p class="m-b-0">Halaman untuk mengelola halaman Berita</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item">
                                <a href="{{ url('home') }}"> <i class="fa fa-home"></i> </a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Berita &amp; Informasi</a>
                            </li>
                            <li class="breadcrumb-item">
                               <a href="{{ route('admin.berita.index') }}">Berita</a>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBeritaModal">
                                    <i class="fa fa-plus"></i> Tambah Berita
                                </button>
                            </div>
                            <br>
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                            @endif
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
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

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Title</th>
                                                <th>Slug</th>
                                                <th>Body</th>
                                                <th>Thumbnail</th>
                                                <th>Kategori</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($berita as $item)
                                                @php
                                                    $imgs = $item->gallery_images;
                                                    $firstImg = $imgs[0] ?? null;
                                                @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $item->title }}</td>
                                                    <td>{{ $item->slug }}</td>
                                                    <td>{{ \Illuminate\Support\Str::limit(trim(strip_tags($item->body)), 40) }}</td>
                                                    <td class="py-1">
                                                        @if ($firstImg)
                                                            <span class="position-relative d-inline-block">
                                                                <img src="{{ asset('images/berita/' . $firstImg) }}" alt="{{ $item->title }}" class="berita-thumb">
                                                                @if (count($imgs) > 1)
                                                                    <span class="badge badge-info" style="position: absolute; right: -6px; bottom: -6px;">+{{ count($imgs) - 1 }}</span>
                                                                @endif
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $item->categori->name ?? '-' }}</td>
                                                    <td>
                                                        @if ($item->status == 'publish')
                                                            <span class="badge bg-success badge-success">
                                                                {{ $item->status }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-danger badge-danger">
                                                                {{ $item->status }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <a href="{{ url('admin/publish/' . $item->id) }}" class="btn btn-success btn-sm" title="Publish">
                                                            <i class="fa fa-paper-plane"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editBeritaModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.berita.destroy', $item->id) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus berita ini?"
                                                              data-confirm-item="{{ $item->title }}">
                                                            @method('delete')
                                                            @csrf
                                                            <button class="btn btn-danger btn-sm" title="Hapus">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    @if ($berita->isEmpty())
                                        <div class="text-center text-muted py-4">Belum ada data berita.</div>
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

    {{-- Modal tambah berita --}}
    <div class="modal fade info-modal" id="addBeritaModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" autocapitalize="off">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-newspaper-o"></i> Tambah Data Berita</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.berita._form', ['item' => null, 'categori' => $categori, 'uid' => 'add', 'useOld' => $openModal === 'addBeritaModal'])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal edit (satu per berita) --}}
    @foreach ($berita as $item)
        <div class="modal fade info-modal" id="editBeritaModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.berita.update', $item->id) }}" method="POST" enctype="multipart/form-data" autocapitalize="off">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data Berita</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.berita._form', ['item' => $item, 'categori' => $categori, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editBeritaModal' . $item->id])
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
            jQuery(scope).find('.berita-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 240,
                    dialogsInBody: true,
                    placeholder: 'Tulis isi berita di sini...'
                });
            });
        }

        // Inisialisasi editor saat modal dibuka agar ukuran toolbar & area ketik akurat
        document.querySelectorAll('.info-modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () {
                initEditors(modal);
            });
        });

        // Sinkronkan konten Summernote sebelum submit form
        document.addEventListener('submit', function (e) {
            if (!window.jQuery || !jQuery.fn.summernote) return;
            jQuery(e.target).find('.berita-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) {
                    $el.val($el.summernote('code'));
                }
            });
        });

        // Buka modal otomatis: setelah validasi gagal, atau lewat ?tambah=1 / ?edit={id}
        var target = @json($openModal ?: (request('tambah') ? 'addBeritaModal' : (request('edit') ? 'editBeritaModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
