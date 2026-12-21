{{-- Form MoU Kerjasama. Params: $item (Mou|null), $jurusans, $uid, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $selJur = (string) $v('jurusan_id', '');
    $tglVal = $useOld ? old('tgl', $isEdit && $item->tgl ? $item->tgl->format('Y-m-d') : '') : ($isEdit && $item->tgl ? $item->tgl->format('Y-m-d') : date('Y-m-d'));
    $statusVal = (string) $v('status', 'publish');
@endphp

<div class="row">
    <div class="col-md-4 mb-3 mb-md-0 border-right">
        <label class="d-block text-center font-weight-bold mb-2">Logo Mitra Industri</label>
        @include('admin.hki.mou._logo_field', ['current' => $isEdit ? $item->logo_url : null])
        @foreach($errs->get('logo') as $m)<div class="text-danger text-center mt-2">{{ $m }}</div>@endforeach
    </div>

    <div class="col-md-8">
        <div class="form-row">
            <div class="form-group col-md-7 mb-3">
                <label for="mou_nama_{{ $uid }}">Nama Mitra / Perusahaan <span class="text-danger">*</span></label>
                <input type="text" id="mou_nama_{{ $uid }}" name="nama" class="form-control" maxlength="150" required
                       placeholder="contoh: PT Sumber Alfaria Trijaya (Alfamart)" value="{{ $v('nama') }}">
                @if($errs->has('nama'))<div class="text-danger mt-1">{{ $errs->first('nama') }}</div>@endif
            </div>
            <div class="form-group col-md-5 mb-3">
                <label for="mou_jurusan_{{ $uid }}">Jurusan Terkait <small class="text-muted">(opsional)</small></label>
                <select id="mou_jurusan_{{ $uid }}" name="jurusan_id" class="form-control">
                    <option value="">Umum / Semua Jurusan</option>
                    @foreach($jurusans as $jur)
                        <option value="{{ $jur->id }}" {{ $selJur === (string) $jur->id ? 'selected' : '' }}>{{ $jur->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-7 mb-3">
                <label for="mou_bidang_{{ $uid }}">Bidang Usaha / Ruang Lingkup <small class="text-muted">(opsional)</small></label>
                <input type="text" id="mou_bidang_{{ $uid }}" name="bidang_usaha" class="form-control" maxlength="120"
                       placeholder="contoh: Ritel &amp; Pemasaran / Otomotif" value="{{ $v('bidang_usaha') }}">
            </div>
            <div class="form-group col-md-5 mb-3">
                <label for="mou_tgl_{{ $uid }}">Tanggal MoU <small class="text-muted">(opsional)</small></label>
                <input type="date" id="mou_tgl_{{ $uid }}" name="tgl" class="form-control" value="{{ $tglVal }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-3">
                <label for="mou_lokasi_{{ $uid }}">Lokasi / Kota <small class="text-muted">(opsional)</small></label>
                <input type="text" id="mou_lokasi_{{ $uid }}" name="lokasi" class="form-control" maxlength="180"
                       placeholder="contoh: Lampung Tengah / Jakarta" value="{{ $v('lokasi') }}">
            </div>
            <div class="form-group col-md-6 mb-3">
                <label for="mou_link_{{ $uid }}">Website Mitra <small class="text-muted">(opsional)</small></label>
                <input type="url" id="mou_link_{{ $uid }}" name="link" class="form-control" maxlength="500"
                       placeholder="https://..." value="{{ $v('link') }}">
                @if($errs->has('link'))<div class="text-danger mt-1">{{ $errs->first('link') }}</div>@endif
            </div>
        </div>

        <div class="form-group mb-3">
            <label for="mou_desk_{{ $uid }}">Deskripsi Kerjasama <small class="text-muted">(opsional)</small></label>
            <textarea id="mou_desk_{{ $uid }}" name="deskripsi" rows="3" class="form-control"
                      placeholder="Uraian singkat kerjasama (sinkronisasi kurikulum, rekrutmen, guru tamu, dsb.)">{{ $v('deskripsi') }}</textarea>
        </div>

        <div class="form-group mb-0">
            <label class="d-block">Status Publikasi</label>
            <div class="status-pills">
                <label><input type="radio" name="status" value="publish" {{ $statusVal === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish</span></label>
                <label><input type="radio" name="status" value="pending" {{ $statusVal === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
            </div>
        </div>
    </div>
</div>
