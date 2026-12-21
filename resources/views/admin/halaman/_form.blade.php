@php $isEdit = $page->exists; @endphp
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="label">Nama Halaman</label>
        <input type="text" name="label" id="label" class="form-control @error('label') is-invalid @enderror" value="{{ old('label', $page->label) }}" placeholder="contoh: Galeri Foto" required autofocus>
        @error('label')<div class="text-danger mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-6">
        <label for="key">Kode Halaman</label>
        <input type="text" name="key" id="key" class="form-control @error('key') is-invalid @enderror" value="{{ old('key', $page->key) }}" placeholder="contoh: galeri" {{ $isEdit ? 'disabled' : 'required' }}>
        <small class="form-text text-muted">{{ $isEdit ? 'Kode tidak dapat diubah.' : 'Huruf kecil, angka, - atau _. Dipakai sebagai kunci izin.' }}</small>
        @error('key')<div class="text-danger mt-1">{{ $message }}</div>@enderror
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="group_name">Kelompok Menu</label>
        <input type="text" name="group_name" id="group_name" list="group-list" class="form-control @error('group_name') is-invalid @enderror" value="{{ old('group_name', $page->group_name) }}" placeholder="pilih atau ketik kelompok baru" required>
        <datalist id="group-list">
            @foreach($groups as $g)<option value="{{ $g }}">@endforeach
        </datalist>
        @error('group_name')<div class="text-danger mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-6">
        <label for="url">URL <small class="text-muted">(setelah /admin/)</small></label>
        <div class="input-group">
            <div class="input-group-prepend"><span class="input-group-text">/admin/</span></div>
            <input type="text" name="url" id="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url', $page->url === '#' ? '' : $page->url) }}" placeholder="contoh: galeri (kosongkan bila belum ada)">
        </div>
        @error('url')<div class="text-danger mt-1">{{ $message }}</div>@enderror
    </div>
</div>
<div class="form-row">
    <div class="form-group col-md-6">
        <label for="icon">Ikon <small class="text-muted">(kelas Themify)</small></label>
        <div class="input-group">
            <div class="input-group-prepend"><span class="input-group-text"><i id="icon-preview" class="{{ old('icon', $page->icon ?: 'ti-layers') }}"></i></span></div>
            <input type="text" name="icon" id="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', $page->icon ?: 'ti-layers') }}" placeholder="ti-layers">
        </div>
        @error('icon')<div class="text-danger mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="form-group col-md-6">
        <label for="sort_order">Urutan</label>
        <input type="number" min="0" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $page->sort_order) }}">
        <small class="form-text text-muted">Angka kecil tampil lebih atas. Urutan kelompok mengikuti halaman pertamanya.</small>
        @error('sort_order')<div class="text-danger mt-1">{{ $message }}</div>@enderror
    </div>
</div>
<div class="form-group">
    <div class="perm-options">
        <label class="perm-item">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $page->is_active) ? 'checked' : '' }}>
            <span>Aktif <small class="text-muted d-block">Tampil di sidebar dan bisa dipilih pada level</small></span>
        </label>
        @unless($isEdit && $page->is_system)
            <label class="perm-item">
                <input type="checkbox" name="is_admin_only" value="1" {{ old('is_admin_only', $page->is_admin_only) ? 'checked' : '' }}>
                <span>Khusus Admin <small class="text-muted d-block">Tidak bisa diberikan ke level lain</small></span>
            </label>
        @endunless
    </div>
</div>

@push('css')
<style>
    .perm-options { display: flex; flex-wrap: wrap; gap: 12px; }
    .perm-item { display: flex; align-items: center; gap: 12px; margin: 0; cursor: pointer; user-select: none;
        border: 1px solid #e3e8ef; border-radius: 10px; padding: 10px 16px; background: #fff; transition: .15s; }
    .perm-item:hover { border-color: #4099ff; background: #f5faff; }
    .perm-item input[type=checkbox] { position: static !important; opacity: 1 !important; visibility: visible !important;
        width: 18px; height: 18px; margin: 0 !important; flex: none; cursor: pointer; accent-color: #4099ff; }
</style>
@endpush
@push('scripts')
<script>
    (function () {
        var input = document.getElementById('icon'), prev = document.getElementById('icon-preview');
        if (input && prev) input.addEventListener('input', function () { prev.className = input.value; });
    })();
</script>
@endpush
