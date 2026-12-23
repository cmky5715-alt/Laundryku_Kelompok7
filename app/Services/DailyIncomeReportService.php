<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Log;

class DailyIncomeReportService
{
    public function __construct(
        protected FonnteService $fonnte
    ) {}

    /**
     * Mengambil data laporan harian.
     */
    public function getData(?CarbonInterface $tanggal = null): array
    {
        $tanggal = $tanggal
            ? Carbon::parse($tanggal)->setTimezone('Asia/Jakarta')
            : Carbon::now('Asia/Jakarta');

        $mulai = $tanggal->copy()->startOfDay();
        $selesai = $tanggal->copy()->endOfDay();

        // Total pesanan berdasarkan tanggal pesanan dibuat.
        $totalPesanan = Order::whereBetween('created_at', [
            $mulai,
            $selesai,
        ])->count();

        // Pesanan yang berubah menjadi sudah_diantar
        // berdasarkan waktu riwayat status dibuat.
        $riwayatDiserahkan = OrderStatusHistory::with('order')
            ->where('status', 'sudah_diantar')
            ->whereBetween('created_at', [
                $mulai,
                $selesai,
            ])
            ->get()
            ->unique('order_id');

        $pesananDiserahkan = $riwayatDiserahkan
            ->pluck('order')
            ->filter();

        return [
            'tanggal' => $tanggal,
            'total_pesanan' => $totalPesanan,
            'jumlah_diserahkan' => $pesananDiserahkan->count(),
            'total_berat' => $pesananDiserahkan->sum(
                fn ($order) => (float) ($order->berat_kg ?? 0)
            ),
            'total_pendapatan' => $pesananDiserahkan->sum(
                fn ($order) => (int) ($order->total_harga ?? 0)
            ),
        ];
    }

    /**
     * Menyusun pesan laporan WhatsApp.
     */
    public function buatPesan(?CarbonInterface $tanggal = null): string
    {
        $data = $this->getData($tanggal);

        return
            "*LAPORAN PENDAPATAN HARIAN LAUNDRYKU*\n" .
            "================================\n\n" .

            "Tanggal: " . $data['tanggal']->format('d-m-Y') . "\n\n" .

            "*RINGKASAN PESANAN*\n" .
            "Total Pesanan: " .
            number_format($data['total_pesanan'], 0, ',', '.') .
            " pesanan\n" .

            "Pesanan Diserahkan: " .
            number_format($data['jumlah_diserahkan'], 0, ',', '.') .
            " pesanan\n\n" .

            "*RINGKASAN PENDAPATAN*\n" .
            "Total Berat: " .
            number_format($data['total_berat'], 2, ',', '.') .
            " kg\n" .

            "Total Pendapatan: *Rp" .
            number_format($data['total_pendapatan'], 0, ',', '.') .
            "*\n\n" .

            "================================\n" .
            "Laporan otomatis LaundryKu.\n" .
            "Terima kasih.";
    }

    /**
     * Mengirim laporan ke nomor WhatsApp admin.
     *
     * Nomor tujuan dapat diberikan secara langsung.
     * Jika kosong, gunakan nomor admin yang sedang login.
     */
    public function kirim(
        ?CarbonInterface $tanggal = null,
        ?string $nomorTujuan = null
    ): bool {
        $nomorTujuan = $nomorTujuan ?: auth()->user()?->no_hp;

        if (!$nomorTujuan) {
            Log::warning(
                'Pengiriman laporan gagal: nomor WhatsApp admin tidak ditemukan.'
            );

            return false;
        }

        $pesan = $this->buatPesan($tanggal);

        return $this->fonnte->notifikasiLaporanHarian(
            $nomorTujuan,
            $pesan
        );
    }
}
