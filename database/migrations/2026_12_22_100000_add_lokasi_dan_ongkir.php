<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_usaha', function (Blueprint $table) {
            $table->id();
            $table->text('alamat');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            // Perbaikan: form mengizinkan kedua kolom ini kosong.
            $table->text('alamat_jemput')->nullable()->change();
            $table->dateTime('jadwal_jemput')->nullable()->change();

            foreach (['jemput_latitude', 'jemput_longitude', 'antar_latitude', 'antar_longitude'] as $kolom) {
                $table->decimal($kolom, 10, 7)->nullable();
            }
            $table->decimal('jarak_jemput_km', 8, 1)->nullable();
            $table->decimal('jarak_antar_km', 8, 1)->nullable();
            foreach (['tarif_per_km', 'ongkir_jemput', 'ongkir_antar', 'total_ongkir'] as $kolom) {
                $table->unsignedInteger($kolom)->default(0);
            }
        });
    }

    public function down(): void
    {
        // alamat_jemput & jadwal_jemput sengaja tetap nullable agar data lama aman.
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'jemput_latitude', 'jemput_longitude', 'antar_latitude', 'antar_longitude',
                'jarak_jemput_km', 'jarak_antar_km', 'tarif_per_km',
                'ongkir_jemput', 'ongkir_antar', 'total_ongkir',
            ]);
        });

        Schema::dropIfExists('lokasi_usaha');
    }
};
