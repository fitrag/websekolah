{{-- Form modal Jurusan / P. Keahlian. Params: $item (Jurusan|null), $uid, $useOld (bool) --}}
@php
    $isEdit = !empty($item);
    $v = fn ($k, $d = '') => $useOld ? old($k, $d) : ($isEdit ? ($item->$k ?? $d) : $d);
    $errs = $useOld ? $errors : new \Illuminate\Support\MessageBag();
    $status = (string) $v('status', 'publish');
    $showInBerita = (bool) ($useOld ? old('show_in_berita', false) : ($isEdit ? $item->show_in_berita : false));
@endphp

<div class="row">
    <div class="col-md-4 mb-3 mb-md-0 border-right">
        <label class="form-label d-block text-center">Foto / Sampul Jurusan <small class="text-muted">(opsional)</small></label>
        @include('admin.jurusan._photo_field', ['current' => $isEdit ? $item->gambar_url : null])
        @foreach($errs->get('gambar') as $m)<div class="text-danger text-center mt-2">{{ $m }}</div>@endforeach
    </div>

    <div class="col-md-8">
        <div class="form-row">
            <div class="form-group col-md-8 mb-3">
                <label class="form-label" for="jur_name_{{ $uid }}">Nama Program Keahlian <span class="text-danger">*</span></label>
                <input type="text" id="jur_name_{{ $uid }}" name="name" class="form-control" maxlength="255" required
                       placeholder="contoh: Teknik Komputer dan Jaringan" value="{{ $v('name') }}">
                @if($errs->has('name'))<div class="text-danger mt-1">{{ $errs->first('name') }}</div>@endif
            </div>
            <div class="form-group col-md-4 mb-3">
                <label class="form-label" for="jur_kode_{{ $uid }}">Singkatan / Kode</label>
                <input type="text" id="jur_kode_{{ $uid }}" name="kode" class="form-control" maxlength="20"
                       placeholder="contoh: TKJ" value="{{ $v('kode') }}">
            </div>
        </div>

        <div class="form-group mb-3">
            <label class="form-label" for="jur_kaprog_{{ $uid }}">Kepala Program Keahlian (Kaprog) <small class="text-muted">(opsional)</small></label>
            <input type="text" id="jur_kaprog_{{ $uid }}" name="kaprog" class="form-control" maxlength="150"
                   placeholder="contoh: Handono Suwarno, S.Si" value="{{ $v('kaprog') }}">
        </div>

        <div class="form-group mb-3">
            <label class="form-label" for="jur_desc_{{ $uid }}">Profil &amp; Deskripsi Jurusan <span class="text-danger">*</span></label>
            <textarea id="jur_desc_{{ $uid }}" name="description" class="form-control jurusan-editor" rows="5">{{ $v('description') }}</textarea>
            @if($errs->has('description'))<div class="text-danger mt-1">{{ $errs->first('description') }}</div>@endif
        </div>

        <div class="form-row">
            <div class="form-group col-md-6 mb-3">
                <label class="form-label" for="jur_komp_{{ $uid }}">Kompetensi yang Dipelajari <small class="text-muted">(opsional)</small></label>
                <textarea id="jur_komp_{{ $uid }}" name="kompetensi" rows="3" class="form-control"
                          placeholder="Satu poin per baris, contoh:&#10;Administrasi Server &amp; Jaringan&#10;Fiber Optik &amp; Mikrotik">{{ $v('kompetensi') }}</textarea>
            </div>
            <div class="form-group col-md-6 mb-3">
                <label class="form-label" for="jur_prospek_{{ $uid }}">Prospek Kerja Lulusan <small class="text-muted">(opsional)</small></label>
                <textarea id="jur_prospek_{{ $uid }}" name="prospek_kerja" rows="3" class="form-control"
                          placeholder="Satu poin per baris, contoh:&#10;Network Engineer&#10;IT Support / SysAdmin">{{ $v('prospek_kerja') }}</textarea>
            </div>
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
                        <strong>Tampilkan profil jurusan di berita</strong>
                        <small>Ikut tampil di Berita Terbaru bila Publish.</small>
                    </span>
                </label>
            </div>
        </div>
    </div>
</div>
