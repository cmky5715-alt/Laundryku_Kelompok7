<?php

use App\Models\User;
use App\Services\DailyIncomeReportService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// =====================================
// PERINTAH LAPORAN PENDAPATAN HARIAN
// =====================================

Artisan::command('laporan:harian', function (
    DailyIncomeReportService $report
) {
    // Cari akun admin yang memiliki nomor WhatsApp.
    $admin = User::where('role', 'admin')
        ->whereNotNull('no_hp')
        ->where('no_hp', '!=', '')
        ->orderBy('id')
        ->first();

    if (!$admin) {
        $this->error(
            'Gagal: akun admin dengan nomor WhatsApp tidak ditemukan.'
        );

        Log::warning(
            'Laporan harian gagal: nomor WhatsApp admin tidak ditemukan.'
        );

        return self::FAILURE;
    }

    $this->info('Mengirim laporan ke WhatsApp admin...');

    $berhasil = $report->kirim(
        nomorTujuan: $admin->no_hp
    );

    if (!$berhasil) {
        $this->error('Laporan harian gagal dikirim.');

        Log::warning(
            'Pengiriman laporan harian melalui scheduler gagal.',
            [
                'admin_id' => $admin->id,
            ]
        );

        return self::FAILURE;
    }

    $this->info('Laporan harian berhasil dikirim.');

    Log::info('Laporan harian berhasil dikirim.', [
        'admin_id' => $admin->id,
        'nomor' => $admin->no_hp,
    ]);

    return self::SUCCESS;
})->purpose('Mengirim laporan pendapatan harian ke WhatsApp admin');

// =====================================
// JADWAL OTOMATIS SETIAP HARI
// =====================================

Schedule::command('laporan:harian')
    ->dailyAt('21:00')
    ->timezone('Asia/Jakarta')
    ->name('laporan-pendapatan-harian')
    ->withoutOverlapping();
