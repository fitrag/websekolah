<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Daftar halaman admin yang dikelola dinamis dari database.
 * Dipakai untuk: menu sidebar, pilihan "Akses Halaman" pada Level, dan pengecekan akses berdasarkan URL.
 */
class Page extends Model
{
    protected $table = 'pages';

    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'is_admin_only' => 'boolean',
        'is_system' => 'boolean',
        'sort_order' => 'integer',
    ];

    private static ?Collection $activeMemo = null;

    protected static function booted(): void
    {
        $reset = fn () => self::$activeMemo = null;
        static::saved($reset);
        static::deleted($reset);
    }

    /** Semua halaman aktif, urut sesuai sort_order. */
    public static function active(): Collection
    {
        return self::$activeMemo ??= static::where('is_active', true)
            ->orderBy('sort_order')->orderBy('id')->get();
    }

    /** Halaman yang bisa dibagikan ke level selain admin. */
    public static function assignable(): Collection
    {
        return static::active()->where('is_admin_only', false)->values();
    }

    /** [group => [key => label]] untuk checkbox akses halaman. */
    public static function assignableGrouped(): array
    {
        $groups = [];
        foreach (static::assignable() as $page) {
            $groups[$page->group_name][$page->key] = $page->label;
        }

        return $groups;
    }

    public static function assignableKeys(): array
    {
        return static::assignable()->pluck('key')->all();
    }

    /** [key => label] seluruh halaman (untuk tampilan ringkas). */
    public static function labelMap(): array
    {
        return static::active()->pluck('label', 'key')->all();
    }

    /** Menu sidebar untuk user, dikelompokkan per group_name. */
    public static function menuFor($user): Collection
    {
        if (!$user) {
            return collect();
        }

        return static::active()
            ->filter(fn (Page $p) => $user->isAdmin() || (!$p->is_admin_only && $user->hasAccess($p->key)))
            ->sortBy(fn (Page $p) => mb_strtolower($p->label))
            ->groupBy('group_name')
            ->sortKeys(SORT_NATURAL | SORT_FLAG_CASE);
    }

    public function hasUrl(): bool
    {
        return filled($this->url) && $this->url !== '#';
    }

    public function path(): ?string
    {
        return $this->hasUrl() ? 'admin/' . trim($this->url, '/') : null;
    }

    public function href(): string
    {
        return $this->hasUrl() ? url($this->path()) : '#';
    }

    public function isCurrent(Request $request): bool
    {
        return $this->hasUrl() && $request->is($this->path(), $this->path() . '/*');
    }
}
