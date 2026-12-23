<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class FonnteService
{
    /**
     * Mengirim pesan WhatsApp melalui Fonnte.
     */
    public function kirim(string $nomor, string $pesan): bool
    {
        $token = config('services.fonnte.token');

        if (!$token) {
            Log::warning('Fonnte: token API belum diatur.');
            return false;
        }

        $nomor = trim($nomor);

        if (!$nomor) {
            Log::warning('Fonnte: nomor WhatsApp penerima kosong.');
            return false;
        }

        try {
            $response = Http::timeout(20)
                ->asForm()
                ->withHeaders([
                    'Authorization' => $token,
                ])
                ->post('https://api.fonnte.com/send', [
                    'target' => $nomor,
                    'message' => $pesan,
                    'countryCode' => '62',
                ]);

            $hasil = $response->json();

            if (
                !$response->successful() ||
                !is_array($hasil) ||
                !($hasil['status'] ?? false)
            ) {
                Log::warning('Fonnte gagal mengirim WhatsApp.', [
                    'nomor' => $nomor,
                    'response' => $hasil ?? $response->body(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::error(
                'Terjadi kesalahan saat mengirim WhatsApp Fonnte.',
                [
                    'nomor' => $nomor,
                    'error' => $e->getMessage(),
                ]
            );

            return false;
        }
    }

    /**
     * Mengirim laporan harian ke WhatsApp admin.
     */
    public function notifikasiLaporanHarian(
        string $nomor,
        string $pesan
    ): bool {
        return $this->kirim($nomor, $pesan);
    }

    /**
     * Notifikasi tagihan kepada pelanggan.
     */
    public function notifikasiTagihan($order): bool
    {
        $nama = $order->user->name ?? 'Pelanggan';

        $pesan =
            "*LAUNDRYKU - TAGIHAN PESANAN*\n\n" .
            "Halo {$nama}, pesanan laundry Anda sudah ditimbang.\n\n" .
            "Kode Pesanan: {$order->kode_pesanan}\n" .
            "Layanan: {$order->service->nama_layanan}\n" .
            "Berat: {$order->berat_kg} kg\n" .
            "Harga per Kg: Rp" .
            number_format($order->harga_per_kg, 0, ',', '.') . "\n" .
            "Ongkos Kirim: Rp" .
            number_format((int) ($order->total_ongkir ?? 0), 0, ',', '.') . "\n" .
            "Total Tagihan: *Rp" .
            number_format($order->total_harga, 0, ',', '.') . "*\n\n" .
            "Silakan buka aplikasi LaundryKu untuk melakukan pembayaran.\n\n" .
            "Terima kasih telah menggunakan layanan LaundryKu.";

        return $this->kirim($order->no_whatsapp, $pesan);
    }

    /**
     * Notifikasi pesanan siap diantar kepada pelanggan.
     */
    public function notifikasiSiapDiantar($order): bool
    {
        $nama = $order->user->name ?? 'Pelanggan';

        $pesan =
            "*LAUNDRYKU - PESANAN SIAP DIANTAR*\n\n" .
            "Halo {$nama}, kabar baik!\n\n" .
            "Pesanan laundry Anda sudah selesai diproses dan sekarang siap diantar.\n\n" .
            "Kode Pesanan: {$order->kode_pesanan}\n" .
            "Layanan: {$order->service->nama_layanan}\n" .
            "Berat: {$order->berat_kg} kg\n" .
            "Total Harga: *Rp" .
            number_format($order->total_harga, 0, ',', '.') . "\n\n" .
            "Mohon pastikan Anda dapat menerima pesanan di alamat pengantaran yang telah didaftarkan.\n\n" .
            "Terima kasih telah menggunakan layanan LaundryKu.";

        return $this->kirim($order->no_whatsapp, $pesan);
    }
}
