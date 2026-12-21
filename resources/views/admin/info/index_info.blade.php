@extends('layout_adm.app')

@section('title', 'Informasi')

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
<style>
    .preview-img { width: 72px; height: 72px; object-fit: cover; cursor: pointer; border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.15); transition: transform .2s ease-in-out; }
    .preview-img:hover { transform: scale(1.08); }
    .info-modal .modal-content { border: 0; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
    .info-modal .modal-header { padding: 18px 24px; border-bottom: 1px solid #eef1f6; background: #fff; align-items: center; }
    .info-modal .modal-title { font-weight: 600; margin: 0; }
    .info-modal .modal-title i { color: #4099ff; margin-right: 8px; }
    .info-modal .modal-header .close { margin: 0; padding: 0; width: 34px; height: 34px; border-radius: 50%; font-size: 24px; line-height: 1;
        background: #f1f4f9; opacity: 1; color: #6b7a90; }
    .info-modal .modal-header .close:hover { background: #ffe8ec; color: #d6334f; }
    .info-modal .modal-body { padding: 22px 24px; }
    .info-modal .modal-footer { padding: 14px 24px; border-top: 1px solid #eef1f6; background: #fafbfd; }
    .info-modal .form-label { font-weight: 500; margin-bottom: 6px; display: block; }
    .status-pills { display: flex; gap: 10px; }
    .status-pills label { margin: 0; cursor: pointer; }
    .status-pills input { position: absolute; opacity: 0; pointer-events: none; }
    .status-pills span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 18px; border-radius: 30px;
        border: 1px solid #dbe3ee; background: #fff; color: #6b7a90; font-weight: 500; transition: .15s; }
    .status-pills input:checked + span.pub { background: #e3f9f1; border-color: #2ed8b6; color: #14916a; }
    .status-pills input:checked + span.pen { background: #fff4de; border-color: #ffb64d; color: #b87503; }
</style>
@endpush

@section('kontent')
    <div class="pcoded-content">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Informasi</h5>
                            <p class="m-b-0">Halaman untuk mengelola pop-up informasi di beranda</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <ul class="breadcrumb-title">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">Berita &amp; Informasi</a></li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.info.index') }}">Informasi</a>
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
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDataModal">
                                    <i class="fa fa-plus"></i> Tambah Data
                                </button>
                            </div>
                            <br>
                            @if (session('status'))
                                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                            @endif
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0 pl-3">
                                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="card-block table-border-style">
                                <div class="table-responsive">
                                    <table id="example1" class="table table-sm table-hover">
                                        <thead>
                                            <tr>
                                                <th>No.</th>
                                                <th>Foto</th>
                                                <th>Judul</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($info as $item)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td class="py-1">
                                                        <img src="{{ url('images/info', $item->gambar) }}" alt="{{ $item->judul }}" class="preview-img" data-bs-toggle="modal" data-bs-target="#imageModal" onclick="setImagePreview(this)">
                                                    </td>
                                                    <td>{{ $item->judul }}</td>
                                                    <td>
                                                        <span class="badge {{ $item->status == 'publish' ? 'bg-success badge-success' : 'bg-danger badge-danger' }}">{{ $item->status }}</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <form action="{{ route('admin.data.updateStatus', $item->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <button class="btn btn-success btn-sm" title="Ubah Status">
                                                                <i class="bi bi-send-fill"></i>
                                                            </button>
                                                        </form>
                                                        <button type="button" class="btn btn-sm btn-primary" title="Edit"
                                                                data-bs-toggle="modal" data-bs-target="#editDataModal{{ $item->id }}">
                                                            <i class="fa fa-pencil"></i>
                                                        </button>
                                                        <form action="{{ route('admin.info.destroy', $item->id) }}" class="d-inline" method="POST"
                                                              data-confirm="Apakah Anda yakin ingin menghapus informasi ini?"
                                                              data-confirm-item="{{ $item->judul }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button class="btn btn-sm btn-danger" title="Hapus">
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

    {{-- Modal pratinjau gambar besar --}}
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 shadow-none">
                <div class="modal-body text-center p-0">
                    <img id="modalPreviewImg" src="" class="img-fluid rounded" alt="Preview">
                </div>
            </div>
        </div>
    </div>

    {{-- Modal tambah --}}
    <div class="modal fade info-modal" id="addDataModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.info.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fa fa-plus-circle"></i> Tambah Data</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group mb-4">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" name="judul" id="judul" class="form-control" placeholder="contoh: Pengumuman PPDB 2026" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label">Gambar</label>
                            @include('admin.info._image_field', ['current' => null, 'required' => true])
                        </div>

                        <div class="form-group mb-0">
                            <label class="form-label">Status</label>
                            <div class="status-pills">
                                <label><input type="radio" name="status" value="publish" checked><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
                                <label><input type="radio" name="status" value="pending"><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
                            </div>
                        </div>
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
    @foreach ($info as $item)
        <div class="modal fade info-modal" id="editDataModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <form action="{{ route('admin.info.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title"><i class="fa fa-pencil"></i> Edit Data</h5>
                            <button type="button" class="close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group mb-4">
                                <label class="form-label">Judul</label>
                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Gambar</label>
                                @include('admin.info._image_field', ['current' => asset('images/info/' . $item->gambar), 'required' => false])
                            </div>

                            <div class="form-group mb-0">
                                <label class="form-label">Status</label>
                                <div class="status-pills">
                                    <label><input type="radio" name="status" value="publish" {{ $item->status == 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
                                    <label><input type="radio" name="status" value="pending" {{ $item->status == 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
                                </div>
                            </div>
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
    function setImagePreview(img) {
        document.getElementById('modalPreviewImg').src = img.src;
    }
</script>
@endpush
