@extends('layout_adm.app')

@section('title', 'Pesan Kontak')

@push('css')
<style>
    .pk-card { border: 0; border-radius: 14px; box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06); overflow: hidden; }
    .pk-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; padding: 16px 22px; background: #fafbfd; border-bottom: 1px solid #eef2f7; }
    .pk-toolbar-left, .pk-toolbar-right { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    .pk-btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; height: 36px; padding: 0 15px; border-radius: 9px; font-size: 13px; font-weight: 600; white-space: nowrap; border: 1px solid transparent; cursor: pointer; transition: all 0.18s ease; }
    .pk-btn-delete { background: #fff1f2; border-color: #fecdd3; color: #be123c; opacity: 0.65; }
    .pk-btn-delete:disabled { cursor: not-allowed; }
    .pk-btn-delete.is-active { opacity: 1; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-color: transparent; color: #fff; box-shadow: 0 6px 16px -4px rgba(220, 38, 38, 0.45); }
    .pk-count-pill { display: inline-flex; align-items: center; justify-content: center; min-width: 22px; height: 20px; padding: 0 7px; border-radius: 999px; font-size: 11.5px; font-weight: 700; background: rgba(190, 18, 60, 0.12); }
    .pk-btn-delete.is-active .pk-count-pill { background: rgba(255, 255, 255, 0.24); color: #fff; }
    .pk-btn-readall { background: #fff; border-color: #cbd5e1; color: #334155; }
    .pk-btn-readall:hover { border-color: #4099ff; color: #2563eb; background: #f0f7ff; }
    .pk-search { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .pk-search input, .pk-search select { height: 36px; border: 1px solid #d7dee8; border-radius: 9px; padding: 0 12px; font-size: 13px; background: #fff; }
    .pk-search input { min-width: 230px; }
    .pk-search button { height: 36px; border: 0; border-radius: 9px; padding: 0 16px; font-size: 13px; font-weight: 600; color: #fff; background: #2563eb; }
    .pk-check { width: 17px; height: 17px; margin: 0; cursor: pointer; accent-color: #2563eb; vertical-align: middle; }
    #pkTable { width: 100% !important; margin-top: 8px !important; }
    #pkTable thead th { font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; background: #f8fafc; border-top: 0; border-bottom: 1px solid #e2e8f0; padding: 11px 10px; }
    #pkTable tbody td { vertical-align: middle; padding: 12px 10px; border-color: #f1f5f9; }
    #pkTable tbody tr.is-unread td:first-child { box-shadow: inset 3px 0 0 #2563eb; }
    #pkTable tbody tr.is-selected { background-color: #eff6ff !important; }
    .pk-badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
    .pk-badge.baru { background: #fee2e2; color: #b91c1c; }
    .pk-badge.dibaca { background: #f1f5f9; color: #64748b; }
    .pk-sender-wrap { display: flex; align-items: center; gap: 10px; max-width: 230px; }
    .pk-avatar { width: 32px; height: 32px; flex: none; border-radius: 50%; background: linear-gradient(135deg, #4099ff, #6366f1); color: #fff; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
    .pk-sender-name { font-size: 13.5px; font-weight: 600; color: #0f172a; overflow-wrap: anywhere; word-break: break-word; }
    .pk-msg-cell { min-width: 260px; max-width: 460px; overflow-wrap: anywhere; word-break: break-word; white-space: normal; }
    .pk-msg-link { display: inline-block; color: #1e293b; font-size: 13.5px; line-height: 1.45; text-decoration: none; }
    .pk-msg-link:hover { color: #2563eb; }
    tr.is-unread .pk-msg-link { font-weight: 600; color: #0f172a; }
    .pk-msg-subject { display: block; font-weight: 700; margin-bottom: 2px; }
    .pk-actions { display: inline-flex; align-items: center; gap: 5px; }
    .pk-act-btn { width: 31px; height: 31px; padding: 0; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; }
</style>
@endpush

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Pesan Kontak</h5>
                        <p class="m-b-0">Pesan dari form kontak di website publik &bull; {{ $unread }} belum dibaca &bull; total {{ $total }} pesan</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="#!">Pesan Kontak</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">
                <div class="page-body">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if($errors->any())
                        <div class="alert alert-danger">
                            @foreach($errors->all() as $err)<div>{{ $err }}</div>@endforeach
                        </div>
                    @endif

                    <div class="card pk-card">
                        <div class="card-header pk-toolbar">
                            <div class="pk-toolbar-left">
                                <form id="pkBulkDeleteForm" action="{{ route('admin.pesan-kontak.bulk-destroy') }}" method="POST" class="d-inline"
                                      data-confirm="Apakah Anda yakin ingin menghapus pesan kontak yang dipilih?"
                                      data-confirm-title="Konfirmasi Hapus Massal"
                                      data-confirm-item="0 pesan terpilih">
                                    @csrf
                                    @method('DELETE')
                                    <div id="pkBulkInputs"></div>
                                    <button type="submit" id="pkBulkDeleteBtn" class="pk-btn pk-btn-delete" disabled>
                                        <i class="fa fa-trash"></i>
                                        Hapus Terpilih
                                        <span id="pkBulkCount" class="pk-count-pill">0</span>
                                    </button>
                                </form>

                                @if($unread > 0)
                                    <form action="{{ route('admin.pesan-kontak.read-all') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="pk-btn pk-btn-readall">
                                            <i class="fa fa-check-square-o"></i> Tandai Semua Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="pk-toolbar-right">
                                <form action="{{ route('admin.pesan-kontak.index') }}" method="GET" class="pk-search">
                                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, email, subjek, pesan...">
                                    <select name="status">
                                        <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua</option>
                                        <option value="belum" {{ $status === 'belum' ? 'selected' : '' }}>Belum dibaca</option>
                                        <option value="dibaca" {{ $status === 'dibaca' ? 'selected' : '' }}>Sudah dibaca</option>
                                    </select>
                                    <button type="submit"><i class="fa fa-search"></i> Cari</button>
                                </form>
                            </div>
                        </div>

                        <div class="card-block table-border-style">
                            <div class="table-responsive">
                                <table id="pkTable" class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width:38px;">
                                                <input type="checkbox" id="pkCheckAll" class="pk-check" title="Pilih semua">
                                            </th>
                                            <th style="width:54px;">No.</th>
                                            <th style="width:84px;">Status</th>
                                            <th>Pengirim</th>
                                            <th>Subjek &amp; Pesan</th>
                                            <th style="width:140px;">Waktu</th>
                                            <th class="text-center" style="width:120px;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($messages as $item)
                                            <tr class="{{ $item->read_at ? '' : 'is-unread' }}">
                                                <td class="text-center">
                                                    <input type="checkbox" class="pk-check pk-item-check" value="{{ $item->id }}" aria-label="Pilih pesan dari {{ $item->name }}">
                                                </td>
                                                <td>{{ $messages->firstItem() + $loop->index }}</td>
                                                <td>
                                                    @if($item->read_at)
                                                        <span class="pk-badge dibaca">Dibaca</span>
                                                    @else
                                                        <span class="pk-badge baru">Baru</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="pk-sender-wrap">
                                                        <span class="pk-avatar">{{ strtoupper(substr(trim($item->name) ?: '?', 0, 1)) }}</span>
                                                        <div>
                                                            <div class="pk-sender-name">{{ $item->name }}</div>
                                                            @if($item->email)
                                                                <small class="text-muted d-block" style="overflow-wrap:anywhere;">{{ $item->email }}</small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="pk-msg-cell">
                                                    <a href="{{ route('admin.pesan-kontak.show', ['id' => $item->id]) }}" class="pk-msg-link">
                                                        <span class="pk-msg-subject">{{ \Illuminate\Support\Str::limit($item->subject, 80) }}</span>
                                                        {{ \Illuminate\Support\Str::limit($item->message, 110) }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <div class="text-dark" style="font-size:13px;">{{ $item->created_at?->translatedFormat('d M Y H:i') ?? '-' }}</div>
                                                    <small class="text-muted">{{ $item->created_at?->diffForHumans() }}</small>
                                                </td>
                                                <td class="text-center text-nowrap">
                                                    <div class="pk-actions">
                                                        <a href="{{ route('admin.pesan-kontak.show', ['id' => $item->id]) }}" class="btn btn-primary btn-sm pk-act-btn" title="Baca pesan"><i class="fa fa-eye"></i></a>
                                                        <form action="{{ route('admin.pesan-kontak.toggle', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-info btn-sm pk-act-btn" title="{{ $item->read_at ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}">
                                                                <i class="fa {{ $item->read_at ? 'fa-envelope' : 'fa-envelope-open' }}"></i>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('admin.pesan-kontak.destroy', ['id' => $item->id]) }}" method="POST" class="d-inline"
                                                              data-confirm="Apakah Anda yakin ingin menghapus pesan kontak ini?"
                                                              data-confirm-item="{{ $item->name }}: {{ \Illuminate\Support\Str::limit($item->subject, 60) }}">
                                                            @csrf @method('DELETE')
                                                            <button class="btn btn-danger btn-sm pk-act-btn" title="Hapus"><i class="fa fa-trash"></i></button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center text-muted py-4">
                                                    <i class="fa fa-inbox" style="font-size:26px;"></i>
                                                    <div class="mt-2">Belum ada pesan kontak{{ $q !== '' || $status !== 'semua' ? ' yang cocok dengan filter' : '' }}.</div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if($messages->hasPages())
                                <div class="d-flex justify-content-center mt-3">
                                    {{ $messages->onEachSide(1)->links('pagination::bootstrap-4') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        document.addEventListener('DOMContentLoaded', function () {
            var checkAll = document.getElementById('pkCheckAll');
            var bulkBtn = document.getElementById('pkBulkDeleteBtn');
            var bulkCount = document.getElementById('pkBulkCount');
            var bulkInputs = document.getElementById('pkBulkInputs');
            var checks = Array.prototype.slice.call(document.querySelectorAll('#pkTable tbody .pk-item-check'));

            function checkedIds() {
                return checks.filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            }

            function sync() {
                var ids = checkedIds();
                checks.forEach(function (c) {
                    var tr = c.closest('tr');
                    if (tr) tr.classList.toggle('is-selected', c.checked);
                });
                if (bulkCount) bulkCount.textContent = ids.length;
                if (bulkBtn) {
                    bulkBtn.disabled = ids.length === 0;
                    bulkBtn.classList.toggle('is-active', ids.length > 0);
                }
                if (bulkInputs) {
                    bulkInputs.innerHTML = '';
                    ids.forEach(function (id) {
                        var input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = id;
                        bulkInputs.appendChild(input);
                    });
                }
                if (checkAll) {
                    checkAll.checked = checks.length > 0 && ids.length === checks.length;
                    checkAll.indeterminate = ids.length > 0 && ids.length < checks.length;
                }
            }

            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    checks.forEach(function (c) { c.checked = checkAll.checked; });
                    sync();
                });
            }

            checks.forEach(function (c) { c.addEventListener('change', sync); });
            sync();
        });
    })();
</script>
@endpush
