<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kantin extends Model
{
    protected $fillable = ['user_id', 'nama', 'lokasi', 'jam_buka', 'jam_tutup', 'rating', 'ikon', 'is_open'];

    protected function casts(): array
    {
        return ['is_open' => 'boolean', 'rating' => 'float'];
    }

    public function pemilik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Hanya kantin yang pemiliknya sudah diverifikasi admin. */
    public function scopeTerverifikasi(Builder $q): Builder
    {
        return $q->whereHas('pemilik', fn ($u) => $u->where('status_akun', 'aktif'));
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }

    public function getJamLabelAttribute(): string
    {
        return jam_label($this->jam_buka).' - '.jam_label($this->jam_tutup);
    }
}
