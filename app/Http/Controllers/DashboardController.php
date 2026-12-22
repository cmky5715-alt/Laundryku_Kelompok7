<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // =====================================
        // DASHBOARD CUSTOMER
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
                    ->where('status', 'sudah_diantar')
                    ->count(),
            ];

            $pesananTerbaru = Order::with('service')
                ->where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            return inertia('Dashboard', [
                'role' => 'customer',
                'statistik' => $statistik,
                'pesananTerbaru' => $pesananTerbaru,
            ]);
        }

        // =====================================
        // DASHBOARD ADMIN
        // =====================================

        $statistik = [
            'total_pesanan' => Order::count(),

            'menunggu_penjemputan' => Order::where(
                'status',
                'menunggu_penjemputan'
            )->count(),

            'sedang_diproses' => Order::where(
                'status',
                'sedang_diproses'
            )->count(),

            'pesanan_selesai' => Order::whereIn('status', [
                'selesai',
                'siap_diantar',
                'sudah_diantar',
            ])->count(),

            'total_layanan' => Service::count(),
        ];

        // Grafik jumlah pesanan enam bulan terakhir.
        $namaBulan = [
            'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];

        $labels = [];
        $values = [];

        for ($i = 5; $i >= 0; $i--) {

            $awal = now()
                ->startOfMonth()
                ->subMonths($i);

            $akhir = $awal->copy()->endOfMonth();

            $labels[] = $namaBulan[$awal->month - 1]
                . ' '
                . $awal->year;

            $values[] = Order::whereBetween('created_at', [
                $awal,
                $akhir,
            ])->count();
        }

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

            'pesananTerbaru' => $pesananTerbaru,
        ]);
    }
}
