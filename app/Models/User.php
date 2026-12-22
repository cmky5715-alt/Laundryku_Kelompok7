<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_hp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: satu pengguna dapat memiliki banyak pesanan.
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Memeriksa apakah pengguna merupakan admin.
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Memeriksa apakah pengguna merupakan pelanggan.
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }
}
