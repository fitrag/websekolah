<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function levelRef()
    {
        return $this->belongsTo(Level::class, 'level', 'slug');
    }

    public function isAdmin(): bool
    {
        return optional($this->levelRef)->type === 'admin';
    }

    public function isUserJurusan(): bool
    {
        $level = $this->levelRef;

        return $level
            && $level->type === 'userjurusan'
            && array_key_exists((string) $level->department, Level::DEPARTMENTS);
    }

    /**
     * Cek akses ke sebuah halaman (key dari tabel pages).
     * Admin selalu boleh; user jurusan sesuai daftar izin pada levelnya.
     */
    public function hasAccess(string $permission): bool
    {
        $level = $this->levelRef;

        // Pengelola jurusan selalu boleh mengelola kegiatan/berita jurusannya
        // sendiri; pembatasan per jurusan ada di JurusanKegiatanController.
        if ($permission === 'jurusan-kegiatan' && $this->isUserJurusan()) {
            return true;
        }

        return $level ? $level->hasPermission($permission) : false;
    }

    public function department(): ?string
    {
        return $this->isUserJurusan() ? $this->levelRef->department : null;
    }

    public function avatarUrl(): string
    {
        if ($this->avatar && is_file(public_path($this->avatar))) {
            return asset($this->avatar);
        }

        return asset('style/assets/images/avatar-4.jpg');
    }

    public function levelLabel(): string
    {
        return $this->levelRef->name ?? ucfirst(str_replace('_', ' ', (string) $this->level));
    }
}
