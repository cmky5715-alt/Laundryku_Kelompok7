
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel layanan laundry
        Schema::create('services', function (Blueprint $table) {
            $table->id();

            $table->string('nama_layanan');
            $table->unsignedInteger('harga_per_kg');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        // Tabel pesanan laundry
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('service_id')
                ->constrained('services')
                ->restrictOnDelete();

            $table->string('kode_pesanan')->unique();
            $table->text('alamat_jemput')->nullable();
            $table->dateTime('jadwal_jemput')->nullable();
            $table->string('no_whatsapp', 20);

            // Diisi admin setelah pakaian dijemput
            $table->decimal('berat_kg', 8, 2)->nullable();

            // Harga disimpan sebagai snapshot saat pesanan dibuat
            $table->unsignedInteger('harga_per_kg');

            // Diisi setelah berat pakaian dimasukkan
            $table->unsignedBigInteger('total_harga')->nullable();

            $table->enum('status', [
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
                'siap_diantar',
                'sudah_diantar',
            ])->default('menunggu_penjemputan');

            $table->timestamps();
        });

        // Tabel riwayat perubahan status pesanan
        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('status');
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Hapus tabel anak terlebih dahulu
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('services');
    }
};
