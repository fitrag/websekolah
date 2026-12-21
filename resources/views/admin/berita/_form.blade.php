{{-- Isi form berita (dipakai modal tambah & edit). Params: $item (Berita|null), $categori, $uid, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $val = fn ($key, $default = '') => $useOld ? old($key, $default) : $default;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();

    $selKategori = (string) $val('category_id', $isEdit ? $item->category_id : '');
    $bodyVal = $val('body', $isEdit ? $item->body : '');
    $embedVal = $val('embeded', $isEdit ? $item->emebed : '');
    $status = (string) ($val('status', $isEdit ? $item->status : 'publish') ?: 'publish');
    $tglVal = $val('edit_at', $isEdit && $item->edit_at ? \Carbon\Carbon::parse($item->edit_at)->format('Y-m-d') : date('Y-m-d'));

    $existingImages = $isEdit ? $item->image_files : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existingImages = array_values(array_intersect($existingImages, array_map('strval', (array) old('keep_images', []))));
    }
@endphp

<div class="form-row">
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="category_id_{{ $uid }}">Kategori <span class="text-danger">*</span></label>
        <select class="form-control" name="category_id" id="category_id_{{ $uid }}" required>
            <option value="">(Pilih Kategori)</option>
            @foreach($categori as $cat)
                <option value="{{ $cat->id }}" {{ $selKategori === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        @if($errs->has('category_id'))<div class="text-danger mt-1">{{ $errs->first('category_id') }}</div>@endif
    </div>
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="edit_at_{{ $uid }}">Tanggal</label>
        <input type="date" name="edit_at" id="edit_at_{{ $uid }}" class="form-control" value="{{ $tglVal }}">
        @if($errs->has('edit_at'))<div class="text-danger mt-1">{{ $errs->first('edit_at') }}</div>@endif
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label" for="title_{{ $uid }}">Judul <span class="text-danger">*</span></label>
    <input type="text" name="title" id="title_{{ $uid }}" class="form-control" maxlength="255" required
           placeholder="contoh: SMKN 1 Seputih Agung Raih Juara 1 LKS Tingkat Provinsi"
           value="{{ $val('title', $isEdit ? $item->title : '') }}">
    @if($errs->has('title'))<div class="text-danger mt-1">{{ $errs->first('title') }}</div>@endif
</div>

<div class="form-group mb-3">
    <label class="form-label" for="body_{{ $uid }}">Body / Isi Berita <span class="text-danger">*</span></label>
    <textarea name="body" id="body_{{ $uid }}" class="form-control berita-editor" rows="8">{{ $bodyVal }}</textarea>
    @if($errs->has('body'))<div class="text-danger mt-1">{{ $errs->first('body') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Link Video (Embed) <small class="text-muted">(opsional)</small></label>
    @include('admin.partials.embed-field', ['value' => $embedVal])
    @if($errs->has('embeded'))<div class="text-danger mt-1">{{ $errs->first('embeded') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Gambar Berita <small class="text-muted">(opsional, maks 4 gambar)</small></label>
    @include('admin.berita.partials.image-uploader', ['existing' => $existingImages, 'max' => 4, 'uid' => $uid, 'errs' => $errs])
</div>

<div class="form-group mb-0">
    <label class="form-label">Status Publikasi</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
    @if($errs->has('status'))<div class="text-danger mt-1">{{ $errs->first('status') }}</div>@endif
</div>
