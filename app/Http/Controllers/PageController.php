<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::orderBy('sort_order')->orderBy('id')->get()->groupBy('group_name');

        return view('admin.halaman.index', compact('pages'));
    }

    public function create()
    {
        $page = new Page(['icon' => 'ti-layers', 'is_active' => true, 'sort_order' => ((int) Page::max('sort_order')) + 1]);

        return view('admin.halaman.create', [
            'page' => $page,
            'groups' => $this->groups(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(array_merge($this->rules(), [
            'key' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9_-]+$/', 'unique:pages,key'],
        ]), $this->messages());

        Page::create($this->normalize($data, $request));

        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil ditambahkan. Level dapat langsung diberi akses ke halaman ini.');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);

        return view('admin.halaman.edit', [
            'page' => $page,
            'groups' => $this->groups(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);
        $data = $request->validate($this->rules(), $this->messages());
        $data = $this->normalize($data, $request);

        // Halaman bawaan sistem: status "khusus admin" tidak boleh diubah.
        if ($page->is_system) {
            unset($data['is_admin_only']);
        }

        $page->update($data);

        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $page = Page::findOrFail($id);

        if ($page->is_system) {
            return back()->with('error', 'Halaman bawaan sistem tidak dapat dihapus. Nonaktifkan saja bila tidak diperlukan.');
        }

        // Bersihkan izin halaman ini dari semua level.
        foreach (Level::whereNotNull('permissions')->get() as $level) {
            $perms = array_values(array_diff($level->permissions ?? [], [$page->key]));
            if ($perms !== ($level->permissions ?? [])) {
                $level->update(['permissions' => $perms]);
            }
        }

        $page->delete();

        return redirect()->route('admin.halaman.index')->with('success', 'Halaman berhasil dihapus.');
    }

    private function groups(): array
    {
        return Page::query()->orderBy('sort_order')->pluck('group_name')->unique()->values()->all();
    }

    private function rules(): array
    {
        return [
            'label' => 'required|string|max:100',
            'group_name' => 'required|string|max:100',
            'url' => ['nullable', 'string', 'max:150', 'regex:/^(#|[A-Za-z0-9_\-\.\/]+)$/'],
            'icon' => ['nullable', 'string', 'max:50', 'regex:/^[a-z0-9\- ]+$/i'],
            'sort_order' => 'nullable|integer|min:0|max:9999',
        ];
    }

    private function normalize(array $data, Request $request): array
    {
        $data['url'] = trim($data['url'] ?? '', '/') ?: '#';
        $data['icon'] = trim($data['icon'] ?? '') ?: 'ti-layers';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_admin_only'] = $request->boolean('is_admin_only');

        return $data;
    }

    private function messages(): array
    {
        return [
            'key.required' => 'Kode halaman wajib diisi.',
            'key.regex' => 'Kode hanya boleh huruf kecil, angka, strip (-) dan underscore (_).',
            'key.unique' => 'Kode halaman sudah digunakan.',
            'label.required' => 'Nama halaman wajib diisi.',
            'group_name.required' => 'Kelompok menu wajib diisi.',
            'url.regex' => 'URL hanya boleh huruf, angka, / - _ . atau # (tanpa awalan /admin).',
            'icon.regex' => 'Format ikon tidak valid, contoh: ti-layers.',
        ];
    }
}
