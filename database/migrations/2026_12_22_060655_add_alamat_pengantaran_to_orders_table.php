
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Pilihan pengantaran atau ambil sendiri
            $table->string('metode_pengantaran')
                ->default('antar')
                ->after('alamat_jemput');

            // Alamat tujuan pengantaran
            $table->text('alamat_pengantaran')
                ->nullable()
                ->after('metode_pengantaran');
        });

        // Tambahkan status baru untuk pesanan yang diambil sendiri
        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
                'siap_diantar',
                'sudah_diantar',
                'sudah_diambil'
            ) DEFAULT 'menunggu_penjemputan'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE orders
            MODIFY status ENUM(
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
                'siap_diantar',
                'sudah_diantar'
            ) DEFAULT 'menunggu_penjemputan'
        ");

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pengantaran',
                'alamat_pengantaran',
            ]);
        });
    }
};
