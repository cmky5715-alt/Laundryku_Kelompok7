<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiUsaha extends Model
{
    protected $table = 'lokasi_usaha';

    protected $fillable = ['alamat', 'latitude', 'longitude'];

    protected function casts(): array
    {
        return ['latitude' => 'float', 'longitude' => 'float'];
    }
}
