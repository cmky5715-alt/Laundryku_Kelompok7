<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use App\Services\DailyIncomeReportService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // =====================================
        // DASHBOARD PELANGGAN
        // =====================================
        if ($user->role === 'customer') {
            $pesanan = Order::where('user_id', $user->id);

            $statistik = [
                'total_pesanan' => (clone $pesanan)->count(),

                'pesanan_aktif' => (clone $pesanan)
                    ->whereIn('status', [
                        'menunggu_penjemputan',
                        'sedang_diproses',
                        'selesai',
                        'siap_diantar',
                    ])
                    ->count(),

                'pesanan_selesai' => (clone $pesanan)
                    ->whereIn('status', [
                        'sudah_diantar',
                        'sudah_diambil',
                    ])
                    ->count(),
            ];

            $pesananTerbaru = Order::with('service')
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            $pesananAktif = Order::with('service')
                ->where('user_id', $user->id)
                ->whereIn('status', [
                    'menunggu_penjemputan',
                    'sedang_diproses',
                    'selesai',
                    'siap_diantar',
                ])
                ->latest()
                ->first();

            $layanan = Service::latest()
                ->take(6)
                ->get();

            return inertia('Dashboard', [
                'role' => 'customer',
                'namaPelanggan' => $user->name,
                'statistik' => $statistik,
                'pesananTerbaru' => $pesananTerbaru,
                'pesananAktif' => $pesananAktif,
                'layanan' => $layanan,
            ]);
        }

        // =====================================
        // DASHBOARD ADMIN
        // =====================================

        $statistik = [
            'total_pesanan' => Order::count(),

            'sedang_diproses' => Order::where(
                'status',
                'sedang_diproses'
            )->count(),

            'pesanan_selesai' => Order::whereIn('status', [
                'selesai',
                'siap_diantar',
                'sudah_diantar',
                'sudah_diambil',
            ])->count(),

            'total_pendapatan' => Order::whereIn('status', [
                'sudah_diantar',
                'sudah_diambil',
            ])->sum('total_harga'),

            'menunggu_penjemputan' => Order::where(
                'status',
                'menunggu_penjemputan'
            )->count(),

            'siap_diantar' => Order::where(
                'status',
                'siap_diantar'
            )->count(),

            'sudah_diantar' => Order::where(
                'status',
                'sudah_diantar'
            )->count(),

            'sudah_diambil' => Order::where(
                'status',
                'sudah_diambil'
            )->count(),

            'total_layanan' => Service::count(),
        ];

        // =====================================
        // GRAFIK PENDAPATAN
        // =====================================

        $periode = $request->query('periode', 'bulanan');

        if (!in_array($periode, ['mingguan', 'bulanan', 'tahunan'])) {
            $periode = 'bulanan';
        }

        $labels = [];
        $values = [];

        $statusPendapatan = [
            'sudah_diantar',
            'sudah_diambil',
        ];

        if ($periode === 'mingguan') {
            for ($i = 6; $i >= 0; $i--) {
                $tanggal = now()->startOfDay()->subDays($i);

                $labels[] = $tanggal->translatedFormat('D');

                $values[] = Order::whereIn('status', $statusPendapatan)
                    ->whereDate('created_at', $tanggal->toDateString())
                    ->sum('total_harga');
            }
        } elseif ($periode === 'tahunan') {
            for ($i = 4; $i >= 0; $i--) {
                $tahun = now()->year - $i;

                $labels[] = (string) $tahun;

                $values[] = Order::whereIn('status', $statusPendapatan)
                    ->whereYear('created_at', $tahun)
                    ->sum('total_harga');
            }
        } else {
            for ($i = 5; $i >= 0; $i--) {
                $bulan = now()->startOfMonth()->subMonths($i);

                $labels[] = $bulan->translatedFormat('M Y');

                $values[] = Order::whereIn('status', $statusPendapatan)
                    ->whereYear('created_at', $bulan->year)
                    ->whereMonth('created_at', $bulan->month)
                    ->sum('total_harga');
            }
        }

        // =====================================
        // PESANAN TERBARU
        // =====================================

        $pesananTerbaru = Order::with(['user', 'service'])
            ->latest()
            ->take(5)
            ->get();

        return inertia('Dashboard', [
            'role' => 'admin',
            'statistik' => $statistik,

            'grafik' => [
                'labels' => $labels,
                'values' => $values,
            ],

            'periode' => $periode,
            'pesananTerbaru' => $pesananTerbaru,
        ]);
    }

    // =====================================
    // KIRIM LAPORAN WHATSAPP MANUAL
    // =====================================

    public function sendDailyReport(
        Request $request,
        DailyIncomeReportService $report
    ) {
        $nomorAdmin = $request->user()->no_hp;

        if (!$nomorAdmin) {
            return back()->with(
                'error',
                'Nomor WhatsApp akun admin belum diisi.'
            );
        }

        $berhasil = $report->kirim(
            nomorTujuan: $nomorAdmin
        );

        if ($berhasil) {
            return back()->with(
                'success',
                'Laporan harian berhasil dikirim ke WhatsApp admin.'
            );
        }

        return back()->with(
            'error',
            'Laporan gagal dikirim. Periksa konfigurasi token Fonnte dan nomor WhatsApp admin.'
        );
    }
}
