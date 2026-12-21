{{-- Pilihan halaman yang boleh diakses (dinamis dari menu Halaman Akses). Hanya tampil untuk tipe User Jurusan. --}}
@php $selectedPermissions = old('permissions', $selected ?? []); @endphp

@once
@push('css')
<style>
    .perm-wrap { border: 1px solid #e3e8ef; border-radius: 12px; background: #fafbfd; padding: 18px 18px 6px; }
    .perm-toolbar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 14px; }
    .perm-toolbar .perm-count { font-size: 13px; color: #6b778c; }
    .perm-toolbar .perm-count b { color: #4099ff; }
    .perm-card { background: #fff; border: 1px solid #e9edf3; border-radius: 10px; padding: 14px 16px; margin-bottom: 14px; }
    .perm-card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;
        padding-bottom: 8px; border-bottom: 1px dashed #e3e8ef; }
    .perm-card-head h6 { margin: 0; font-weight: 600; color: #4099ff; font-size: 14px; }
    .perm-card-head a { font-size: 12px; }
    .perm-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 10px; }
    .perm-item { display: flex; align-items: center; gap: 12px; margin: 0; cursor: pointer; user-select: none;
        border: 1px solid #e3e8ef; border-radius: 8px; padding: 9px 14px; background: #fff; transition: .15s; font-weight: 400; }
    .perm-item:hover { border-color: #4099ff; background: #f5faff; }
    .perm-item.is-checked { border-color: #4099ff; background: #eaf3ff; color: #1f6fd1; font-weight: 500; }
    .perm-item input[type=checkbox] { position: static !important; opacity: 1 !important; visibility: visible !important;
        width: 18px; height: 18px; margin: 0 !important; flex: none; cursor: pointer; accent-color: #4099ff; }
    .perm-item span { line-height: 1.2; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var wrap = document.getElementById('permission-group');
        if (!wrap) return;
        var checks = function () { return wrap.querySelectorAll('.perm-check'); };

        function refresh() {
            var all = checks(), n = 0;
            all.forEach(function (c) {
                if (c.checked) n++;
                c.closest('.perm-item').classList.toggle('is-checked', c.checked);
            });
            var out = document.getElementById('perm-total');
            if (out) out.textContent = n + ' / ' + all.length;
        }

        wrap.addEventListener('change', function (e) {
            if (e.target.classList.contains('perm-check')) refresh();
        });

        wrap.addEventListener('click', function (e) {
            var link = e.target.closest('[data-perm-action]');
            if (!link) return;
            e.preventDefault();
            var action = link.getAttribute('data-perm-action');
            var scope = link.getAttribute('data-perm-scope') === 'group' ? link.closest('.perm-card') : wrap;
            var items = scope.querySelectorAll('.perm-check');
            var value = action === 'all';
            if (action === 'toggle') {
                value = !Array.prototype.every.call(items, function (c) { return c.checked; });
            }
            items.forEach(function (c) { c.checked = value; });
            refresh();
        });

        refresh();
    })();
</script>
@endpush
@endonce

<div class="form-group" id="permission-group">
    <label>Akses Halaman</label>
    <small class="form-text text-muted mb-2">
        Pilih halaman yang boleh dibuka level ini. <b>Data Jurusan</b> (milik jurusannya sendiri) selalu dapat diakses.
        Daftar halaman dikelola di menu <a href="{{ route('admin.halaman.index') }}">Halaman Akses</a>.
    </small>

    @if(empty($permissionGroups))
        <div class="alert alert-warning mb-0">Belum ada halaman yang dapat dibagikan. Tambahkan lewat menu Halaman Akses.</div>
    @else
        <div class="perm-wrap">
            <div class="perm-toolbar">
                <div class="perm-count">Terpilih: <b id="perm-total">0</b> halaman</div>
                <div>
                    <a href="#" class="btn btn-sm btn-outline-primary" data-perm-action="all">Pilih semua</a>
                    <a href="#" class="btn btn-sm btn-outline-secondary" data-perm-action="none">Hapus semua</a>
                </div>
            </div>

            @foreach($permissionGroups as $group => $items)
                <div class="perm-card">
                    <div class="perm-card-head">
                        <h6>{{ $group }}</h6>
                        <a href="#" data-perm-action="toggle" data-perm-scope="group">Pilih / hapus grup</a>
                    </div>
                    <div class="perm-grid">
                        @foreach($items as $key => $label)
                            <label class="perm-item" for="perm-{{ $key }}">
                                <input class="perm-check" type="checkbox" name="permissions[]" value="{{ $key }}"
                                    id="perm-{{ $key }}" {{ in_array($key, $selectedPermissions, true) ? 'checked' : '' }}>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif
    @error('permissions.*')<div class="text-danger mt-1">{{ $message }}</div>@enderror
</div>
