<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $guarded = [''];

    protected $casts = [
        'permissions' => 'array',
    ];

    public const DEPARTMENTS = [
        'tkj' => 'TKJ',
        'dkv' => 'DKV',
        'tp'  => 'TP',
        'to'  => 'TO',
        'tsm' => 'TSM',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'level', 'slug');
    }

    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }

    public function isUserJurusan(): bool
    {
        return $this->type === 'userjurusan' && array_key_exists((string) $this->department, self::DEPARTMENTS);
    }

    /**
     * Daftar halaman yang bisa diakses ditentukan dinamis lewat tabel `pages`
     * (menu Halaman Akses). Admin selalu memiliki akses ke semua halaman.
     */
    public function hasPermission(string $key): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return in_array($key, $this->permissions ?? [], true);
    }

    public function permissionLabels(): array
    {
        if ($this->isAdmin()) {
            return ['Semua halaman'];
        }

        $map = Page::labelMap();
        $labels = [];
        foreach ($this->permissions ?? [] as $key) {
            if (isset($map[$key])) {
                $labels[] = $map[$key];
            }
        }

        return $labels;
    }

    public function departmentLabel(): ?string
    {
        if (!$this->department) {
            return null;
        }

        return self::DEPARTMENTS[$this->department] ?? strtoupper($this->department);
    }
}
