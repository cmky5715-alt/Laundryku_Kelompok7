<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class FonnteService
{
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

    public function notifikasiLaporanHarian(
        string $nomor,
        string $pesan
    ): bool {
        return $this->kirim($nomor, $pesan);
    }

    public function notifikasiPesananSelesai($order): bool
    {
        $nama = $order->nama_pelanggan
            ?: ($order->user->name ?? 'Pelanggan');

        $berat = number_format(
            (float) $order->berat_kg,
            2,
            ',',
            '.'
        );

        $hargaPerKg = number_format(
            (float) $order->harga_per_kg,
            0,
            ',',
            '.'
        );

        $ongkir = number_format(
            (float) ($order->total_ongkir ?? 0),
            0,
            ',',
            '.'
        );

        $total = number_format(
            (float) $order->total_harga,
            0,
            ',',
            '.'
        );

        $pesan =
            "*LAUNDRYKU - PESANAN SELESAI*\n\n" .
            "Halo {$nama},\n\n" .
            "Pesanan laundry Anda sudah selesai diproses.\n\n" .
            "*RINCIAN TAGIHAN*\n" .
            "Kode Pesanan: {$order->kode_pesanan}\n" .
            "Layanan: {$order->service->nama_layanan}\n" .
            "Berat: {$berat} kg\n" .
            "Harga per Kg: Rp{$hargaPerKg}\n" .
            "Ongkos Kirim: Rp{$ongkir}\n" .
            "--------------------------\n" .
            "*TOTAL TAGIHAN: Rp{$total}*\n\n" .
            "Silakan buka aplikasi LaundryKu untuk melakukan pembayaran jika belum lunas.\n\n" .
            "Terima kasih telah menggunakan layanan LaundryKu.";

        return $this->kirim($order->no_whatsapp, $pesan);
    }

    public function notifikasiSudahDiantar($order): bool
    {
        $nama = $order->nama_pelanggan
            ?: ($order->user->name ?? 'Pelanggan');

        $berat = number_format(
            (float) $order->berat_kg,
            2,
            ',',
            '.'
        );

        $total = number_format(
            (float) $order->total_harga,
            0,
            ',',
            '.'
        );

        $pesan =
            "*LAUNDRYKU - PESANAN SUDAH DIANTAR*\n\n" .
            "Halo {$nama},\n\n" .
            "Pesanan laundry Anda telah berhasil diantarkan dan diserahkan.\n\n" .
            "*DETAIL PESANAN*\n" .
            "Kode Pesanan: {$order->kode_pesanan}\n" .
            "Layanan: {$order->service->nama_layanan}\n" .
            "Berat: {$berat} kg\n" .
            "Total Biaya: Rp{$total}\n\n" .
            "Terima kasih telah menggunakan layanan LaundryKu.\n" .
            "Kami tunggu pesanan Anda berikutnya.";

        return $this->kirim($order->no_whatsapp, $pesan);
    }
}
