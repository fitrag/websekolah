{{-- Isi form alumni (modal tambah & edit). Params: $item (Alumni|null), $jurusans, $uid, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $val = fn ($key, $default = '') => $useOld ? old($key, $default) : $default;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $selJur = (string) $val('jurusan_id', $isEdit ? $item->jurusan_id : '');
    $status = (string) $val('status', $isEdit ? ($item->status ?: 'publish') : 'publish');
@endphp

<div class="row">
    <div class="col-md-4 mb-4">
        <label class="form-label text-center d-block">Foto <small class="text-muted">(opsional)</small></label>
        @include('admin.alumni._photo_field', ['current' => $isEdit ? $item->foto_url : null, 'required' => false])
        @foreach($errs->get('foto') as $m)<div class="text-danger text-center mt-2">{{ $m }}</div>@endforeach
    </div>

    <div class="col-md-8">
        <div class="form-row">
            <div class="form-group col-md-7 mb-3">
                <label class="form-label" for="nama_{{ $uid }}">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama" id="nama_{{ $uid }}" class="form-control" maxlength="100" required
                       placeholder="Nama lengkap alumni" value="{{ $val('nama', $isEdit ? $item->nama : '') }}">
                @if($errs->has('nama'))<div class="text-danger mt-1">{{ $errs->first('nama') }}</div>@endif
            </div>
            <div class="form-group col-md-5 mb-3">
                <label class="form-label" for="jurusan_{{ $uid }}">Jurusan <small class="text-muted">(opsional)</small></label>
                <select name="jurusan_id" id="jurusan_{{ $uid }}" class="form-control">
                    <option value="">Umum / Lainnya</option>
                    @foreach($jurusans as $jur)
                        <option value="{{ $jur->id }}" {{ $selJur === (string) $jur->id ? 'selected' : '' }}>{{ $jur->name }}</option>
                    @endforeach
                </select>
                @if($errs->has('jurusan_id'))<div class="text-danger mt-1">{{ $errs->first('jurusan_id') }}</div>@endif
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-4 mb-3">
                <label class="form-label" for="angkatan_{{ $uid }}">Angkatan <span class="text-danger">*</span></label>
                <input type="text" name="angkatan" id="angkatan_{{ $uid }}" class="form-control" maxlength="8" required
                       placeholder="2023" value="{{ $val('angkatan', $isEdit ? $item->angkatan : '') }}">
                @if($errs->has('angkatan'))<div class="text-danger mt-1">{{ $errs->first('angkatan') }}</div>@endif
            </div>
            <div class="form-group col-md-8 mb-3">
                <label class="form-label" for="kerja_{{ $uid }}">Status Kerja / Aktivitas <span class="text-danger">*</span></label>
                <input type="text" name="status_kerja" id="kerja_{{ $uid }}" class="form-control" maxlength="255" required
                       placeholder="contoh: Programmer, Wirausaha, Kuliah" value="{{ $val('status_kerja', $isEdit ? $item->status_kerja : '') }}">
                @if($errs->has('status_kerja'))<div class="text-danger mt-1">{{ $errs->first('status_kerja') }}</div>@endif
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-md-7 mb-3">
                <label class="form-label" for="instansi_{{ $uid }}">Perusahaan / Kampus / Usaha <small class="text-muted">(opsional)</small></label>
                <input type="text" name="instansi" id="instansi_{{ $uid }}" class="form-control" maxlength="150"
                       placeholder="contoh: PT Astra Honda / Unila" value="{{ $val('instansi', $isEdit ? $item->instansi : '') }}">
                @if($errs->has('instansi'))<div class="text-danger mt-1">{{ $errs->first('instansi') }}</div>@endif
            </div>
            <div class="form-group col-md-5 mb-3">
                <label class="form-label" for="no_hp_{{ $uid }}">No. WA / HP <small class="text-muted">(opsional, privat)</small></label>
                <input type="text" name="no_hp" id="no_hp_{{ $uid }}" class="form-control" maxlength="30"
                       placeholder="0812..." value="{{ $val('no_hp', $isEdit ? $item->no_hp : '') }}">
                @if($errs->has('no_hp'))<div class="text-danger mt-1">{{ $errs->first('no_hp') }}</div>@endif
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="form-label" for="pesan_{{ $uid }}">Pesan / Testimoni <span class="text-danger">*</span></label>
            <textarea name="pesan" id="pesan_{{ $uid }}" class="form-control pesan-field" rows="3" maxlength="255" required
                      placeholder="Kesan dan pesan alumni untuk sekolah">{{ $val('pesan', $isEdit ? $item->pesan : '') }}</textarea>
            <small class="text-muted d-block text-right"><span class="pesan-count">0</span> / 255</small>
            @if($errs->has('pesan'))<div class="text-danger mt-1">{{ $errs->first('pesan') }}</div>@endif
        </div>

        <div class="form-group mb-0">
            <label class="form-label d-block">Status Publikasi</label>
            <div class="status-pills">
                <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish (Tampil di Web)</span></label>
                <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Pending</span></label>
            </div>
            @if($errs->has('status'))<div class="text-danger mt-1">{{ $errs->first('status') }}</div>@endif
        </div>
    </div>
</div>
