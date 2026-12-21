@extends('layout_adm.app')

@section('title', 'Event Sekolah')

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
    .event-date-badge { display: inline-flex; align-items: center; gap: 6px; background: #eaf3ff; color: #1f6fd1;
        border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 600; white-space: nowrap; }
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
                            <h5 class="m-b-10">Event Sekolah</h5>
                            <p class="m-b-0">Halaman untuk mengelola agenda dan kegiatan Event Sekolah</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Berita &amp; Informasi</a></li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.event.index') }}">Event Sekolah</a>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEventModal">
                                    <i class="fa fa-plus"></i> Tambah Event
                                </button>
                            </div>
                            <br>
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                            @endif
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                            @endif

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Judul</th>
                                                <th>Isi</th>
                                                <th>Lokasi</th>
                                                <th>Tanggal Event</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($events as $item)
                                                @php $tgl = $item->tgl ? \Carbon\Carbon::parse($item->tgl) : null; @endphp
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <strong>{{ $item->judul }}</strong>
                                                        <br><small class="text-muted">{{ $item->slug }}</small>
                                                    </td>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit(trim(strip_tags($item->isi)), 60) }}
                                                        @if($item->image_count || $item->pdf_count)
                                                            <div class="mt-1">
                                                                @if($item->image_count)<span class="badge badge-light border"><i class="fa fa-image"></i> {{ $item->image_count }} Gambar</span>@endif
                                                                @if($item->pdf_count)<span class="badge badge-light border"><i class="fa fa-file-pdf-o text-danger"></i> {{ $item->pdf_count }} PDF</span>@endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td><i class="fa fa-map-marker text-danger"></i> {{ $item->lokasi }}</td>
                                                    <td data-order="{{ $tgl?->timestamp ?? 0 }}">
                                                        @if($tgl)
                                                            <span class="event-date-badge">
                                                                <i class="fa fa-calendar"></i> {{ $tgl->translatedFormat('d M Y, H:i') }}
                                                            </span>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $item->status == 'publish' ? 'bg-success badge-success' : 'bg-danger badge-danger' }}">
                                                            {{ $item->status }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <form action="{{ route('admin.event.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ $item->status === 'publish' ? 'Ubah ke Pending' : 'Publish Event' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editEventModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.event.destroy', ['event' => $item->slug]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus event ini?"
                                                              data-confirm-item="{{ $item->judul }}">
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
    <div class="modal fade info-modal" id="addEventModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data" autocapitalize="off">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-calendar-plus-o"></i> Tambah Data Event</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.event._form', ['item' => null, 'uid' => 'add', 'useOld' => $openModal === 'addEventModal'])
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal edit (satu per event) --}}
    @foreach ($events as $item)
        <div class="modal fade info-modal" id="editEventModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.event.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data" autocapitalize="off">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data Event</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.event._form', ['item' => $item, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editEventModal' . $item->id])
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
            jQuery(scope).find('.event-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) return;
                $el.data('summernote-init', true);
                $el.summernote({
                    height: 220,
                    dialogsInBody: true,
                    placeholder: 'Tulis deskripsi atau informasi lengkap mengenai event...'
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
            jQuery(e.target).find('.event-editor').each(function () {
                var $el = jQuery(this);
                if ($el.data('summernote-init')) {
                    $el.val($el.summernote('code'));
                }
            });
        });

        // Buka modal otomatis: setelah validasi gagal, atau lewat ?tambah=1 / ?edit={id}
        var target = @json($openModal ?: (request('tambah') ? 'addEventModal' : (request('edit') ? 'editEventModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
