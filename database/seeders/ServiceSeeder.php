<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'nama_layanan' => 'Cuci Kering',
                'harga_per_kg' => 5000,
                'deskripsi' => 'Layanan mencuci pakaian hingga bersih dan kering.',
            ],
            [
                'nama_layanan' => 'Cuci Setrika',
                'harga_per_kg' => 7000,
                'deskripsi' => 'Layanan mencuci, mengeringkan, dan menyetrika pakaian.',
            ],
            [
                'nama_layanan' => 'Setrika Saja',
                'harga_per_kg' => 4000,
                'deskripsi' => 'Layanan menyetrika pakaian tanpa proses pencucian.',
            ],
        ];

        foreach ($services as $service) {
            DB::table('services')->updateOrInsert(
                ['nama_layanan' => $service['nama_layanan']],
                [
                    'harga_per_kg' => $service['harga_per_kg'],
                    'deskripsi' => $service['deskripsi'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
