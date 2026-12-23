<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LokasiUsahaController;
use App\Http\Controllers\OngkirController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// =====================================
// HALAMAN AWAL
// =====================================
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// =====================================
// SEMUA HALAMAN HARUS LOGIN
// =====================================
Route::middleware(['auth'])->group(function () {

    // =====================================
    // DASHBOARD
    // =====================================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // =====================================
    // PROFILE
    // =====================================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // =====================================
    // KHUSUS ADMIN
    // =====================================
    Route::middleware(['role:admin'])->group(function () {

        // PENCARIAN LAYANAN
        Route::get('/services/search', [ServiceController::class, 'search'])
            ->name('services.search');

        // CEK NAMA LAYANAN
        Route::get('/services/cek-nama', [ServiceController::class, 'cekNama'])
            ->name('services.cek-nama');

        // CRUD LAYANAN
        Route::resource('services', ServiceController::class);

        // =====================================
        // MANAJEMEN ADMIN
        // =====================================
        Route::prefix('admin')->name('admin.')->group(function () {

            // =====================================
            // LOKASI USAHA
            // =====================================
            Route::get('/lokasi', [LokasiUsahaController::class, 'edit'])
                ->name('lokasi.edit');

            Route::put('/lokasi', [LokasiUsahaController::class, 'update'])
                ->name('lokasi.update');

            // =====================================
            // MANAJEMEN PESANAN
            // =====================================

            // Daftar pesanan
            Route::get('/orders', [OrderController::class, 'adminIndex'])
                ->name('orders.index');

            // Halaman tambah pesanan
            Route::get('/orders/create', [OrderController::class, 'adminCreate'])
                ->name('orders.create');

            // Pratinjau ongkir pesanan admin
            Route::post('/orders/ongkir', OngkirController::class)
                ->middleware('throttle:30,1')
                ->name('orders.ongkir');

            // Menyimpan pesanan dari admin
            Route::post('/orders', [OrderController::class, 'adminStore'])
                ->name('orders.store');

            // Detail pesanan
            Route::get('/orders/{order}', [OrderController::class, 'adminShow'])
                ->name('orders.show');

            // Update berat pesanan
            Route::put('/orders/{order}/weight', [OrderController::class, 'updateWeight'])
                ->name('orders.weight');

            // Update status pesanan
            Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('orders.status');

            // =====================================
            // PEMBAYARAN ADMIN
            // =====================================

            // Tandai pembayaran lunas
            Route::patch('/payments/{payment}/lunas', [PaymentController::class, 'tandaiLunas'])
                ->name('payments.lunas');

            // Tolak pembayaran
            Route::patch('/payments/{payment}/tolak', [PaymentController::class, 'tolak'])
                ->name('payments.tolak');

            // Pembayaran tunai
            Route::patch('/payments/{payment}/tunai', [PaymentController::class, 'pembayaranTunai'])
                ->name('payments.tunai');

            // =====================================
            // LAPORAN PENDAPATAN WHATSAPP
            // =====================================
            Route::post('/laporan/kirim-whatsapp', [
                DashboardController::class,
                'sendDailyReport',
            ])->name('reports.send-whatsapp');

        });
    });

    // =====================================
    // KHUSUS CUSTOMER
    // =====================================
    Route::middleware(['role:customer'])->group(function () {

        // Daftar pesanan customer
        Route::get('/pesanan', [OrderController::class, 'customerIndex'])
            ->name('orders.index');

        // Halaman buat pesanan
        Route::get('/pesanan/buat', [OrderController::class, 'create'])
            ->name('orders.create');

        // Pratinjau ongkir customer
        Route::post('/pesanan/ongkir', OngkirController::class)
            ->middleware('throttle:30,1')
            ->name('orders.ongkir');

        // Menyimpan pesanan customer
        Route::post('/pesanan', [OrderController::class, 'store'])
            ->name('orders.store');

        // Detail pesanan customer
        Route::get('/pesanan/{order}', [OrderController::class, 'customerShow'])
            ->name('orders.show');

        // Upload bukti pembayaran
        Route::post('/pembayaran/{payment}/bukti', [PaymentController::class, 'uploadBukti'])
            ->name('payments.bukti');

    });

});

// =====================================
// AUTENTIKASI LARAVEL BREEZE
// =====================================
require __DIR__.'/auth.php';
