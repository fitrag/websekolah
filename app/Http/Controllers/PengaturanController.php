<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Pengaturan; // Assuming you have a Pengaturan model
use App\Support\SiteTheme;
use Carbon\Carbon;

class PengaturanController extends Controller
{
    //
    public function index()
    {
        // Tampilkan halaman pengaturan
        $pengaturan = Pengaturan::first(); // Ambil pengaturan pertama, sesuaikan dengan kebutuhan
        $themePresets = SiteTheme::presets();
        $themeFonts = SiteTheme::fonts();
        $themeSettings = SiteTheme::settings($pengaturan);

        return view('admin.pengaturan.index', compact('pengaturan', 'themePresets', 'themeFonts', 'themeSettings'));
    }

    public function updateTampilan(Request $request)
    {
        $presetKeys = array_merge(array_keys(SiteTheme::presets()), ['custom']);
        $fontKeys = array_keys(SiteTheme::fonts());
        $hexRule = ['required', 'regex:/^#?([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'];

        $optionalHexRule = ['nullable', 'regex:/^#?([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/'];

        $validated = $request->validate([
            'theme_preset' => ['nullable', Rule::in($presetKeys)],
            'navbar_bg_color' => $optionalHexRule,
            'topbar_bg_color' => $optionalHexRule,
            'theme_accent_color' => $optionalHexRule,
            'navbar_text_color' => $optionalHexRule,
            'navbar_auto_text' => ['nullable', 'boolean'],
            'site_font_family' => ['nullable', Rule::in($fontKeys)],
            'heading_font_family' => ['nullable', Rule::in($fontKeys)],
            'site_font_size' => ['nullable', 'integer', 'min:14', 'max:20'],
            'navbar_font_size' => ['nullable', 'integer', 'min:12', 'max:18'],
        ], [
            'navbar_bg_color.required' => 'Warna background menu bar wajib dipilih.',
            'navbar_bg_color.regex' => 'Format warna background menu bar tidak valid.',
            'topbar_bg_color.required' => 'Warna bar atas wajib dipilih.',
            'topbar_bg_color.regex' => 'Format warna bar atas tidak valid.',
            'theme_accent_color.required' => 'Warna aksen wajib dipilih.',
            'theme_accent_color.regex' => 'Format warna aksen tidak valid.',
            'navbar_text_color.regex' => 'Format warna teks menu tidak valid.',
            'site_font_family.in' => 'Jenis huruf isi tidak tersedia.',
            'heading_font_family.in' => 'Jenis huruf judul tidak tersedia.',
            'site_font_size.*' => 'Ukuran huruf isi harus antara 14 sampai 20 px.',
            'navbar_font_size.*' => 'Ukuran huruf menu harus antara 12 sampai 18 px.',
        ]);

        $pengaturan = Pengaturan::first() ?? new Pengaturan();
        $defaults = SiteTheme::presets()[SiteTheme::DEFAULT_PRESET];
        $current = SiteTheme::settings($pengaturan);

        // Preset bernama (bukan "custom") selalu memakai nilai preset-nya,
        // jadi klik preset tetap bekerja meski input warna belum terisi.
        // Perubahan manual di form mengubah theme_preset menjadi "custom"
        // (dilakukan JavaScript), sehingga nilai kiriman form yang dipakai.
        $presetKey = $validated['theme_preset'] ?? 'custom';

        if (isset(SiteTheme::presets()[$presetKey])) {
            $source = SiteTheme::presets()[$presetKey];
        } else {
            $presetKey = 'custom';
            $source = [
                'navbar_bg_color' => $validated['navbar_bg_color'] ?? $current['navbar_bg_color'],
                'topbar_bg_color' => $validated['topbar_bg_color'] ?? $current['topbar_bg_color'],
                'theme_accent_color' => $validated['theme_accent_color'] ?? $current['theme_accent_color'],
                'navbar_text_color' => $validated['navbar_text_color'] ?? $current['navbar_text_color'],
                'navbar_auto_text' => $request->boolean('navbar_auto_text'),
                'site_font_family' => $validated['site_font_family'] ?? $current['site_font_family'],
                'heading_font_family' => $validated['heading_font_family'] ?? $current['heading_font_family'],
                'site_font_size' => $validated['site_font_size'] ?? $current['site_font_size'],
                'navbar_font_size' => $validated['navbar_font_size'] ?? $current['navbar_font_size'],
            ];
        }

        $navbarBg = SiteTheme::normalizeHex($source['navbar_bg_color'], $defaults['navbar_bg_color']);
        $topbarBg = SiteTheme::normalizeHex($source['topbar_bg_color'], $defaults['topbar_bg_color']);
        $accent = SiteTheme::normalizeHex($source['theme_accent_color'], $defaults['theme_accent_color']);
        $autoText = (bool) ($source['navbar_auto_text'] ?? false);
        $navbarText = $autoText
            ? SiteTheme::autoText($navbarBg)
            : SiteTheme::normalizeHex($source['navbar_text_color'] ?? null, SiteTheme::autoText($navbarBg));

        $pengaturan->theme_preset = $presetKey;
        $pengaturan->navbar_bg_color = $navbarBg;
        $pengaturan->topbar_bg_color = $topbarBg;
        $pengaturan->navbar_auto_text = $autoText;
        $pengaturan->navbar_text_color = $navbarText;
        $pengaturan->theme_accent_color = $accent;
        $pengaturan->site_font_family = $source['site_font_family'];
        $pengaturan->heading_font_family = $source['heading_font_family'];
        $pengaturan->site_font_size = (int) $source['site_font_size'];
        $pengaturan->navbar_font_size = (int) $source['navbar_font_size'];
        $pengaturan->save();

        return redirect()
            ->to(route('admin.pengaturan.index') . '#tampilan-website')
            ->with('success', 'Tampilan website berhasil diperbarui.');
    }

