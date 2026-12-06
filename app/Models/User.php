<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'role_id',
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'is_active',
        'email_verified_at',
    ];

    /**
     * Relasi ke tabel roles.
     */
    public function role()
    {
        return $this->belongsTo(\App\Models\Role::class);
    }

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

    /**
     * Memeriksa apakah akun merupakan Super Admin (pengelola sistem & akun petugas).
     */
    public function isSuperAdmin(): bool
    {
        return strtolower($this->role?->name ?? '') === 'super_admin';
    }

    /**
     * Memeriksa apakah akun merupakan Admin (gabungan Editor & Author).
     */
    public function isAdmin(): bool
    {
        return strtolower($this->role?->name ?? '') === 'admin';
    }

    /**
     * Memeriksa apakah akun memiliki hak akses Editor (role admin).
     */
    public function isEditor(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Memeriksa apakah akun memiliki hak akses Author (role admin).
     */
    public function isAuthor(): bool
    {
        return $this->isAdmin();
    }

    /**
     * Memeriksa apakah akun merupakan staf internal (Super Admin, Admin).
     */
    public function isStaff(): bool
    {
        return in_array(strtolower($this->role?->name ?? ''), ['super_admin', 'admin'], true);
    }

    /**
     * Memeriksa apakah akun merupakan akun user publik.
     */
    public function isPublicUser(): bool
    {
        return strtolower($this->role?->name ?? '') === 'user';
    }

    /**
     * Path relatif foto profil default berdasarkan role pengguna.
     * - User biasa  → photo-profile-default-user.avif
     * - Staff (Admin, Editor, Author) → photo-profile-default-petugas.avif
     */
    public function getDefaultAvatarPath(): string
    {
        return $this->isStaff()
            ? 'images/assets/public/logo/photo-profile-default-petugas.avif'
            : 'images/assets/public/logo/photo-profile-default-user.avif';
    }

    /**
     * URL lengkap foto profil default berdasarkan role pengguna.
     */
    public function getDefaultAvatarUrl(): string
    {
        return asset($this->getDefaultAvatarPath());
    }

    /**
     * URL foto profil aktif (avatar kustom atau default sesuai role).
     */
    public function getAvatarUrl(): string
    {
        return $this->avatar ? asset($this->avatar) : $this->getDefaultAvatarUrl();
    }
}
