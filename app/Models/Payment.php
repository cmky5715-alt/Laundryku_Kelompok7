<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'kode_pembayaran',
        'jumlah_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status',
        'tanggal_bayar',
        'diverifikasi_pada',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'integer',
            'tanggal_bayar' => 'datetime',
            'diverifikasi_pada' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(PaymentHistory::class)
            ->orderBy('created_at', 'asc');
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->status) {
            'belum_bayar' => 'Belum Bayar',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'lunas' => 'Lunas',
            default => 'Tidak diketahui',
        });
    }

    protected function jumlahBayarFormat(): Attribute
    {
        return Attribute::get(
            fn () => 'Rp ' . number_format(
                $this->jumlah_bayar ?? 0,
                0,
                ',',
                '.'
            )
        );
    }
}