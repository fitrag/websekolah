{{-- Form modal Galeri Video. Params: $item (GaleriVideo|null), $categories, $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $selKat = (string) $v('kategori', $categories[0] ?? 'Umum');
    $tgl = $useOld ? old('tanggal', '') : ($isEdit && $item->tanggal ? $item->tanggal->format('Y-m-d') : date('Y-m-d'));
    $embedVal = $useOld ? old('embeded', '') : ($isEdit ? $item->embed_url : '');
    $status = (string) $v('status', 'publish');
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="gv_judul_{{ $uid }}">Judul Video <span class="text-danger">*</span></label>
    <input type="text" id="gv_judul_{{ $uid }}" name="judul" class="form-control" maxlength="180" required
           placeholder="contoh: Profil SMKN 1 Seputih Agung 2026" value="{{ $v('judul') }}">
    @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-7 mb-3">
        <label class="form-label" for="gv_kat_{{ $uid }}">Kategori <span class="text-danger">*</span></label>
        <select id="gv_kat_{{ $uid }}" name="kategori" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selKat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-5 mb-3">
        <label class="form-label" for="gv_tgl_{{ $uid }}">Tanggal Publikasi</label>
        <input type="date" id="gv_tgl_{{ $uid }}" name="tanggal" class="form-control" value="{{ $tgl }}">
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label">Link / Embed Video <span class="text-danger">*</span></label>
    @include('admin.partials.embed-field', ['value' => $embedVal])
    @if($errs->has('embeded'))<div class="text-danger mt-1">{{ $errs->first('embeded') }}</div>@endif
</div>

<div class="form-group mb-3">
    <label class="form-label" for="gv_desk_{{ $uid }}">Deskripsi Singkat <small class="text-muted">(opsional)</small></label>
    <textarea id="gv_desk_{{ $uid }}" name="deskripsi" rows="2" class="form-control"
              placeholder="Ringkasan isi video...">{{ $v('deskripsi') }}</textarea>
</div>

<div class="form-group mb-0">
    <label class="form-label d-block">Status Publikasi</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
</div>
