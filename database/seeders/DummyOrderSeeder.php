<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class DummyOrderSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $sekarang = Carbon::now();

            $awalMingguTerakhir = $sekarang->copy()
                ->startOfWeek(Carbon::MONDAY)
                ->subWeek()
                ->startOfDay();

            $akhirMingguTerakhir = $awalMingguTerakhir->copy()
                ->addDays(6)
                ->endOfDay();

            $tujuhHariLalu = $sekarang->copy()->subDays(7);
            $enamBulanLalu = $sekarang->copy()->subMonths(6);
            $duaTahunLalu = $sekarang->copy()->subYears(2);

            // Ambil akun pelanggan yang sudah tersedia.
            $pelanggan = DB::table('users')
                ->where('role', 'customer')
                ->get();

            // Ambil layanan laundry yang tersedia.
            $layanan = DB::table('services')
                ->where('is_active', true)
                ->get();

            if ($layanan->isEmpty()) {
                $layanan = DB::table('services')->get();
            }

            if ($layanan->isEmpty()) {
                throw new RuntimeException(
                    'Data layanan belum tersedia. Tambahkan layanan terlebih dahulu.'
                );
            }

            // Hapus hanya data dummy dari seeder ini jika dijalankan ulang.
            $idDummy = DB::table('orders')
                ->where('kode_pesanan', 'like', 'DMY-%')
                ->pluck('id');

            if ($idDummy->isNotEmpty()) {
                DB::table('order_status_histories')
                    ->whereIn('order_id', $idDummy)
                    ->delete();

                DB::table('orders')
                    ->whereIn('id', $idDummy)
                    ->delete();
            }

            $namaContoh = [
                'Andi Saputra',
                'Budi Santoso',
                'Citra Amelia',
                'Dewi Anggraini',
                'Eko Pratama',
                'Fajar Ramadhan',
                'Fitri Handayani',
                'Hendra Saputra',
                'Indah Permata',
                'Joko Susanto',
                'Lina Marlina',
                'Maya Sari',
                'Nanda Putri',
                'Rizky Maulana',
                'Siti Rahma',
                'Taufik Hidayat',
                'Wulan Safitri',
                'Yogi Pratama',
                'Dian Puspita',
                'Rani Oktavia',
            ];

            $alamatContoh = [
                'Jl. Sudirman No. 12',
                'Jl. Ahmad Yani No. 25',
                'Jl. Diponegoro No. 8',
                'Jl. Imam Bonjol No. 17',
                'Jl. Raya Padang No. 30',
                'Jl. Merdeka No. 10',
                'Jl. Khatib Sulaiman No. 5',
                'Jl. Veteran No. 21',
                'Jl. Gajah Mada No. 14',
            ];

            $statusList = [
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
                'siap_diantar',
                'sudah_diantar',
                'sudah_diambil',
            ];

            /*
             * TOTAL 650 PESANAN DUMMY
             *
             * 70 pesanan untuk penghasilan Senin-Minggu
             * pada minggu terakhir yang sudah selesai.
             *
             * 150 pesanan dalam 7 hari terakhir.
             *
             * 215 pesanan antara 7 hari sampai 6 bulan.
             *
             * 215 pesanan antara 6 bulan sampai 2 tahun.
             */

            // =========================================
            // 1. DATA PENGHASILAN SENIN SAMPAI MINGGU
            // =========================================

            // Buat 10 pesanan selesai diantarkan setiap hari.
            for ($hari = 0; $hari < 7; $hari++) {
                $tanggal = $awalMingguTerakhir
                    ->copy()
                    ->addDays($hari);

                for ($i = 0; $i < 10; $i++) {
                    // Pesanan dibuat pagi agar seluruh riwayat
                    // pengantaran tercatat pada hari yang sama.
                    $tanggalPesanan = $tanggal->copy()
                        ->setTime(
                            random_int(8, 10),
                            random_int(0, 59),
                            random_int(0, 59)
                        );

                    $this->simpanPesanan(
                        $tanggalPesanan,
                        'sudah_diantar',
                        $pelanggan,
                        $layanan,
                        $namaContoh,
                        $alamatContoh,
                        $sekarang
                    );
                }
            }

            // =========================================
            // 2. DATA 7 HARI TERAKHIR
            // =========================================

            for ($i = 0; $i < 150; $i++) {
                $tanggalPesanan = $this->tanggalAcak(
                    $tujuhHariLalu,
                    $sekarang
                );

                $status = $statusList[array_rand($statusList)];

                $this->simpanPesanan(
                    $tanggalPesanan,
                    $status,
                    $pelanggan,
                    $layanan,
                    $namaContoh,
                    $alamatContoh,
                    $sekarang
                );
            }

            // =========================================
            // 3. DATA 7 HARI SAMPAI 6 BULAN
            // =========================================

            for ($i = 0; $i < 215; $i++) {
                $tanggalPesanan = $this->tanggalAcak(
                    $enamBulanLalu,
                    $tujuhHariLalu
                );

                $status = $statusList[array_rand($statusList)];

                $this->simpanPesanan(
                    $tanggalPesanan,
                    $status,
                    $pelanggan,
                    $layanan,
                    $namaContoh,
                    $alamatContoh,
                    $sekarang
                );
            }

            // =========================================
            // 4. DATA 6 BULAN SAMPAI 2 TAHUN
            // =========================================

            for ($i = 0; $i < 215; $i++) {
                $tanggalPesanan = $this->tanggalAcak(
                    $duaTahunLalu,
                    $enamBulanLalu
                );

                $status = $statusList[array_rand($statusList)];

                $this->simpanPesanan(
                    $tanggalPesanan,
                    $status,
                    $pelanggan,
                    $layanan,
                    $namaContoh,
                    $alamatContoh,
                    $sekarang
                );
            }
        });

        $this->command->info('Berhasil membuat 650 pesanan dummy.');
        $this->command->info('70 pesanan penghasilan Senin sampai Minggu.');
        $this->command->info('150 pesanan dalam 7 hari terakhir.');
        $this->command->info('215 pesanan antara 7 hari sampai 6 bulan.');
        $this->command->info('215 pesanan antara 6 bulan sampai 2 tahun.');
    }

    /**
     * Menyimpan pesanan beserta seluruh riwayat statusnya.
     */
    private function simpanPesanan(
        Carbon $tanggalPesanan,
        string $status,
        $pelanggan,
        $layanan,
        array $namaContoh,
        array $alamatContoh,
        Carbon $sekarang
    ): void {
        $dataLayanan = $layanan->random();

        $dataPelanggan = $pelanggan->isNotEmpty()
            ? $pelanggan->random()
            : null;

        $namaPelanggan = $dataPelanggan
            ? $dataPelanggan->name
            : $namaContoh[array_rand($namaContoh)];

        $metodePengantaran = $status === 'sudah_diambil'
            ? 'ambil_sendiri'
            : 'antar';

        $berat = $status === 'menunggu_penjemputan'
            ? null
            : random_int(1, 1000) / 100;

        $hargaPerKg = $dataLayanan->harga_per_kg;

        $totalHarga = $berat !== null
            ? (int) round($berat * $hargaPerKg)
            : null;

        $alamat = $alamatContoh[array_rand($alamatContoh)];

        $nomorWhatsapp = '08' . random_int(100000000, 999999999);

        $kodePesanan = 'DMY-' .
            $tanggalPesanan->format('ymd') . '-' .
            Str::upper(Str::random(6));

        $riwayat = $this->buatRiwayat(
            $status,
            $tanggalPesanan,
            $sekarang
        );

        $tanggalUpdate = collect($riwayat)->last()['created_at'];

        $orderId = DB::table('orders')->insertGetId([
            'user_id' => $dataPelanggan?->id,
            'nama_pelanggan' => $namaPelanggan,
            'service_id' => $dataLayanan->id,
            'kode_pesanan' => $kodePesanan,
            'alamat_jemput' => $alamat,
            'metode_pengantaran' => $metodePengantaran,
            'alamat_pengantaran' => $metodePengantaran === 'antar'
                ? $alamat
                : null,
            'jadwal_jemput' => $tanggalPesanan
                ->copy()
                ->addHours(random_int(1, 4))
                ->toDateTimeString(),
            'no_whatsapp' => $nomorWhatsapp,
            'berat_kg' => $berat,
            'harga_per_kg' => $hargaPerKg,
            'total_harga' => $totalHarga,
            'status' => $status,
            'created_at' => $tanggalPesanan->toDateTimeString(),
            'updated_at' => $tanggalUpdate,
        ]);

        $dataRiwayat = [];

        foreach ($riwayat as $item) {
            $dataRiwayat[] = [
                'order_id' => $orderId,
                'status' => $item['status'],
                'keterangan' => $item['keterangan'],
                'created_at' => $item['created_at'],
                'updated_at' => $item['created_at'],
            ];
        }

        DB::table('order_status_histories')->insert($dataRiwayat);
    }

    /**
     * Menghasilkan tanggal acak dalam rentang tertentu.
     */
    private function tanggalAcak(
        Carbon $mulai,
        Carbon $selesai
    ): Carbon {
        return Carbon::createFromTimestamp(
            random_int($mulai->timestamp, $selesai->timestamp),
            $mulai->timezone
        );
    }

    /**
     * Membuat urutan riwayat sesuai status akhir pesanan.
     */
    private function buatRiwayat(
        string $statusAkhir,
        Carbon $tanggalPesanan,
        Carbon $sekarang
    ): array {
        $alurStatus = [
            'menunggu_penjemputan' => [
                'menunggu_penjemputan',
            ],
            'sedang_diproses' => [
                'menunggu_penjemputan',
                'sedang_diproses',
            ],
            'selesai' => [
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
            ],
            'siap_diantar' => [
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
                'siap_diantar',
            ],
            'sudah_diantar' => [
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
                'siap_diantar',
                'sudah_diantar',
            ],
            'sudah_diambil' => [
                'menunggu_penjemputan',
                'sedang_diproses',
                'selesai',
                'sudah_diambil',
            ],
        ];

        $keterangan = [
            'menunggu_penjemputan' =>
                'Pesanan berhasil dibuat dan menunggu penjemputan.',
            'sedang_diproses' =>
                'Pakaian telah ditimbang dan mulai diproses.',
            'selesai' =>
                'Pesanan laundry telah selesai diproses.',
            'siap_diantar' =>
                'Pesanan laundry telah selesai dan siap diantarkan.',
            'sudah_diantar' =>
                'Pesanan laundry telah berhasil diantarkan kepada pelanggan.',
            'sudah_diambil' =>
                'Pelanggan telah mengambil pakaian di tempat laundry.',
        ];

        $hasil = [];
        $menitTambahan = 0;

        foreach ($alurStatus[$statusAkhir] as $index => $status) {
            if ($index > 0) {
                // Jeda riwayat 30 sampai 120 menit.
                $menitTambahan += random_int(30, 120);
            }

            $waktu = $tanggalPesanan
                ->copy()
                ->addMinutes($menitTambahan);

            // Jangan membuat riwayat dengan waktu di masa depan.
            if ($waktu->greaterThan($sekarang)) {
                $waktu = $sekarang->copy();
            }

            $hasil[] = [
                'status' => $status,
                'keterangan' => $keterangan[$status],
                'created_at' => $waktu->toDateTimeString(),
            ];
        }

        return $hasil;
    }
}
