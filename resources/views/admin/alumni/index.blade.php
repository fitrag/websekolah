@extends('layout_adm.app')

@section('title', 'Alumni')

@push('css')
<style>
    .alumni-thumb { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; box-shadow: 0 2px 8px rgba(0,0,0,.18); background: #eef2f7; }
    .status-badge { display: inline-block; background: #eaf3ff; color: #1f6fd1; border-radius: 20px; padding: 3px 10px; font-size: 11.5px; font-weight: 600; }
    .src-badge { display: inline-block; border-radius: 20px; padding: 2px 9px; font-size: 11px; font-weight: 600; }
    .src-siswa { background: #fff3e0; color: #c05600; border: 1px solid #ffd8a8; }
    .src-admin { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .share-link-box { background: linear-gradient(135deg, #f4f9ff 0%, #ffffff 80%); border: 1px solid #d5e5fb; border-radius: 12px; padding: 14px 18px; margin-bottom: 16px; }
    .share-link-box label { font-weight: 700; font-size: 13px; color: #1e3a5f; margin-bottom: 6px; display: block; }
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
                            <h5 class="m-b-10">Alumni</h5>
                            <p class="m-b-0">Kelola data &amp; testimoni alumni serta bagikan link pengisian mandiri untuk siswa/lulusan</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                            <li class="breadcrumb-item"><a href="#">Kesiswaan</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.alumni.index') }}">Alumni</a></li>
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
                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addAlumniModal">
                                    <i class="fa fa-plus"></i> Tambah Alumni
                                </button>
                                <a href="{{ route('alumni.public') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="fa fa-external-link"></i> Lihat Halaman Publik Alumni
                                </a>
                            </div>

                            <div class="card-block">
                                @if (session('status'))
                                    <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                                @endif

                                @if ($pendingCount > 0)
                                    <div class="alert alert-warning" role="alert">
                                        <i class="fa fa-clock-o"></i> Terdapat <strong>{{ $pendingCount }}</strong> kiriman data alumni berstatus <strong>Pending</strong> yang menunggu persetujuan untuk tampil di website.
                                    </div>
                                @endif

                                {{-- Box Link Pengisian Mandiri untuk Siswa / Lulusan --}}
                                @if ($formToken)
                                    @php $shareUrl = route('alumni.form', ['token' => $formToken]); @endphp
                                    <div class="share-link-box">
                                        <label for="alumniShareUrl">
                                            <i class="fa fa-share-alt text-primary"></i> Link Pengisian Mandiri Alumni (Bagikan ke Siswa / Grup Lulusan)
                                        </label>
                                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                                            <input type="text" id="alumniShareUrl" class="form-control form-control-sm flex-grow-1" style="min-width: 240px; background: #fff;" value="{{ $shareUrl }}" readonly>
                                            <button type="button" class="btn btn-primary btn-sm" id="btnCopyAlumniLink">
                                                <i class="fa fa-copy"></i> Salin Link
                                            </button>
                                            <a href="{{ $shareUrl }}" target="_blank" class="btn btn-info btn-sm">
                                                <i class="fa fa-external-link"></i> Buka Form
                                            </a>
                                            <form action="{{ route('admin.alumni.reset-link') }}" method="POST" class="d-inline"
                                                  data-confirm="Buat link pengisian baru? Link lama tidak lagi bisa diakses oleh siswa."
                                                  data-confirm-item="Reset Link Form Alumni">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-secondary btn-sm" title="Nonaktifkan link lama & buat token baru">
                                                    <i class="fa fa-refresh"></i> Reset Link
                                                </button>
                                            </form>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            Setiap data yang dikirim siswa lewat link ini otomatis masuk dengan status <b>Pending</b> agar bisa diperiksa admin sebelum dipublikasikan.
                                        </small>
                                    </div>
                                @endif

                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Foto</th>
                                                <th>Nama &amp; Jurusan</th>
                                                <th>Angkatan</th>
                                                <th>Status Kerja &amp; Instansi</th>
                                                <th>Pesan</th>
                                                <th>Sumber</th>
                                                <th>Status</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($alumni as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        <img src="{{ $item->foto_url ?? asset('images/avtr.jpg') }}" alt="{{ $item->nama }}" class="alumni-thumb">
                                                    </td>
                                                    <td>
                                                        <strong>{{ $item->nama }}</strong>
                                                        @if ($item->jurusan)
                                                            <br><small class="text-muted">{{ $item->jurusan->name }}</small>
                                                        @endif
                                                        @if ($item->no_hp)
                                                            <br><small class="text-info"><i class="fa fa-whatsapp"></i> {{ $item->no_hp }}</small>
                                                        @endif
                                                    </td>
                                                    <td data-order="{{ $item->angkatan }}">{{ $item->angkatan }}</td>
                                                    <td>
                                                        <span class="status-badge">{{ $item->status_kerja }}</span>
                                                        @if ($item->instansi)
                                                            <br><small class="text-muted">{{ $item->instansi }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ \Illuminate\Support\Str::limit($item->pesan, 55) }}</td>
                                                    <td>
                                                        <span class="src-badge {{ ($item->sumber ?? 'admin') === 'siswa' ? 'src-siswa' : 'src-admin' }}">
                                                            {{ ($item->sumber ?? 'admin') === 'siswa' ? 'Input Siswa' : 'Admin' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ ($item->status ?? 'publish') === 'publish' ? 'bg-success badge-success' : 'bg-warning badge-warning text-dark' }}">
                                                            {{ ($item->status ?? 'publish') === 'publish' ? 'Publish' : 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center text-nowrap">
                                                        <form action="{{ route('admin.alumni.status', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="{{ ($item->status ?? 'publish') === 'publish' ? 'Jadikan Pending' : 'Publish ke Website' }}">
                                                                <i class="fa fa-paper-plane"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-primary btn-sm" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editAlumniModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.alumni.destroy', ['alumni' => $item->id]) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus data alumni ini?"
                                                              data-confirm-item="{{ $item->nama }} ({{ $item->angkatan }})">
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
    <div class="modal fade info-modal" id="addAlumniModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.alumni.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Data Alumni</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        @include('admin.alumni._form', ['item' => null, 'jurusans' => $jurusans, 'uid' => 'add', 'useOld' => $openModal === 'addAlumniModal'])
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
    @foreach ($alumni as $item)
        <div class="modal fade info-modal" id="editAlumniModal{{ $item->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.alumni.update', ['id' => $item->id]) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data Alumni</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            @include('admin.alumni._form', ['item' => $item, 'jurusans' => $jurusans, 'uid' => 'e' . $item->id, 'useOld' => $openModal === 'editAlumniModal' . $item->id])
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
        document.querySelectorAll('.pesan-field').forEach(function (ta) {
            var out = ta.parentNode.querySelector('.pesan-count');
            function upd() { if (out) out.textContent = ta.value.length; }
            ta.addEventListener('input', upd); upd();
        });

        var copyBtn = document.getElementById('btnCopyAlumniLink');
        var urlInput = document.getElementById('alumniShareUrl');
        if (copyBtn && urlInput) {
            copyBtn.addEventListener('click', function () {
                var val = urlInput.value;
                function markCopied() {
                    var orig = copyBtn.innerHTML;
                    copyBtn.innerHTML = '<i class="fa fa-check"></i> Tersalin!';
                    copyBtn.classList.remove('btn-primary');
                    copyBtn.classList.add('btn-success');
                    setTimeout(function () {
                        copyBtn.innerHTML = orig;
                        copyBtn.classList.remove('btn-success');
                        copyBtn.classList.add('btn-primary');
                    }, 1800);
                }
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(val).then(markCopied).catch(function () {
                        urlInput.select();
                        document.execCommand('copy');
                        markCopied();
                    });
                } else {
                    urlInput.select();
                    document.execCommand('copy');
                    markCopied();
                }
            });
        }

        var target = @json($openModal ?: (request('tambah') ? 'addAlumniModal' : (request('edit') ? 'editAlumniModal' . (int) request('edit') : null)));
        window.addEventListener('load', function () {
            var el = target && document.getElementById(target);
            if (el && window.bootstrap) new bootstrap.Modal(el).show();
        });
    })();
</script>
@endpush
