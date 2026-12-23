<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'nama_pelanggan',
        'service_id',
        'kode_pesanan',
        'alamat_jemput',
        'jadwal_jemput',
        'no_whatsapp',
        'metode_pengantaran',
        'alamat_pengantaran',
        'berat_kg',
        'harga_per_kg',
        'total_harga',
        'status',
        'jemput_latitude',
        'jemput_longitude',
        'antar_latitude',
        'antar_longitude',
        'jarak_jemput_km',
        'jarak_antar_km',
        'tarif_per_km',
        'ongkir_jemput',
        'ongkir_antar',
        'total_ongkir',
    ];

    protected $appends = [
        'status_label',
        'total_harga_format',
        'harga_per_kg_format',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_jemput' => 'datetime',
            'berat_kg' => 'decimal:2',
            'harga_per_kg' => 'integer',
            'total_harga' => 'integer',
            'jemput_latitude' => 'float',
            'jemput_longitude' => 'float',
            'antar_latitude' => 'float',
            'antar_longitude' => 'float',
            'jarak_jemput_km' => 'float',
            'jarak_antar_km' => 'float',
            'tarif_per_km' => 'integer',
            'ongkir_jemput' => 'integer',
            'ongkir_antar' => 'integer',
            'total_ongkir' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->status) {
            'menunggu_penjemputan' => 'Menunggu Penjemputan',
            'sedang_diproses' => 'Sedang Diproses',
            'selesai' => 'Selesai',
            'siap_diantar' => 'Siap Diantar',
            'sudah_diantar' => 'Sudah Diantar',
            'sudah_diambil' => 'Sudah Diambil',
            default => 'Tidak Diketahui',
        });
    }

    protected function totalHargaFormat(): Attribute
    {
        return Attribute::get(
            fn () => $this->total_harga !== null
                ? 'Rp ' . number_format($this->total_harga, 0, ',', '.')
                : '-'
        );
    }

    protected function hargaPerKgFormat(): Attribute
    {
        return Attribute::get(
            fn () => 'Rp ' . number_format($this->harga_per_kg, 0, ',', '.')
        );
    }
}
