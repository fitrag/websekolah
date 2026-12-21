{{-- Form produk siswa (modal tambah & edit). Params: $item (ProdukSiswa|null), $uid, $jurusans, $categories, $userJurusan, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $val = fn ($key, $default = null) => $useOld ? old($key, $default) : $default;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();

    $selKat = (string) $val('kategori', $isEdit ? $item->kategori : $categories[0]);
    $selJur = (string) $val('jurusan_id', $userJurusan ? $userJurusan->id : ($isEdit ? $item->jurusan_id : ''));
    $tglVal = $val('tgl', $isEdit && $item->tgl ? $item->tgl->format('Y-m-d') : date('Y-m-d'));

    $existing = $isEdit ? $item->images : [];
    if ($useOld && $isEdit && session()->hasOldInput()) {
        $existing = array_values(array_intersect($existing, array_map('strval', (array) old('keep_images', []))));
    }
    $embedVal = $val('embeded', $isEdit ? $item->embeded : '');
    $status = $val('status', $isEdit ? $item->status : 'publish');
@endphp

<div class="form-group mb-3">
    <label class="form-label" for="nama_produk_{{ $uid }}">Nama Produk / Karya Siswa <span class="text-danger">*</span></label>
    <input type="text" name="nama_produk" id="nama_produk_{{ $uid }}" class="form-control" maxlength="100" required
           placeholder="contoh: Alat Siram Tanaman Otomatis IoT / Desain Kemasan UMKM"
           value="{{ $val('nama_produk', $isEdit ? $item->nama_produk : '') }}">
    @if($errs->has('nama_produk'))<div class="text-danger mt-1">{{ $errs->first('nama_produk') }}</div>@endif
</div>

<div class="form-row">
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="kategori_{{ $uid }}">Kategori Produk <span class="text-danger">*</span></label>
        <select name="kategori" id="kategori_{{ $uid }}" class="form-control" required>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $selKat === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        @if($errs->has('kategori'))<div class="text-danger mt-1">{{ $errs->first('kategori') }}</div>@endif
    </div>
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="jurusan_{{ $uid }}">Jurusan <small class="text-muted">(opsional)</small></label>
        @if($userJurusan)
            <input type="hidden" name="jurusan_id" value="{{ $userJurusan->id }}">
            <input type="text" class="form-control" value="{{ $userJurusan->name }}" disabled>
        @else
            <select name="jurusan_id" id="jurusan_{{ $uid }}" class="form-control">
                <option value="">Umum / Lintas Jurusan</option>
                @foreach($jurusans as $jur)
                    <option value="{{ $jur->id }}" {{ $selJur === (string) $jur->id ? 'selected' : '' }}>{{ $jur->name }}</option>
                @endforeach
            </select>
        @endif
        @if($errs->has('jurusan_id'))<div class="text-danger mt-1">{{ $errs->first('jurusan_id') }}</div>@endif
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-6 mb-3">
        <label class="form-label" for="pembuat_{{ $uid }}">Pembuat / Tim Siswa <span class="text-danger">*</span></label>
        <input type="text" name="pembuat" id="pembuat_{{ $uid }}" class="form-control" maxlength="255" required
               placeholder="contoh: Ahmad Fauzi &amp; Tim TeFa TKJ"
               value="{{ $val('pembuat', $isEdit ? $item->pembuat : '') }}">
        @if($errs->has('pembuat'))<div class="text-danger mt-1">{{ $errs->first('pembuat') }}</div>@endif
    </div>
    <div class="form-group col-md-3 mb-3">
        <label class="form-label" for="kelas_{{ $uid }}">Kelas <small class="text-muted">(opsional)</small></label>
        <input type="text" name="kelas" id="kelas_{{ $uid }}" class="form-control" maxlength="50"
               placeholder="contoh: XII TKJ 1"
               value="{{ $val('kelas', $isEdit ? $item->kelas : '') }}">
        @if($errs->has('kelas'))<div class="text-danger mt-1">{{ $errs->first('kelas') }}</div>@endif
    </div>
    <div class="form-group col-md-3 mb-3">
        <label class="form-label" for="tgl_{{ $uid }}">Tanggal Rilis</label>
        <input type="date" name="tgl" id="tgl_{{ $uid }}" class="form-control" value="{{ $tglVal }}">
        @if($errs->has('tgl'))<div class="text-danger mt-1">{{ $errs->first('tgl') }}</div>@endif
    </div>
</div>

<div class="form-row">
    <div class="form-group col-md-5 mb-3">
        <label class="form-label" for="harga_{{ $uid }}">Harga / Keterangan Biaya <small class="text-muted">(opsional)</small></label>
        <input type="text" name="harga" id="harga_{{ $uid }}" class="form-control" maxlength="60"
               placeholder="contoh: Rp 150.000 / Pre-Order"
               value="{{ $val('harga', $isEdit ? $item->harga : '') }}">
        @if($errs->has('harga'))<div class="text-danger mt-1">{{ $errs->first('harga') }}</div>@endif
    </div>
    <div class="form-group col-md-7 mb-3">
        <label class="form-label" for="link_{{ $uid }}">Tautan Pemesanan / Demo <small class="text-muted">(opsional)</small></label>
        <input type="url" name="link" id="link_{{ $uid }}" class="form-control" maxlength="500"
               placeholder="https://wa.me/62... atau link demo produk"
               value="{{ $val('link', $isEdit ? $item->link : '') }}">
        @if($errs->has('link'))<div class="text-danger mt-1">{{ $errs->first('link') }}</div>@endif
    </div>
</div>

<div class="form-group mb-3">
    <label class="form-label">Foto Produk <span class="text-danger">*</span></label>
    @include('admin.portofolio._images_field', ['existing' => $existing, 'max' => 6, 'dir' => \App\Models\ProdukSiswa::DIR])
    @foreach($errs->get('images') as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach
    @foreach($errs->get('images.*') as $msgs)@foreach((array) $msgs as $m)<div class="text-danger mt-1">{{ $m }}</div>@endforeach @endforeach
</div>

<div class="form-group mb-3">
    <label class="form-label" for="deskripsi_{{ $uid }}">Deskripsi &amp; Spesifikasi Produk <span class="text-danger">*</span></label>
    <textarea name="deskripsi" id="deskripsi_{{ $uid }}" class="form-control produk-editor" rows="5">{{ $val('deskripsi', $isEdit ? $item->deskripsi : '') }}</textarea>
    @if($errs->has('deskripsi'))<div class="text-danger mt-1">{{ $errs->first('deskripsi') }}</div>@endif
</div>

<div class="form-group mb-4">
    <label class="form-label">Embed Video Produk / Demo <small class="text-muted">(opsional)</small></label>
    @include('admin.partials.embed-field', ['value' => $embedVal])
    @if($errs->has('embeded'))<div class="text-danger mt-1">{{ $errs->first('embeded') }}</div>@endif
</div>

<div class="form-group mb-0">
    <label class="form-label">Status Publikasi</label>
    <div class="status-pills">
        <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
        <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
    </div>
    @if($errs->has('status'))<div class="text-danger mt-1">{{ $errs->first('status') }}</div>@endif
</div>