    public function update(Request $request)
    {
        // Proses pembaruan pengaturan
        $request->validate([
            'nama_aplikasi' => 'required|string|max:255',
            'nama_sekolah' => 'required|string|max:255',
            'alamat_sekolah' => 'required|string|max:255',
            'npsn' => 'required|string|max:20',
            'nm_kepsek' => 'required|string|max:255',
            'nip_kepsek' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'header_content' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'akreditasi' => 'required|string',
            'facebook' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
            'google_review_url' => 'nullable|string|max:500',
            'google_rating' => 'nullable|numeric|min:0|max:5',
        ]);
        $pengaturan = Pengaturan::first() ?? new Pengaturan();

        $logo = $pengaturan->logo;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $dt = Carbon::now();
            $acak  = $file->getClientOriginalExtension();
            $fileName = $request->categorie_id.'-'.$dt->format('Y-m-d-H-i-s').'.'.$acak;
            $request->file('logo')->move("images/berita", $fileName);
            $logo = $fileName;
        }
        $foto_kepsek = $pengaturan->foto_kepsek;
        if ($request->hasFile('foto_kepsek')) {
            $file = $request->file('foto_kepsek');
            $dt = Carbon::now();
            $acak  = $file->getClientOriginalExtension();
            $fileName = 'kepsek-'.$dt->format('Y-m-d-H-i-s').'.'.$acak;
            $request->file('foto_kepsek')->move("images/kepsek", $fileName);
            $foto_kepsek = $fileName;
        }
        $header_content = $pengaturan->header_content;
        if ($request->hasFile('header_content')) {
            $file = $request->file('header_content');
            $ext = $file->getClientOriginalExtension();
            $fileName = 'header-' . Carbon::now()->format('Y-m-d-H-i-s') . '-' . uniqid() . '.' . $ext;
            $targetDir = public_path('images/header');
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $file->move($targetDir, $fileName);
            $header_content = $fileName;
        }

        $pengaturan->nama_aplikasi = $request->nama_aplikasi;
        $pengaturan->nama_sekolah = $request->nama_sekolah;
        $pengaturan->alamat_sekolah = $request->alamat_sekolah;
        $pengaturan->npsn = $request->npsn;
        $pengaturan->nm_kepsek = $request->nm_kepsek;
        $pengaturan->nip_kepsek = $request->nip_kepsek;
        $pengaturan->logo = $logo;
        $pengaturan->foto_kepsek = $foto_kepsek;
        $pengaturan->header_content = $header_content;
        $pengaturan->facebook = $request->facebook;
        $pengaturan->twitter = $request->twitter;
        $pengaturan->instagram = $request->instagram;
        $pengaturan->youtube = $request->youtube;
        $pengaturan->google_review_url = $request->google_review_url;
        $pengaturan->google_rating = $request->google_rating;
        $pengaturan->akreditasi = $request->akreditasi;
        $pengaturan->save();
        
        if($pengaturan->wasRecentlyCreated) {
            return redirect()->route('admin.pengaturan.index')->with('success', 'Pengaturan berhasil ditambahkan.');
        } else {
            return redirect()->route('admin.pengaturan.index')->with('success', 'Pengaturan berhasil diperbarui.');
        }
    }
}
