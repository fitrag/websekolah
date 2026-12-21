{{-- Form modal Galeri Foto. Params: $item (GaleriFoto|null), $categories, $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $selKat = (string) $v('kategori', $categories[0] ?? 'Umum');
    $tgl = $useOld ? old('tanggal', '') : ($isEdit && $item->tanggal ? $item->tanggal->format('Y-m-d') : date('Y-m-d'));
    $existing = $isEdit ? $item->images : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existing = array_values(array_intersect($existing, array_map('strval', (array) old('keep_images', []))));
    }
    $status = (string) $v('status', 'publish');
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="gf_judul_{{ $uid }}">Judul Album / Dokumentasi <span class="text-danger">*</span></label>
    <input type="text" id="gf_judul_{{ $uid }}" name="judul" class="form-control" maxlength="180" required
           placeholder="contoh: Upacara Peringatan Hari Pendidikan Nasional 2026" value="{{ $v('judul') }}">
    @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-7 mb-3">
        <label class="form-label" for="gf_kat_{{ $uid }}">Kategori <span class="text-danger">*</span></label>
        <select id="gf_kat_{{ $uid }}" name="kategori" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selKat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group col-md-5 mb-3">
        <label class="form-label" for="gf_tgl_{{ $uid }}">Tanggal Kegiatan</label>
        <input type="date" id="gf_tgl_{{ $uid }}" name="tanggal" class="form-control" value="{{ $tgl }}">
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label">Foto Dokumentasi <span class="text-danger">*</span></label>
    @include('admin.portofolio._images_field', ['existing' => $existing, 'max' => 12, 'dir' => \App\Models\GaleriFoto::DIR])
    @foreach($errs->get('images') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('images.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>

<div class="form-group mb-3">
    <label class="form-label" for="gf_ket_{{ $uid }}">Keterangan Singkat <small class="text-muted">(opsional)</small></label>
    <textarea id="gf_ket_{{ $uid }}" name="keterangan" rows="2" class="form-control"
              placeholder="Catatan kegiatan atau keterangan album...">{{ $v('keterangan') }}</textarea>
</div>

<div class="form-group mb-0">
    <label class="form-label d-block">Status Publikasi</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
</div>
