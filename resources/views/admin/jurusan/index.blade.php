@extends('layout_adm.app')

@section('title', 'Program Keahlian')

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .jur-thumb { width: 82px; height: 54px; object-fit: cover; border-radius: 8px; background: #eef2f7; box-shadow: 0 2px 6px rgba(0,0,0,.14); }
    .jur-thumb-empty { width: 82px; height: 54px; border-radius: 8px; background: #f4f7fb; color: #64748b; display: inline-flex; align-items: center; justify-content: center; border: 1px solid #e2e8f0; font-weight: 700; font-size: 12px; }
    .status-pills { display: flex; flex-wrap: wrap; gap: 10px; }
    .status-pills label { margin: 0; cursor: pointer; }
    .status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 16px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; font-size: 13px; transition: .15s; }
    .status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }
    .news-check-box { position: relative; display: flex; align-items: flex-start; gap: 10px; margin: 0; padding: 9px 12px; border: 1px solid #dbe3ee; border-radius: 10px; background: #f8fbff; cursor: pointer; }
    .news-check-box input { position: absolute; opacity: 0; pointer-events: none; }
    .news-check-ui { flex: 0 0 20px; width: 20px; height: 20px; margin-top: 2px; border-radius: 6px; border: 2px solid #b9c6d8; background: #fff; display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 11px; }
    .news-check-box input:checked + .news-check-ui { background: #4099ff; border-color: #4099ff; }
    .news-check-text strong { display: block; font-size: 12.5px; color: #2f3b4c; }
    .news-check-text small { display: block; font-size: 11px; color: #6b7a90; }
    .note-editor.note-frame { border-radius: 10px; border-color: #dce3ec; overflow: hidden; }
    .note-modal, .note-popover { z-index: 1065 !important; }
    .note-modal-backdrop { z-index: 1060 !important; }
</style>
@endpush

@section('kontent')
    @include('admin.partials.modal-style')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="page-header-title">
                            <h5 class="m-b-10">{{ $isAdmin ? 'Program Keahlian (Jurusan)' : 'Data Program Keahlian Saya' }}</h5>
                            <p class="m-b-0">
                                @if($isAdmin)
                                    Kelola daftar Program Keahlian yang tampil otomatis di menu P.Keahlian &amp; halaman profil jurusan
                                @else
                                    Anda mengelola profil Program Keahlian {{ strtoupper(auth()->user()->department()) }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Master</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.jurusan.index') }}">Program Keahlian</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="pcoded-inner-content">
            <div class="main-body">
                <div class="page-wrapper">
                    <div class="page-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        @if(!$isAdmin)
                            <div class="alert alert-info">
                                <i class="fa fa-info-circle"></i>
                                Akses Anda terbatas pada data program keahlian {{ strtoupper(auth()->user()->department()) }}.
                                Anda dapat mengubah, menambah (jika belum ada), dan menghapus data jurusan Anda sendiri.
                                Untuk menambah berita/kegiatan, gunakan tombol <strong>Kelola Kegiatan / Berita P. Keahlian</strong>.
                            </div>
                        @endif

                        <div class="card">
                            <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
                                @if($isAdmin || $jurusans->isEmpty())
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addJurusanModal">
                                        <i class="fa fa-plus"></i> Tambah Program Keahlian
                                    </button>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->hasAccess('jurusan-kegiatan'))
                                    <a href="{{ route('admin.jurusan-kegiatan.index') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fa fa-newspaper-o"></i> Kelola Kegiatan / Berita P. Keahlian
                                    </a>
                                @endif
                            </div>
                            <br>

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Foto</th>
                                                <th>Program Keahlian</th>
                                                <th>Kaprog &amp; Slug</th>
                                                <th>Tampil di Berita</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($jurusans as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        @if($item->gambar_url)
                                                            <img src="{{ $item->gambar_url }}" alt="{{ $item->name }}" class="jur-thumb">
                                                        @else
                                                            <span class="jur-thumb-empty">{{ $item->kode ?: strtoupper($item->slug) }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->name }}</strong>
                                                        @if($item->kode)<span class="badge badge-info ml-1">{{ $item->kode }}</span>@endif
                                                        <br><small class="text-muted">{{ \Illuminate\Support\Str::limit(trim(html_entity_decode(strip_tags($item->description), ENT_QUOTES, 'UTF-8')), 65) }}</small>
                                                    </td>
                                                    <td>
                                                        <span>{{ $item->kaprog ?: '-' }}</span><br>
                                                        <small class="text-muted">/{{ $item->slug }}</small>
                                                    </td>
                                                    <td>
                                                        @if($item->show_in_berita)
                                                            <span class="badge badge-primary">Tampil</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ ($item->status ?? 'publish') === 'publish' ? 'bg-success badge-success' : 'bg-secondary badge-secondary' }}">
                                                            {{ ($item->status ?? 'publish') === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <a href="{{ route('jurusan', $item->slug) }}" target="_blank" class="btn btn-info btn-sm" title="Lihat Halaman Publik">
                                                            <i class="fa fa-external-link"></i>
                                                        </a>
                                                        <form action="{{ route('admin.jurusan.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ ($item->status ?? 'publish') === 'publish' ? 'Jadikan Pending' : 'Publish' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editJurusanModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        @if($isAdmin || $item->slug === auth()->user()->department())
                                                            <form action="{{ route('admin.jurusan.destroy', ['jurusan' => $item->slug]) }}" class="d-inline" method="POST"
                                                                  data-confirm="{{ $isAdmin ? 'Apakah Anda yakin ingin menghapus program keahlian ini?' : 'Hapus data jurusan Anda? Profil jurusan akan hilang dari website publik sampai ditambahkan lagi.' }}"
                                                                  data-confirm-item="{{ $item->name }}">
                                                                @method('delete') @csrf
                                                                <button class="btn btn-danger btn-sm" title="Hapus"><i class="fa fa-trash"></i></button>
                                                            </form>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">
                                                        Data jurusan untuk {{ strtoupper(auth()->user()->department()) }} belum tersedia.
                                                    </td>
                                                </tr>
                                            @endforelse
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

    @if($isAdmin || $jurusans->isEmpty())
        <div class="modal fade info-modal" id="addJurusanModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.jurusan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Program Keahlian</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.jurusan._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addJurusanModal'])
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @foreach($jurusans as $item)
        <div class="modal fade info-modal" id="editJurusanModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.jurusan.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Program Keahlian</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.jurusan._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editJurusanModal' . $item->id])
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
            jQuery(scope).find('.jurusan-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 190,
                    dialogsInBody: true,
                    placeholder: 'Tuliskan profil lengkap program keahlian...'
                });
            });
        }

        document.querySelectorAll('.info-modal').forEach(function (modal) {
            modal.addEventListener('shown.bs.modal', function () { initEditors(modal); });
        });

        document.addEventListener('submit', function (e) {
            if (!window.jQuery || !jQuery.fn.summernote) return;
            jQuery(e.target).find('.jurusan-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) { $el.val($el.summernote('code')); }
            });
        });

        var target = @json($openModal ?: (request('tambah') ? 'addJurusanModal' : (request('edit') ? 'editJurusanModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
