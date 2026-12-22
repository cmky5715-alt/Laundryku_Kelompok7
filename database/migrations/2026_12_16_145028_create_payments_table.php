<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->unique()
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('kode_pembayaran')->unique();

            $table->unsignedBigInteger('jumlah_bayar');

            $table->enum('metode_pembayaran', [
                'transfer',
                'tunai',
            ])->nullable();

            $table->string('bukti_pembayaran')->nullable();

            $table->enum('status', [
                'belum_bayar',
                'menunggu_verifikasi',
                'lunas',
            ])->default('belum_bayar');

            $table->dateTime('tanggal_bayar')->nullable();

            $table->dateTime('diverifikasi_pada')->nullable();

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
