
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// Halaman awal
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Semua halaman harus login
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

        // CRUD LAYANAN (HANYA SATU KALI)
        Route::resource('services', ServiceController::class);


        // =====================================
        // MANAJEMEN PESANAN ADMIN
        // =====================================
        Route::prefix('admin')->name('admin.')->group(function () {

            // Daftar pesanan
            Route::get('/orders', [OrderController::class, 'adminIndex'])
                ->name('orders.index');

            // Halaman tambah pesanan oleh admin
            Route::get('/orders/create', [OrderController::class, 'adminCreate'])
                ->name('orders.create');

            // Proses menyimpan pesanan dari admin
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

            // Pembayaran
            Route::patch('/payments/{payment}/lunas', [PaymentController::class, 'tandaiLunas'])
                ->name('payments.lunas');

            Route::patch('/payments/{payment}/tolak', [PaymentController::class, 'tolak'])
                ->name('payments.tolak');

            Route::patch('/payments/{payment}/tunai', [PaymentController::class, 'pembayaranTunai'])
                ->name('payments.tunai');

        });

    });


    // =====================================
    // KHUSUS CUSTOMER
    // =====================================
    Route::middleware(['role:customer'])->group(function () {

        Route::get('/pesanan', [OrderController::class, 'customerIndex'])
            ->name('orders.index');

        Route::get('/pesanan/buat', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/pesanan', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/pesanan/{order}', [OrderController::class, 'customerShow'])
            ->name('orders.show');

        Route::post('/pembayaran/{payment}/bukti', [PaymentController::class, 'uploadBukti'])
            ->name('payments.bukti');
    });

});

// Autentikasi Laravel Breeze
require __DIR__.'/auth.php';
