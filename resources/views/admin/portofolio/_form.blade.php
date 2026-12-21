{{-- Isi form portofolio (modal tambah & edit). Params: $item (Portofolio|null), $uid, $jurusans, $categories, $userJurusan, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $val = fn ($key, $default = null) => $useOld ? old($key, $default) : $default;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();

    $selKat = (string) $val('kategori', $isEdit ? $item->kategori : $categories[0]);
    $selJur = (string) $val('jurusan_id', $userJurusan ? $userJurusan->id : ($isEdit ? $item->jurusan_id : ''));

    $existing = $isEdit ? $item->images : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existing = array_values(array_intersect($existing, array_map('strval', (array) old('keep_images', []))));
    }
    $embedVal = $val('embeded', $isEdit ? $item->embeded : '');
    $status = $val('status', $isEdit ? $item->status : 'publish');
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="judul_{{ $uid }}">Judul Karya / Portofolio</label>
    <input type="text" name="judul" id="judul_{{ $uid }}" class="form-control" maxlength="200" required
           placeholder="contoh: Aplikasi Absensi QR Karya XII TKJ"
           value="{{ $val('judul', $isEdit ? $item->judul : '') }}">
    @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="kategori_{{ $uid }}">Kategori</label>
        <select name="kategori" id="kategori_{{ $uid }}" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selKat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <small class="form-text text-muted">Kategori <b>Prestasi</b> juga tampil di menu Kesiswaan &rarr; Prestasi Siswa.</small>
        @if($errs->has('kategori'))<div class="text-danger mt-1">{{ $errs->first('kategori') }}</div>@endif
    </div>
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="jurusan_{{ $uid }}">Jurusan <small class="text-muted">(opsional)</small></label>
        @if($userJurusan)
            <input type="hidden" name="jurusan_id" value="{{ $userJurusan->id }}">
            <input type="text" class="form-control" value="{{ $userJurusan->name }}" disabled>
        @else
            <select name="jurusan_id" id="jurusan_{{ $uid }}" class="form-control">
                <option value="">Umum / Semua Jurusan</option>
                @foreach($jurusans as $jur)
                    <option value="{{ $jur->id }}" {{ $selJur === (string) $jur->id ? 'selected' : '' }}>{{ $jur->name }}</option>
                @endforeach
            </select>
        @endif
        @if($errs->has('jurusan_id'))<div class="text-danger mt-1">{{ $errs->first('jurusan_id') }}</div>@endif
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-8 mb-3">
        <label class="form-label" for="pembuat_{{ $uid }}">Pembuat / Penanggung Jawab <small class="text-muted">(opsional)</small></label>
        <input type="text" name="pembuat" id="pembuat_{{ $uid }}" class="form-control" maxlength="150"
               placeholder="contoh: Tim TeFa DKV / Siswa XII TSM"
               value="{{ $val('pembuat', $isEdit ? $item->pembuat : '') }}">
        @if($errs->has('pembuat'))<div class="text-danger mt-1">{{ $errs->first('pembuat') }}</div>@endif
    </div>
    <div class="form-group col-md-4 mb-3">
        <label class="form-label" for="tahun_{{ $uid }}">Tahun <small class="text-muted">(opsional)</small></label>
        <input type="text" name="tahun" id="tahun_{{ $uid }}" class="form-control" maxlength="10"
               placeholder="{{ date('Y') }}"
               value="{{ $val('tahun', $isEdit ? $item->tahun : date('Y')) }}">
        @if($errs->has('tahun'))<div class="text-danger mt-1">{{ $errs->first('tahun') }}</div>@endif
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label">Foto Karya / Dokumentasi</label>
    @include('admin.portofolio._images_field', ['existing' => $existing, 'max' => 6])
    @foreach($errs->get('images') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('images.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>

<div class="form-group mb-3">
    <label class="form-label" for="deskripsi_{{ $uid }}">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi_{{ $uid }}" class="form-control portofolio-editor" rows="5">{{ $val('deskripsi', $isEdit ? $item->deskripsi : '') }}</textarea>
    @if($errs->has('deskripsi'))<div class="text-danger mt-1">{{ $errs->first('deskripsi') }}</div>@endif
</div>

<div class="form-group mb-3">
    <label class="form-label" for="link_{{ $uid }}">Tautan Karya / Referensi <small class="text-muted">(opsional)</small></label>
    <input type="url" name="link" id="link_{{ $uid }}" class="form-control" maxlength="500"
           placeholder="https://..." value="{{ $val('link', $isEdit ? $item->link : '') }}">
    @if($errs->has('link'))<div class="text-danger mt-1">{{ $errs->first('link') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Embed Video Dokumentasi <small class="text-muted">(opsional)</small></label>
    @include('admin.partials.embed-field', ['value' => $embedVal])
    @if($errs->has('embeded'))<div class="text-danger mt-1">{{ $errs->first('embeded') }}</div>@endif
</div>

<div class="form-group mb-0">
    <label class="form-label">Status</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
</div>
