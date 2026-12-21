<?php

namespace App\Http\Controllers;

use App\Models\Level;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LevelController extends Controller
{
    public function index()
    {
        $levels = Level::withCount('users')->orderBy('id')->get();

        return view('admin.level.index', compact('levels'));
    }

    public function create()
    {
        $departments = Level::DEPARTMENTS;
        $permissionGroups = Page::assignableGrouped();

        return view('admin.level.create', compact('departments', 'permissionGroups'));
    }

    public function store(Request $request)
    {
        $data = $this->validateLevel($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        Level::create($data);

        return redirect()->route('admin.level.index')->with('success', 'Level akses berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $level = Level::findOrFail($id);
        $departments = Level::DEPARTMENTS;
        $permissionGroups = Page::assignableGrouped();

        return view('admin.level.edit', compact('level', 'departments', 'permissionGroups'));
    }

    public function update(Request $request, $id)
    {
        $level = Level::findOrFail($id);
        $data = $this->validateLevel($request, $level->id);

        if ($level->slug === 'admin' && $data['type'] !== 'admin') {
            return back()->withInput()->withErrors([
                'type' => 'Level Administrator bawaan harus tetap bertipe Admin.',
            ]);
        }

        $level->update($data);

        return redirect()->route('admin.level.index')->with('success', 'Level akses berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $level = Level::findOrFail($id);

        if ($level->slug === 'admin') {
            return back()->with('error', 'Level Administrator bawaan tidak dapat dihapus.');
        }

        if ($level->users()->exists()) {
            return back()->with('error', 'Level masih digunakan oleh user. Pindahkan user ke level lain terlebih dahulu.');
        }

        $level->delete();

        return redirect()->route('admin.level.index')->with('success', 'Level akses berhasil dihapus.');
    }

    private function validateLevel(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                $ignoreId ? Rule::unique('levels', 'name')->ignore($ignoreId) : 'unique:levels,name',
            ],
            'type' => 'required|in:admin,userjurusan',
            'department' => [
                'nullable',
                'required_if:type,userjurusan',
                Rule::in(array_keys(Level::DEPARTMENTS)),
            ],
            'description' => 'nullable|string',
            'permissions' => 'nullable|array',
            'permissions.*' => ['string', Rule::in(Page::assignableKeys())],
        ], $this->messages());

        if ($data['type'] === 'admin') {
            // Admin selalu memiliki akses penuh, daftar izin tidak diperlukan.
            $data['department'] = null;
            $data['permissions'] = null;
        } else {
            if (!empty($data['department'])) {
                $data['department'] = strtolower($data['department']);
            }
            $data['permissions'] = array_values(array_unique($data['permissions'] ?? []));
        }

        return $data;
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'level';
        $slug = $base;
        $counter = 2;

        while (Level::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function messages(): array
    {
        return [
            'name.required' => 'Nama level wajib diisi.',
            'name.unique' => 'Nama level sudah digunakan.',
            'type.required' => 'Tipe akses wajib dipilih.',
            'type.in' => 'Tipe akses tidak valid.',
            'department.required_if' => 'Jurusan wajib dipilih untuk tipe User Jurusan.',
            'department.in' => 'Jurusan yang dipilih tidak valid.',
            'permissions.*.in' => 'Halaman akses yang dipilih tidak valid.',
        ];
    }
}
