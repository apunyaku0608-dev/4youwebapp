<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLES = [
        'mahasiswa' => 'Mahasiswa',
        'kurir' => 'Kurir',
        'kantin' => 'Kantin / UMKM',
        'admin' => 'Admin',
    ];

    protected $fillable = ['name', 'email', 'password', 'role', 'status_akun', 'alasan_tolak', 'diverifikasi_at', 'phone', 'nim', 'is_gold'];

    /** Peran yang wajib diverifikasi admin sebelum bisa dipakai. */
    public const PERLU_VERIFIKASI = ['kantin', 'kurir'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_gold' => 'boolean',
            'diverifikasi_at' => 'datetime',
        ];
    }

    public function kantin(): HasOne
    {
        return $this->hasOne(Kantin::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function antaran(): HasMany
    {
        return $this->hasMany(Order::class, 'kurir_id');
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isAktif(): bool
    {
        return ($this->status_akun ?? 'aktif') === 'aktif';
    }

    public function scopeAktif($q)
    {
        return $q->where('status_akun', 'aktif');
    }

    public function homeRoute(): string
    {
        if (! $this->isAktif()) {
            return route('verifikasi.status');
        }

        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'kantin' => route('kantin.dashboard'),
            'kurir' => route('kurir.dashboard'),
            default => route('beranda'),
        };
    }

    public function getInisialAttribute(): string
    {
        return collect(explode(' ', $this->name))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    }
}
