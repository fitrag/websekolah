@extends('layout_adm.app')

@section('title', 'Pesan Masuk')

@push('css')
<style>
    /* Override aturan tema (.card .card-header span { display: block }) agar tombol & badge tetap sebaris */
    .card .card-header.pesan-toolbar span,
    .card .card-header.pesan-toolbar b {
        display: inline;
        margin: 0;
        font-size: inherit;
        color: inherit;
    }

    .pesan-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .pesan-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px 22px !important;
        background: #fafbfd !important;
        border-bottom: 1px solid #eef2f7 !important;
    }

    .pesan-toolbar-left,
    .pesan-toolbar-right {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .pesan-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 36px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .pesan-btn-delete {
        background: #fff1f2;
        border-color: #fecdd3;
        color: #be123c;
        opacity: 0.65;
    }
    .pesan-btn-delete:disabled {
        cursor: not-allowed;
        box-shadow: none;
    }
    .pesan-btn-delete.is-active {
        opacity: 1;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        border-color: transparent;
        color: #ffffff;
        box-shadow: 0 6px 16px -4px rgba(220, 38, 38, 0.45);
    }
    .pesan-btn-delete.is-active:hover {
        filter: brightness(1.05);
        transform: translateY(-1px);
    }

    .pesan-count-pill {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 20px;
        padding: 0 7px !important;
        border-radius: 999px;
        font-size: 11.5px !important;
        font-weight: 700;
        background: rgba(190, 18, 60, 0.12);
    }
    .pesan-btn-delete.is-active .pesan-count-pill {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff !important;
    }

    .pesan-btn-readall {
        background: #ffffff;
        border-color: #cbd5e1;
        color: #334155;
    }
    .pesan-btn-readall:hover {
        border-color: #4099ff;
        color: #2563eb;
        background: #f0f7ff;
    }

    .pesan-sel-info {
        font-size: 12.5px;
        color: #64748b;
    }
    .pesan-sel-clear {
        font-size: 12.5px;
        font-weight: 600;
        color: #2563eb;
        text-decoration: none;
        display: none;
    }
    .pesan-sel-clear:hover {
        text-decoration: underline;
    }

    .pesan-check-input {
        position: static !important;
        opacity: 1 !important;
        visibility: visible !important;
        width: 17px;
        height: 17px;
        margin: 0 !important;
        cursor: pointer;
        accent-color: #2563eb;
        vertical-align: middle;
    }

    #pesanTable {
        width: 100% !important;
        margin-top: 8px !important;
    }
    #pesanTable thead th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        background: #f8fafc;
        border-top: 0;
        border-bottom: 1px solid #e2e8f0;
        padding: 11px 10px;
    }
    #pesanTable tbody td {
        vertical-align: middle;
        padding: 12px 10px;
        border-color: #f1f5f9;
    }
    #pesanTable tbody tr.is-unread td:first-child {
        box-shadow: inset 3px 0 0 #2563eb;
    }
    #pesanTable tbody tr.is-selected {
        background-color: #eff6ff !important;
    }

    .pesan-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
    }
    .pesan-badge.baru {
        background: #fee2e2;
        color: #b91c1c;
    }
    .pesan-badge.dibaca {
        background: #f1f5f9;
        color: #64748b;
    }

    .pesan-sender-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        max-width: 210px;
    }
    .pesan-avatar {
        width: 32px;
        height: 32px;
        flex: none;
        border-radius: 50%;
        background: linear-gradient(135deg, #4099ff, #6366f1);
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .pesan-sender-name {
        font-size: 13.5px;
        font-weight: 600;
        color: #0f172a;
        overflow-wrap: anywhere;
        word-break: break-word;
    }

    .pesan-comment-cell {
        min-width: 250px;
        max-width: 440px;
        overflow-wrap: anywhere;
        word-break: break-word;
        white-space: normal;
    }
    .pesan-comment-link {
        display: inline-block;
        color: #1e293b;
        font-size: 13.5px;
        line-height: 1.45;
        text-decoration: none;
    }
    .pesan-comment-link:hover {
        color: #2563eb;
    }
    tr.is-unread .pesan-comment-link {
        font-weight: 600;
        color: #0f172a;
    }
    .pesan-news-meta {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #64748b;
        font-weight: 400;
    }
    .pesan-news-meta a {
        color: #64748b;
    }
    .pesan-news-meta a:hover {
        color: #2563eb;
    }

    .pesan-actions {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .pesan-act-btn {
        width: 31px;
        height: 31px;
        padding: 0;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endpush

@section('kontent')
<div class="pcoded-content">
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Pesan Masuk</h5>
                        <p class="m-b-0">Komentar pembaca di setiap berita &bull; {{ $unread }} belum dibaca &bull; total {{ $messages->count() }} komentar</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <ul class="breadcrumb-title">
                        <li class="breadcrumb-item"><a href="{{ route('admin.home') }}"> <i class="fa fa-home"></i> </a></li>
                        <li class="breadcrumb-item"><a href="#!">Pesan Masuk</a></li>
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

                    <div class="card pesan-card">
                        <div class="card-header pesan-toolbar">
                            <div class="pesan-toolbar-left">
                                <form id="bulkDeleteForm" action="{{ route('admin.pesan.bulk-destroy') }}" method="POST" class="d-inline"
                                      data-confirm="Apakah Anda yakin ingin menghapus komentar yang dipilih?"
                                      data-confirm-title="Konfirmasi Hapus Massal"
                                      data-confirm-item="0 komentar terpilih">
                                    @csrf
                                    @method('DELETE')
                                    <div id="bulkDeleteInputs"></div>
                                    <button type="submit" id="bulkDeleteBtn" class="pesan-btn pesan-btn-delete" disabled>
                                        <i class="fa fa-trash"></i>
                                        Hapus Terpilih
                                        <span id="bulkCount" class="pesan-count-pill">0</span>
                                    </button>
                                </form>

                                @if($unread > 0)
                                    <form action="{{ route('admin.pesan.read-all') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="pesan-btn pesan-btn-readall">
                                            <i class="fa fa-check-square-o"></i> Tandai Semua Dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>

                            <div class="pesan-toolbar-right">
                                <span id="pesanSelInfo" class="pesan-sel-info">Centang kotak di kiri untuk hapus massal</span>
                                <a href="#" id="pesanSelClear" class="pesan-sel-clear">Batalkan pilihan</a>
                            </div>
                        </div>

                        <div class="card-block table-border-style">
                            <div class="table-responsive">
                                <table id="pesanTable" class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width:38px;">
                                                <input type="checkbox" id="checkAllPesan" class="pesan-check-input" title="Pilih semua">
                                            </th>
                                            <th style="width:46px;">No.</th>
                                            <th style="width:84px;">Status</th>
                                            <th>Pengirim</th>
                                            <th>Komentar &amp; Berita</th>
                                            <th style="width:140px;">Waktu</th>
                                            <th class="text-center" style="width:120px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($messages as $item)
                                            <tr class="{{ $item->read_at ? '' : 'is-unread' }}">
                                                <td class="text-center">
                                                    <input type="checkbox" class="pesan-check-input pesan-check" value="{{ $item->id }}" aria-label="Pilih komentar {{ $item->nama }}">
                                                </td>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    @if($item->read_at)
                                                        <span class="pesan-badge dibaca">Dibaca</span>
                                                    @else
                                                        <span class="pesan-badge baru">Baru</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="pesan-sender-wrap">
                                                        <span class="pesan-avatar">{{ strtoupper(substr(trim($item->nama) ?: '?', 0, 1)) }}</span>
                                                        <div>
                                                            <div class="pesan-sender-name">{{ $item->nama }}</div>
                                                            @if($item->email)
                                                                <small class="text-muted d-block" style="overflow-wrap:anywhere;">{{ $item->email }}</small>
                                                            @endif
                                                            @if($item->parent_id)
                                                                <span class="badge badge-info font-weight-normal"><i class="fa fa-reply"></i> Balasan</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="pesan-comment-cell">
                                                    <a href="{{ route('admin.pesan.show', ['id' => $item->id]) }}" class="pesan-comment-link">
                                                        {{ \Illuminate\Support\Str::limit($item->komentar, 110) }}
                                                    </a>
                                                    <small class="pesan-news-meta">
                                                        <i class="fa fa-newspaper-o"></i>
                                                        @if($item->berita)
                                                            <a href="{{ url('show/' . $item->berita->id) }}" target="_blank">
                                                                {{ \Illuminate\Support\Str::limit($item->berita->title, 55) }}
                                                            </a>
                                                        @else
                                                            Berita tidak ditemukan
                                                        @endif
                                                        @if($item->replies_count > 0)
                                                            &bull; <span class="text-primary font-weight-bold">{{ $item->replies_count }} balasan</span>
                                                        @endif
                                                    </small>
                                                </td>
                                                <td data-order="{{ $item->created_at?->timestamp ?? 0 }}">
                                                    <div class="text-dark" style="font-size:13px;">{{ $item->created_at?->translatedFormat('d M Y H:i') }}</div>
                                                    <small class="text-muted">{{ $item->created_at?->diffForHumans() }}</small>
                                                </td>
                                                <td class="text-center text-nowrap">
                                                    <div class="pesan-actions">
                                                        <a href="{{ route('admin.pesan.show', ['id' => $item->id]) }}" class="btn btn-primary btn-sm pesan-act-btn" title="Buka & Balas"><i class="fa fa-eye"></i></a>
                                                        <form action="{{ route('admin.pesan.toggle', ['id' => $item->id]) }}" method="POST" class="d-inline">
                                                            @csrf @method('PUT')
                                                            <button class="btn btn-info btn-sm pesan-act-btn" title="{{ $item->read_at ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}">
                                                                <i class="fa {{ $item->read_at ? 'fa-envelope' : 'fa-envelope-open' }}"></i>
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('admin.pesan.destroy', ['id' => $item->id]) }}" method="POST" class="d-inline"
                                                              data-confirm="Apakah Anda yakin ingin menghapus komentar ini?"
                                                              data-confirm-item="{{ $item->nama }}: {{ \Illuminate\Support\Str::limit($item->komentar, 60) }}">
                                                            @csrf @method('DELETE')
                                                            <button class="btn btn-danger btn-sm pesan-act-btn" title="Hapus"><i class="fa fa-trash"></i></button>
                                                        </form>
                                                    </div>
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
@endsection

@push('scripts')
<script>
    (function ($) {
        $(function () {
            var $tableEl = $('#pesanTable');
            var table = null;

            if ($tableEl.length && $.fn.DataTable) {
                table = $tableEl.DataTable({
                    responsive: false,
                    autoWidth: false,
                    pageLength: -1,
                    lengthMenu: [[-1, 10, 25, 50, 100], ['Semua', 10, 25, 50, 100]],
                    columnDefs: [
                        { orderable: false, searchable: false, targets: [0, 6] }
                    ],
                    order: [[1, 'asc']]
                });
            }

            var checkAll = document.getElementById('checkAllPesan');
            var bulkBtn = document.getElementById('bulkDeleteBtn');
            var bulkCount = document.getElementById('bulkCount');
            var bulkForm = document.getElementById('bulkDeleteForm');
            var bulkInputs = document.getElementById('bulkDeleteInputs');
            var selInfo = document.getElementById('pesanSelInfo');
            var selClear = document.getElementById('pesanSelClear');

            function getVisibleChecks() {
                return Array.prototype.slice.call(document.querySelectorAll('#pesanTable tbody .pesan-check'));
            }

            function getCheckedIds() {
                if (table) {
                    var ids = [];
                    table.$('.pesan-check:checked').each(function () {
                        ids.push(this.value);
                    });
                    return ids;
                }
                return getVisibleChecks().filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            }

            function syncBulkState() {
                var ids = getCheckedIds();
                var visible = getVisibleChecks();

                visible.forEach(function (c) {
                    var tr = c.closest('tr');
                    if (tr) tr.classList.toggle('is-selected', c.checked);
                });

                if (bulkCount) bulkCount.textContent = ids.length;
                if (bulkBtn) {
                    bulkBtn.disabled = ids.length === 0;
                    bulkBtn.classList.toggle('is-active', ids.length > 0);
                }

                if (selInfo) {
                    selInfo.textContent = ids.length > 0
                        ? ids.length + ' komentar dipilih'
                        : 'Centang kotak di kiri untuk hapus massal';
                }
                if (selClear) {
                    selClear.style.display = ids.length > 0 ? 'inline' : 'none';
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

                if (bulkForm) {
                    bulkForm.setAttribute('data-confirm', 'Apakah Anda yakin ingin menghapus ' + ids.length + ' komentar yang dipilih?');
                    bulkForm.setAttribute('data-confirm-item', ids.length + ' komentar terpilih (beserta balasannya)');
                }

                if (checkAll) {
                    checkAll.checked = visible.length > 0 && visible.every(function (c) { return c.checked; });
                    checkAll.indeterminate = !checkAll.checked && visible.some(function (c) { return c.checked; });
                }
            }

            if (checkAll) {
                checkAll.addEventListener('change', function () {
                    var checked = checkAll.checked;
                    getVisibleChecks().forEach(function (c) { c.checked = checked; });
                    syncBulkState();
                });
            }

            if (selClear) {
                selClear.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (table) {
                        table.$('.pesan-check:checked').prop('checked', false);
                    } else {
                        getVisibleChecks().forEach(function (c) { c.checked = false; });
                    }
                    syncBulkState();
                });
            }

            document.addEventListener('change', function (e) {
                if (e.target && e.target.classList && e.target.classList.contains('pesan-check')) {
                    syncBulkState();
                }
            });

            if (table) {
                $tableEl.on('draw.dt', syncBulkState);
            }

            syncBulkState();
        });
    })(jQuery);
</script>
@endpush
