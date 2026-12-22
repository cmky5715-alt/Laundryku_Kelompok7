<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentHistory extends Model
{
    protected $fillable = [
        'payment_id',
        'bukti_pembayaran',
        'metode_pembayaran',
        'jumlah_bayar',
        'status',
        'catatan_admin',
        'tanggal_pengajuan',
        'tanggal_verifikasi',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'integer',
            'tanggal_pengajuan' => 'datetime',
            'tanggal_verifikasi' => 'datetime',
        ];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}