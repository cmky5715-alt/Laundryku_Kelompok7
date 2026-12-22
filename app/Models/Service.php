<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'nama_layanan',
        'harga_per_kg',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_kg' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    // Relasi: satu layanan dapat digunakan pada banyak pesanan.
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
