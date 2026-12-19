<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $fillable = ['kantin_id', 'nama', 'deskripsi', 'harga', 'kategori', 'ikon', 'foto', 'tersedia'];

    protected function casts(): array
    {
        return ['tersedia' => 'boolean', 'harga' => 'integer'];
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? Storage::disk('public')->url($this->foto) : null;
    }
}
