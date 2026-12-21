{{-- Form modal Kegiatan Program Keahlian. Params: $item, $jurusans, $userJurusan, $uid, $useOld --}}
@php
    $isEdit = !empty($item);
    $val = fn ($k, $d = null) => $useOld ? old($k, $d) : $d;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();

    $selJur = (string) $val('jurusan_id', $userJurusan ? $userJurusan->id : ($isEdit ? $item->jurusan_id : ($jurusans->first()?->id ?? '')));
    $existing = $isEdit ? $item->images : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existing = array_values(array_intersect($existing, array_map('strval', (array) old('keep_images', []))));
    }
    $embedVal = $val('embeded', $isEdit ? $item->embeded : '');
    $status = (string) $val('status', $isEdit ? $item->status : 'publish');
    $showInBerita = (bool) ($useOld ? old('show_in_berita', false) : ($isEdit ? $item->show_in_berita : true));
@endphp

<div class="form-row">
    <div class="form-group col-md-5 mb-3">
        <label class="form-label" for="jk_jur_{{ $uid }}">Program Keahlian <span class="text-danger">*</span></label>
        @if($userJurusan)
            <input type="hidden" name="jurusan_id" value="{{ $userJurusan->id }}">
            <input type="text" class="form-control" value="{{ $userJurusan->name }}" disabled>
        @else
            <select name="jurusan_id" id="jk_jur_{{ $uid }}" class="form-control" required>
                @foreach($jurusans as $jur)
                    <option value="{{ $jur->id }}" {{ $selJur === (string) $jur->id ? 'selected' : '' }}>{{ $jur->name }}</option>
                @endforeach
            </select>
        @endif
        @if($errs->has('jurusan_id'))<div class="text-danger mt-1">{{ $errs->first('jurusan_id') }}</div>@endif
    </div>
    <div class="form-group col-md-7 mb-3">
        <label class="form-label" for="jk_judul_{{ $uid }}">Judul Kegiatan / Berita Jurusan <span class="text-danger">*</span></label>
        <input type="text" name="judul" id="jk_judul_{{ $uid }}" class="form-control" maxlength="180" required
               placeholder="contoh: Uji Kompetensi Keahlian (UKK) Siswa Kelas XII"
               value="{{ $val('judul', $isEdit ? $item->judul : '') }}">
        @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label">Foto Kegiatan <span class="text-danger">*</span></label>
    @include('admin.portofolio._images_field', ['existing' => $existing, 'max' => 6, 'dir' => \App\Models\JurusanKegiatan::DIR])
    @foreach($errs->get('images') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('images.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>

<div class="form-group mb-3">
    <label class="form-label" for="jk_isi_{{ $uid }}">Isi Kegiatan / Artikel <span class="text-danger">*</span></label>
    <textarea name="kegiatan" id="jk_isi_{{ $uid }}" class="form-control jk-editor" rows="5">{{ $val('kegiatan', $isEdit ? $item->kegiatan : '') }}</textarea>
    @if($errs->has('kegiatan'))<div class="text-danger mt-1">{{ $errs->first('kegiatan') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Embed Video Dokumentasi <small class="text-muted">(opsional)</small></label>
    @include('admin.partials.embed-field', ['value' => $embedVal])
    @if($errs->has('embeded'))<div class="text-danger mt-1">{{ $errs->first('embeded') }}</div>@endif
</div>

<div class="form-row align-items-center">
    <div class="form-group col-md-6 mb-2 mb-md-0">
        <label class="form-label d-block">Status Publikasi</label>
        <div class="status-pills">
            <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
            <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
        </div>
    </div>
    <div class="form-group col-md-6 mb-0">
        <label class="form-label d-block">Publikasi di Halaman Berita</label>
        <label class="news-check-box">
            <input type="checkbox" name="show_in_berita" value="1" {{ $showInBerita ? 'checked' : '' }}>
            <span class="news-check-ui"><i class="fa fa-check"></i></span>
            <span class="news-check-text">
                <strong>Tampilkan di halaman berita</strong>
                <small>Jika dicentang &amp; Publish, kegiatan ikut tampil di Berita Terbaru &amp; Semua Berita.</small>
            </span>
        </label>
    </div>
</div>
