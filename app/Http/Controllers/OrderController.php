<?php

namespace App\Http\Controllers;

use App\Models\LokasiUsaha;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Service;
use App\Services\FonnteService;
use App\Services\OngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Daftar pesanan pelanggan.
    public function customerIndex()
    {
        $orders = Order::with([
                'service',
                'payment',
            ])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return inertia('Orders/Index', [
            'orders' => $orders,
        ]);
    }

    // Form membuat pesanan pelanggan.
    public function create()
    {
        return inertia('Orders/Create', [
            'lokasiUsaha' => LokasiUsaha::first(),
            'mapsKey' => config('services.geoapify.browser_key'),
            'services' => Service::where('is_active', true)
                ->orderBy('nama_layanan')
                ->get(),
        ]);
    }

    // Menyimpan pesanan pelanggan.
    public function store(Request $request, OngkirService $ongkirService)
    {
        $data = $request->validate([
            'service_id' => [
                'required',
                'integer',
                'exists:services,id',
            ],
            'jemput_latitude' => ['nullable', 'required_with:jemput_longitude', 'numeric', 'between:-90,90'],
            'jemput_longitude' => ['nullable', 'required_with:jemput_latitude', 'numeric', 'between:-180,180'],
            'antar_latitude' => ['nullable', 'required_with:antar_longitude', 'numeric', 'between:-90,90'],
            'antar_longitude' => ['nullable', 'required_with:antar_latitude', 'numeric', 'between:-180,180'],
            'alamat_jemput' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'jadwal_jemput' => [
                'nullable',
                'date',
                'after:now',
            ],
            'no_whatsapp' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+]+$/',
            ],
            'metode_pengantaran' => [
                'required',
                Rule::in(['antar', 'ambil_sendiri']),
            ],
            'alamat_pengantaran' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'alamat_jemput.required_with' => 'Alamat penjemputan wajib diisi.',
            'jemput_latitude.required_with' => 'Pilih titik penjemputan pada peta.',
            'antar_latitude.required_if' => 'Pilih titik pengantaran pada peta.',
            'service_id.required' => 'Silakan pilih layanan laundry.',
            'service_id.integer' => 'Layanan yang dipilih tidak valid.',
            'service_id.exists' => 'Layanan laundry tidak ditemukan.',
            'alamat_jemput.string' => 'Alamat penjemputan harus berupa teks.',
            'alamat_jemput.max' => 'Alamat penjemputan maksimal 2000 karakter.',
            'jadwal_jemput.date' => 'Format jadwal penjemputan tidak valid.',
            'jadwal_jemput.after' => 'Jadwal penjemputan harus setelah waktu sekarang.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka dan tanda +.',
            'metode_pengantaran.required' => 'Silakan pilih metode pengantaran.',
            'metode_pengantaran.in' => 'Metode pengantaran tidak valid.',
            'alamat_pengantaran.required_if' => 'Alamat pengantaran wajib diisi jika memilih layanan antar.',
            'alamat_pengantaran.max' => 'Alamat pengantaran maksimal 2000 karakter.',
        ]);

        // Dihitung ulang di server; angka biaya dari browser tidak pernah dipakai.
        $ongkir = $ongkirService->hitung($data);

        DB::transaction(function () use ($data, $ongkir) {
            $service = Service::where('is_active', true)
                ->lockForUpdate()
                ->find($data['service_id']);

            if (! $service) {
                throw ValidationException::withMessages([
                    'service_id' => 'Layanan tidak tersedia. Silakan pilih layanan lain.',
                ]);
            }

            do {
                $kode = 'LD-' . now()->format('ymd')
                    . '-' . strtoupper(Str::random(6));
            } while (Order::where('kode_pesanan', $kode)->exists());

            $metodePengantaran = $data['metode_pengantaran'];

            $order = Order::create([
                ...$ongkir,
                'jemput_latitude' => $data['jemput_latitude'] ?? null,
                'jemput_longitude' => $data['jemput_longitude'] ?? null,
                'antar_latitude' => $metodePengantaran === 'antar' ? ($data['antar_latitude'] ?? null) : null,
                'antar_longitude' => $metodePengantaran === 'antar' ? ($data['antar_longitude'] ?? null) : null,
                // Pesanan tetap terhubung dengan akun pelanggan.
                'user_id' => auth()->id(),

                // Nama otomatis diambil dari akun yang sedang login.
                'nama_pelanggan' => auth()->user()->name,

                'service_id' => $service->id,
                'kode_pesanan' => $kode,
                'alamat_jemput' => $data['alamat_jemput'] ?? null,
                'jadwal_jemput' => $data['jadwal_jemput'] ?? null,
                'no_whatsapp' => $data['no_whatsapp'],
                'metode_pengantaran' => $metodePengantaran,
                'alamat_pengantaran' => $metodePengantaran === 'antar'
                    ? ($data['alamat_pengantaran'] ?? null)
                    : null,
                'berat_kg' => null,
                'harga_per_kg' => $service->harga_per_kg,
                'total_harga' => null,
                'status' => 'menunggu_penjemputan',
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'menunggu_penjemputan',
                'keterangan' => 'Pesanan berhasil dibuat dan menunggu penjemputan.',
            ]);
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Pesanan laundry berhasil dibuat.');
    }

    // Detail pesanan pelanggan.
    public function customerShow(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        $order->load([
            'service',
            'payment.histories',
            'statusHistories' => fn ($query) => $query->oldest(),
        ]);

        return inertia('Orders/Show', [
            'order' => $order,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PESANAN DARI ADMIN
    |--------------------------------------------------------------------------
    */

    // Menampilkan formulir tambah pesanan dari admin.
    public function adminCreate()
    {
        return inertia('Admin/Orders/Create', [
            'lokasiUsaha' => LokasiUsaha::first(),
            'mapsKey' => config('services.geoapify.browser_key'),
            'services' => Service::where('is_active', true)
                ->orderBy('nama_layanan')
                ->get(),
        ]);
    }

    // Menyimpan pesanan admin atas nama pelanggan.
    public function adminStore(Request $request, OngkirService $ongkirService)
    {
        $data = $request->validate([
            'nama_pelanggan' => [
                'required',
                'string',
                'max:255',
            ],
            'service_id' => [
                'required',
                'integer',
                'exists:services,id',
            ],
            'jemput_latitude' => ['nullable', 'required_with:jemput_longitude', 'numeric', 'between:-90,90'],
            'jemput_longitude' => ['nullable', 'required_with:jemput_latitude', 'numeric', 'between:-180,180'],
            'antar_latitude' => ['nullable', 'required_with:antar_longitude', 'numeric', 'between:-90,90'],
            'antar_longitude' => ['nullable', 'required_with:antar_latitude', 'numeric', 'between:-180,180'],
            'alamat_jemput' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'jadwal_jemput' => [
                'nullable',
                'date',
                'after:now',
            ],
            'no_whatsapp' => [
                'required',
                'string',
                'max:20',
                'regex:/^[0-9+]+$/',
            ],
            'metode_pengantaran' => [
                'required',
                Rule::in(['antar', 'ambil_sendiri']),
            ],
            'alamat_pengantaran' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ], [
            'antar_latitude.required_if' => 'Pilih titik pengantaran pada peta.',
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'nama_pelanggan.string' => 'Nama pelanggan harus berupa teks.',
            'nama_pelanggan.max' => 'Nama pelanggan maksimal 255 karakter.',
            'service_id.required' => 'Silakan pilih layanan laundry.',
            'service_id.integer' => 'Layanan yang dipilih tidak valid.',
            'service_id.exists' => 'Layanan laundry tidak ditemukan.',
            'alamat_jemput.string' => 'Alamat penjemputan harus berupa teks.',
            'alamat_jemput.max' => 'Alamat penjemputan maksimal 2000 karakter.',
            'jadwal_jemput.date' => 'Format jadwal penjemputan tidak valid.',
            'jadwal_jemput.after' => 'Jadwal penjemputan harus setelah waktu sekarang.',
            'no_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_whatsapp.max' => 'Nomor WhatsApp maksimal 20 karakter.',
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya boleh berisi angka dan tanda +.',
            'metode_pengantaran.required' => 'Silakan pilih metode pengantaran.',
            'metode_pengantaran.in' => 'Metode pengantaran tidak valid.',
            'alamat_pengantaran.required_if' => 'Alamat pengantaran wajib diisi jika memilih layanan antar.',
            'alamat_pengantaran.max' => 'Alamat pengantaran maksimal 2000 karakter.',
        ]);

        $ongkir = $ongkirService->hitung($data);

        $orderId = DB::transaction(function () use ($data, $ongkir) {
            // Pastikan layanan masih tersedia.
            $service = Service::where('is_active', true)
                ->lockForUpdate()
                ->find($data['service_id']);

            if (! $service) {
                throw ValidationException::withMessages([
                    'service_id' => 'Layanan tidak tersedia. Silakan pilih layanan lain.',
                ]);
            }

            // Membuat kode pesanan unik.
            do {
                $kode = 'LD-' . now()->format('ymd')
                    . '-' . strtoupper(Str::random(6));
            } while (Order::where('kode_pesanan', $kode)->exists());

            $metodePengantaran = $data['metode_pengantaran'];

            $order = Order::create([
                ...$ongkir,
                'jemput_latitude' => $data['jemput_latitude'] ?? null,
                'jemput_longitude' => $data['jemput_longitude'] ?? null,
                'antar_latitude' => $metodePengantaran === 'antar' ? ($data['antar_latitude'] ?? null) : null,
                'antar_longitude' => $metodePengantaran === 'antar' ? ($data['antar_longitude'] ?? null) : null,
                // Admin membuat pesanan untuk pelanggan tanpa akun.
                'user_id' => null,

                // Nama pelanggan dimasukkan langsung oleh admin.
                'nama_pelanggan' => trim($data['nama_pelanggan']),

                'service_id' => $service->id,
                'kode_pesanan' => $kode,
                'alamat_jemput' => $data['alamat_jemput'] ?? null,
                'jadwal_jemput' => $data['jadwal_jemput'] ?? null,
                'no_whatsapp' => $data['no_whatsapp'],
                'metode_pengantaran' => $metodePengantaran,
                'alamat_pengantaran' => $metodePengantaran === 'antar'
                    ? ($data['alamat_pengantaran'] ?? null)
                    : null,
                'berat_kg' => null,
                'harga_per_kg' => $service->harga_per_kg,
                'total_harga' => null,
                'status' => 'menunggu_penjemputan',
            ]);

            // Mencatat riwayat awal pesanan.
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'menunggu_penjemputan',
                'keterangan' => 'Pesanan dibuat oleh admin untuk pelanggan.',
            ]);

            return $order->id;
        });

        return redirect()
            ->route('admin.orders.show', $orderId)
            ->with('success', 'Pesanan pelanggan berhasil ditambahkan.');
    }

    // Daftar seluruh pesanan admin.
    public function adminIndex(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with([
                'user',
                'service',
                'payment',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('kode_pesanan', 'like', "%{$search}%")
                        ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                        ->orWhere('no_whatsapp', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return inertia('Admin/Orders/Index', [
            'orders' => $orders,
            'filters' => [
                'q' => $search,
            ],
        ]);
    }

    // Detail pesanan admin.
    public function adminShow(Order $order)
    {
        $order->load([
            'user',
            'service',
            'payment.histories',
            'statusHistories' => fn ($query) => $query->oldest(),
        ]);

        return inertia('Admin/Orders/Show', [
            'order' => $order,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PENIMBANGAN DAN NOTIFIKASI TAGIHAN
    |--------------------------------------------------------------------------
    */

    public function updateWeight(
        Request $request,
        Order $order,
        FonnteService $fonnte
    ) {
        $data = $request->validate([
            'berat_kg' => [
                'required',
                'numeric',
                'gt:0',
                'max:1000',
            ],
        ], [
            'berat_kg.required' => 'Berat pakaian wajib diisi.',
            'berat_kg.numeric' => 'Berat pakaian harus berupa angka.',
            'berat_kg.gt' => 'Berat pakaian harus lebih dari 0 kg.',
            'berat_kg.max' => 'Berat pakaian maksimal 1000 kg.',
        ]);

        $orderId = DB::transaction(function () use ($order, $data) {
            $lockedOrder = Order::lockForUpdate()
                ->findOrFail($order->id);

            if (! in_array($lockedOrder->status, [
                'menunggu_penjemputan',
                'sedang_diproses',
            ])) {
                throw ValidationException::withMessages([
                    'berat_kg' => 'Berat hanya dapat diubah sebelum proses laundry selesai.',
                ]);
            }

            $payment = $lockedOrder->payment()
                ->lockForUpdate()
                ->first();

            if ($payment && $payment->status === 'lunas') {
                throw ValidationException::withMessages([
                    'berat_kg' => 'Berat tidak dapat diubah karena pembayaran sudah lunas.',
                ]);
            }

            if ($payment && $payment->status === 'menunggu_verifikasi') {
                throw ValidationException::withMessages([
                    'berat_kg' => 'Bukti pembayaran sedang diverifikasi. Berat tidak dapat diubah.',
                ]);
            }

            $statusSebelumnya = $lockedOrder->status;
            $berat = round((float) $data['berat_kg'], 2);

            $total = (int) round(
                $berat * $lockedOrder->harga_per_kg
            ) + (int) $lockedOrder->total_ongkir; // biaya cuci + ongkir

            $statusBaru = 'sedang_diproses';

            $lockedOrder->update([
                'berat_kg' => $berat,
                'total_harga' => $total,
                'status' => $statusBaru,
            ]);

            if (! $payment) {
                $kodePembayaran = 'PAY-' . now()->format('ymd')
                    . '-' . strtoupper(Str::random(6));

                $lockedOrder->payment()->create([
                    'kode_pembayaran' => $kodePembayaran,
                    'jumlah_bayar' => $total,
                    'status' => 'belum_bayar',
                ]);
            } else {
                $payment->update([
                    'jumlah_bayar' => $total,
                ]);
            }

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'status' => $statusBaru,
                'keterangan' => $statusSebelumnya === $statusBaru
                    ? 'Berat pakaian dan total harga diperbarui oleh admin.'
                    : 'Pakaian telah ditimbang dan mulai diproses.',
            ]);

            return $lockedOrder->id;
        });

        $pesanan = Order::with([
            'user',
            'service',
        ])->findOrFail($orderId);

        $terkirim = $fonnte->notifikasiTagihan($pesanan);

        if ($terkirim) {
            return back()->with(
                'success',
                'Berat dan total harga berhasil disimpan. Notifikasi tagihan berhasil dikirim ke WhatsApp pelanggan.'
            );
        }

        return back()->with(
            'warning',
            'Berat dan total harga berhasil disimpan, tetapi notifikasi WhatsApp gagal dikirim. Periksa konfigurasi Fonnte dan log Laravel.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PERUBAHAN STATUS DAN NOTIFIKASI
    |--------------------------------------------------------------------------
    */

    public function updateStatus(
        Request $request,
        Order $order,
        FonnteService $fonnte
    ) {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'selesai',
                    'siap_diantar',
                    'sudah_diantar',
                    'sudah_diambil',
                ]),
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        DB::transaction(function () use ($order, $data) {
            $lockedOrder = Order::lockForUpdate()
                ->findOrFail($order->id);

            $alur = [
                'menunggu_penjemputan' => 'sedang_diproses',
                'sedang_diproses' => 'selesai',
            ];

            if ($lockedOrder->metode_pengantaran === 'ambil_sendiri') {
                $alur['selesai'] = 'sudah_diambil';
            } else {
                $alur['selesai'] = 'siap_diantar';
                $alur['siap_diantar'] = 'sudah_diantar';
            }

            $statusBerikutnya = $alur[$lockedOrder->status] ?? null;

            if ($data['status'] !== $statusBerikutnya) {
                throw ValidationException::withMessages([
                    'status' => 'Status harus diperbarui sesuai urutan proses pesanan.',
                ]);
            }

            if (! $lockedOrder->berat_kg || ! $lockedOrder->total_harga) {
                throw ValidationException::withMessages([
                    'status' => 'Masukkan berat pakaian terlebih dahulu.',
                ]);
            }

            if (
                $data['status'] === 'siap_diantar'
                && (
                    $lockedOrder->metode_pengantaran !== 'antar'
                    || blank($lockedOrder->alamat_pengantaran)
                )
            ) {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan tidak dapat diantarkan karena alamat pengantaran belum tersedia.',
                ]);
            }

            $lockedOrder->update([
                'status' => $data['status'],
            ]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'status' => $data['status'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);
        });

        if ($data['status'] === 'siap_diantar') {
            $pesanan = Order::with([
                'user',
                'service',
            ])->findOrFail($order->id);

            $terkirim = $fonnte->notifikasiSiapDiantar($pesanan);

            if ($terkirim) {
                return back()->with(
                    'success',
                    'Status berhasil diperbarui. Notifikasi pesanan siap diantar berhasil dikirim ke WhatsApp pelanggan.'
                );
            }

            return back()->with(
                'warning',
                'Status berhasil diperbarui, tetapi notifikasi WhatsApp gagal dikirim. Periksa konfigurasi Fonnte dan log Laravel.'
            );
        }

        return back()->with(
            'success',
            'Status pesanan berhasil diperbarui.'
        );
    }
}
