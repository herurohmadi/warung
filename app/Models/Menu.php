<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Menu extends Model
{
    protected $fillable = [
        'name', 'category', 'price', 'unit', 'price_type', 'description',
        'photo', 'is_available', 'is_featured', 'sort_order',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'is_featured'  => 'boolean',
        'price'        => 'integer',
        'sort_order'   => 'integer',
    ];

    /** Normalisasi satuan lama yang mungkin tersimpan dengan huruf kapital. */
    public function getUnitAttribute($value): ?string
    {
        return $value !== null ? Str::lower($value) : null;
    }

    /** Menu "beli berapa pun" (ada minimal beli). */
    public function isFlexible(): bool
    {
        return $this->price_type === 'flexible';
    }

    /** URL foto, atau null kalau belum ada foto. */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo ? asset('uploads/menus/' . $this->photo) : null;
    }

    /** Teks harga yang tampil ke pelanggan. */
    public function getPriceTextAttribute(): string
    {
        $rp = "Rp\u{00A0}" . number_format($this->price, 0, ',', '.');

        return $this->isFlexible()
            ? 'Minimal beli ' . $rp
            : $rp . ' / ' . $this->unit;
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
