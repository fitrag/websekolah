{{-- Isi form sambutan kepala sekolah (modal tambah & edit). Params: $item (Sambutan|null), $uid, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $val = fn ($key, $default = '') => $useOld ? old($key, $default) : $default;
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $status = $val('status', $isEdit ? $item->status : 'publish');
@endphp

<div class="row">
    <div class="col-md-4 mb-4">
        <label class="form-label text-center d-block">Foto Kepala Sekolah</label>
        @include('admin.sambutan._photo_field', ['current' => $isEdit ? $item->foto_url : null])
        @foreach($errs->get('foto') as $m)<div class="text-danger text-center mt-2">{{ $m }}</div>@endforeach
    </div>

    <div class="col-md-8">
        <div class="form-group mb-3">
            <label class="form-label" for="nama_kepsek_{{ $uid }}">Nama Kepala Sekolah</label>
            <input type="text" name="nama_kepsek" id="nama_kepsek_{{ $uid }}" class="form-control" maxlength="150" required
                   placeholder="contoh: TEGUH SETIAWAN, S.T., M.M.Pd"
                   value="{{ $val('nama_kepsek', $isEdit ? $item->nama_kepsek : '') }}">
            @if($errs->has('nama_kepsek'))<div class="text-danger mt-1">{{ $errs->first('nama_kepsek') }}</div>@endif
        </div>

        <div class="form-row">
            <div class="form-group col-md-7 mb-3">
                <label class="form-label" for="jabatan_{{ $uid }}">Jabatan</label>
                <input type="text" name="jabatan" id="jabatan_{{ $uid }}" class="form-control" maxlength="100" required
                       placeholder="Kepala Sekolah"
                       value="{{ $val('jabatan', $isEdit ? $item->jabatan : 'Kepala Sekolah') }}">
                @if($errs->has('jabatan'))<div class="text-danger mt-1">{{ $errs->first('jabatan') }}</div>@endif
            </div>
            <div class="form-group col-md-5 mb-3">
                <label class="form-label" for="nip_{{ $uid }}">NIP <small class="text-muted">(opsional)</small></label>
                <input type="text" name="nip" id="nip_{{ $uid }}" class="form-control" maxlength="50"
                       placeholder="NIP Kepala Sekolah"
                       value="{{ $val('nip', $isEdit ? $item->nip : '') }}">
                @if($errs->has('nip'))<div class="text-danger mt-1">{{ $errs->first('nip') }}</div>@endif
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="form-label" for="judul_{{ $uid }}">Judul Bagian</label>
            <input type="text" name="judul" id="judul_{{ $uid }}" class="form-control" maxlength="200" required
                   placeholder="Sambutan Kepala Sekolah"
                   value="{{ $val('judul', $isEdit ? $item->judul : 'Sambutan Kepala Sekolah') }}">
            @if($errs->has('judul'))<div class="text-danger mt-1">{{ $errs->first('judul') }}</div>@endif
        </div>

        <div class="form-group mb-0">
            <label class="form-label">Status</label>
            <div class="status-pills">
                <label><input type="radio" name="status" value="publish" {{ $status === 'publish' ? 'checked' : '' }}><span class="pub"><i class="fa fa-check-circle"></i> Publish (Tampil di Beranda)</span></label>
                <label><input type="radio" name="status" value="pending" {{ $status === 'pending' ? 'checked' : '' }}><span class="pen"><i class="fa fa-clock-o"></i> Draft / Pending</span></label>
            </div>
            <small class="form-text text-muted mt-1">Hanya satu sambutan yang aktif (Publish) pada beranda.</small>
        </div>
    </div>
</div>

<div class="form-group mt-3 mb-0">
    <label class="form-label" for="isi_{{ $uid }}">Isi Sambutan</label>
    <textarea name="isi" id="isi_{{ $uid }}" class="form-control sambutan-editor" rows="7">{{ $val('isi', $isEdit ? $item->isi : '') }}</textarea>
    @if($errs->has('isi'))<div class="text-danger mt-1">{{ $errs->first('isi') }}</div>@endif
</div>
