{{-- Isi form eskul (dipakai modal tambah & edit). Params: $item (Eskul|null), $uid, $eksList, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $val = fn ($key, $default = null) => $useOld ? old($key, $default) : $default;

    $selEks = (string) $val('eks_id', $isEdit ? $item->eks_id : '');
    $existing = $isEdit ? $item->images : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existing = array_values(array_intersect($existing, array_map('strval', (array) old('keep_images', []))));
    }
    $embedVal = $val('embeded', $isEdit ? $item->embeded : '');
    $status = $val('status', $isEdit ? $item->status : 'publish');
    $showInBerita = $useOld ? (bool) old('show_in_berita') : ($isEdit ? (bool) $item->show_in_berita : false);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
@endphp

<div class="form-group mb-4">
    <label class="form-label" for="eks_id_{{ $uid }}">Ekstrakurikuler</label>
    <select name="eks_id" id="eks_id_{{ $uid }}" class="form-control eks-select" required>
        <option value="" disabled {{ $selEks === '' ? 'selected' : '' }}>-- Pilih ekstrakurikuler --</option>
        @foreach($eksList as $eks)
            <option value="{{ $eks->id }}" {{ $selEks === (string) $eks->id ? 'selected' : '' }}>{{ $eks->name }}</option>
        @endforeach
        <option value="new" {{ $selEks === 'new' ? 'selected' : '' }}>+ Ekstrakurikuler baru...</option>
    </select>
    <input type="text" name="eks_baru" class="form-control mt-2 eks-baru" placeholder="Nama ekstrakurikuler baru" maxlength="100"
           value="{{ $val('eks_baru', '') }}" style="{{ $selEks === 'new' ? '' : 'display:none' }}">
    @if($errs->has('eks_id'))<div class="text-danger mt-1">{{ $errs->first('eks_id') }}</div>@endif
    @if($errs->has('eks_baru'))<div class="text-danger mt-1">{{ $errs->first('eks_baru') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label" for="kegiatan_{{ $uid }}">Kegiatan</label>
    <textarea name="kegiatan" id="kegiatan_{{ $uid }}" class="form-control eskul-editor" rows="5">{{ $val('kegiatan', $isEdit ? $item->kegiatan : '') }}</textarea>
    @if($errs->has('kegiatan'))<div class="text-danger mt-1">{{ $errs->first('kegiatan') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Thumbnail / Foto Kegiatan</label>
    @include('admin.eskul._images_field', ['existing' => $existing, 'max' => 6])
    @foreach($errs->get('images') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('images.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>

<div class="form-group mb-4">
    <label class="form-label">Embed Video <small class="text-muted">(opsional)</small></label>
    @include('admin.partials.embed-field', ['value' => $embedVal])
    @if($errs->has('embeded'))<div class="text-danger mt-1">{{ $errs->first('embeded') }}</div>@endif
</div>

<div class="row">
    <div class="col-md-5 mb-3 mb-md-0">
        <label class="form-label">Status</label>
        <div class="status-pills">
            <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
            <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
        </div>
    </div>
    <div class="col-md-7">
        <label class="form-label">Publikasi di Halaman Berita</label>
        <label class="eskul-berita-check" for="show_in_berita_{{ $uid }}">
            <input type="checkbox" name="show_in_berita" id="show_in_berita_{{ $uid }}" value="1" {{ $showInBerita ? 'checked' : '' }}>
            <span>
                <strong>Tampilkan di halaman berita</strong>
                <small>Jika dicentang &amp; status Publish, kegiatan ini ikut tampil pada halaman berita sekolah.</small>
            </span>
        </label>
    </div>
</div>
