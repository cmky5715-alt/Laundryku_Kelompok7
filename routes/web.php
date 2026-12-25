<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LokasiUsahaController;
use App\Http\Controllers\OngkirController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::middleware(['role:admin'])->group(function () {

        Route::get('/services/search', [ServiceController::class, 'search'])
            ->name('services.search');

        Route::get('/services/cek-nama', [ServiceController::class, 'cekNama'])
            ->name('services.cek-nama');

        Route::resource('services', ServiceController::class);

        Route::prefix('admin')->name('admin.')->group(function () {

            Route::get('/lokasi', [LokasiUsahaController::class, 'edit'])
                ->name('lokasi.edit');

            Route::put('/lokasi', [LokasiUsahaController::class, 'update'])
                ->name('lokasi.update');

            Route::get('/orders', [OrderController::class, 'adminIndex'])
                ->name('orders.index');

            Route::get('/orders/create', [OrderController::class, 'adminCreate'])
                ->name('orders.create');

            Route::post('/orders/ongkir', OngkirController::class)
                ->middleware('throttle:30,1')
                ->name('orders.ongkir');

            Route::post('/orders', [OrderController::class, 'adminStore'])
                ->name('orders.store');

            Route::get('/orders/{order}', [OrderController::class, 'adminShow'])
                ->name('orders.show');

            Route::put('/orders/{order}/weight', [OrderController::class, 'updateWeight'])
                ->name('orders.weight');

            Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])
                ->name('orders.status');

            Route::patch('/payments/{payment}/lunas', [PaymentController::class, 'tandaiLunas'])
                ->name('payments.lunas');

            Route::patch('/payments/{payment}/tolak', [PaymentController::class, 'tolak'])
                ->name('payments.tolak');

            Route::patch('/payments/{payment}/tunai', [PaymentController::class, 'pembayaranTunai'])
                ->name('payments.tunai');

            Route::post('/laporan/kirim-whatsapp', [
                DashboardController::class,
                'sendDailyReport',
            ])->name('reports.send-whatsapp');
        });
    });

    Route::middleware(['role:customer'])->group(function () {

        Route::get('/pesanan', [OrderController::class, 'customerIndex'])
            ->name('orders.index');

        Route::get('/pesanan/buat', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/pesanan/ongkir', OngkirController::class)
            ->middleware('throttle:30,1')
            ->name('orders.ongkir');

        Route::post('/pesanan', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/pesanan/{order}', [OrderController::class, 'customerShow'])
            ->name('orders.show');

        Route::post('/pembayaran/{payment}/bukti', [PaymentController::class, 'uploadBukti'])
            ->name('payments.bukti');
    });
});

require __DIR__.'/auth.php';

// Bukti transfer pada riwayat pembayaran (admin dan pemilik pesanan).
Route::get('/pembayaran/riwayat/{history}/bukti', [\App\Http\Controllers\PaymentController::class, 'lihatBukti'])
    ->middleware('auth')
    ->name('payments.histories.bukti');
