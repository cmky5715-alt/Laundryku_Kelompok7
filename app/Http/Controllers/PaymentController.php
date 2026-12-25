<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Customer mengunggah bukti transfer.
     * Setiap unggahan dibuat sebagai riwayat baru.
     */
    public function uploadBukti(Request $request, Payment $payment)
    {
        abort_unless(
            $payment->order->user_id === $request->user()->id,
            403
        );

        if ($payment->status === 'lunas') {
            return back()->with('error', 'Pembayaran pesanan ini sudah lunas.');
        }

        if (! $payment->order->total_harga) {
            return back()->with('error', 'Total pembayaran belum tersedia.');
        }

        $request->validate([
            'bukti_pembayaran' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        DB::transaction(function () use ($request, $payment) {
            $data = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status === 'lunas') {
                abort(403, 'Pembayaran sudah lunas.');
            }

            if ($data->status === 'menunggu_verifikasi') {
                abort(403, 'Bukti pembayaran sedang menunggu verifikasi.');
            }

            $fileBaru = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');

            // Simpan percobaan transfer sebagai riwayat baru.
            $data->histories()->create([
                'bukti_pembayaran' => $fileBaru,
                'metode_pembayaran' => 'transfer',
                'jumlah_bayar' => $data->order->total_harga,
                'status' => 'menunggu_verifikasi',
                'catatan_admin' => null,
                'tanggal_pengajuan' => now(),
                'tanggal_verifikasi' => null,
            ]);

            // Perbarui status pembayaran utama.
            $data->update([
                'bukti_pembayaran' => $fileBaru,
                'metode_pembayaran' => 'transfer',
                'jumlah_bayar' => $data->order->total_harga,
                'status' => 'menunggu_verifikasi',
                'tanggal_bayar' => now(),
                'diverifikasi_pada' => null,
                'catatan_admin' => null,
            ]);
        });

        return back()->with(
            'success',
            'Bukti transfer berhasil diunggah dan menunggu verifikasi admin.'
        );
    }

    /**
     * Admin menyetujui pembayaran transfer.
     */
    public function tandaiLunas(Payment $payment)
    {
        $hasil = DB::transaction(function () use ($payment) {
            $data = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status === 'lunas') {
                return 'Pembayaran sudah lunas sebelumnya.';
            }

            if (
                $data->status !== 'menunggu_verifikasi'
                || $data->metode_pembayaran !== 'transfer'
                || ! $data->bukti_pembayaran
            ) {
                return 'Bukti transfer belum tersedia atau belum menunggu verifikasi.';
            }

            $history = $data->histories()
                ->where('status', 'menunggu_verifikasi')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $history) {
                return 'Riwayat bukti transfer yang menunggu verifikasi tidak ditemukan.';
            }

            $history->update([
                'status' => 'lunas',
                'tanggal_verifikasi' => now(),
                'catatan_admin' => null,
            ]);

            $data->update([
                'status' => 'lunas',
                'diverifikasi_pada' => now(),
                'catatan_admin' => null,
            ]);

            return null;
        });

        if ($hasil) {
            return back()->with('error', $hasil);
        }

        return back()->with(
            'success',
            'Pembayaran transfer berhasil diverifikasi dan dinyatakan lunas.'
        );
    }

    /**
     * Admin menolak bukti transfer.
     * File dan riwayat bukti tetap disimpan.
     */
    public function tolak(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'catatan_admin' => [
                'required',
                'string',
                'max:500',
            ],
        ]);

        $hasil = DB::transaction(function () use ($payment, $validated) {
            $data = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'menunggu_verifikasi') {
                return 'Hanya pembayaran yang menunggu verifikasi yang dapat ditolak.';
            }

            $history = $data->histories()
                ->where('status', 'menunggu_verifikasi')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $history) {
                return 'Riwayat bukti transfer tidak ditemukan.';
            }

            // Tandai riwayat sebagai ditolak, tanpa menghapus file.
            $history->update([
                'status' => 'ditolak',
                'catatan_admin' => $validated['catatan_admin'],
                'tanggal_verifikasi' => now(),
            ]);

            // Reset pembayaran utama agar customer dapat mengunggah ulang.
            $data->update([
                'status' => 'belum_bayar',
                'metode_pembayaran' => null,
                'bukti_pembayaran' => null,
                'tanggal_bayar' => null,
                'diverifikasi_pada' => null,
                'catatan_admin' => $validated['catatan_admin'],
            ]);

            return null;
        });

        if ($hasil) {
            return back()->with('error', $hasil);
        }

        return back()->with(
            'success',
            'Bukti pembayaran ditolak. Riwayat tetap tersimpan dan customer dapat mengunggah ulang bukti transfer.'
        );
    }

    /**
     * Admin mencatat pembayaran tunai.
     */
    public function pembayaranTunai(Payment $payment)
    {
        $hasil = DB::transaction(function () use ($payment) {
            $data = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status === 'lunas') {
                return 'Pembayaran sudah lunas sebelumnya.';
            }

            if ($data->order->total_harga === null) {
                return 'Total harga pesanan belum tersedia.';
            }

            if ($data->status === 'menunggu_verifikasi') {
                return 'Periksa bukti transfer terlebih dahulu.';
            }

            $waktu = now();

            // Pembayaran tunai juga disimpan sebagai riwayat.
            $data->histories()->create([
                'bukti_pembayaran' => null,
                'metode_pembayaran' => 'tunai',
                'jumlah_bayar' => $data->order->total_harga,
                'status' => 'lunas',
                'catatan_admin' => null,
                'tanggal_pengajuan' => $waktu,
                'tanggal_verifikasi' => $waktu,
            ]);

            $data->update([
                'jumlah_bayar' => $data->order->total_harga,
                'metode_pembayaran' => 'tunai',
                'status' => 'lunas',
                'tanggal_bayar' => $waktu,
                'diverifikasi_pada' => $waktu,
                'catatan_admin' => null,
                'bukti_pembayaran' => null,
            ]);

            return null;
        });

        if ($hasil) {
            return back()->with('error', $hasil);
        }

        return back()->with(
            'success',
            'Pembayaran tunai berhasil dicatat dan dinyatakan lunas.'
        );
    }

    /**
     * Menampilkan file bukti transfer dari riwayat pembayaran.
     * Hanya admin atau pemilik pesanan yang boleh melihat.
     */
    public function lihatBukti(PaymentHistory $history)
    {
        $user = auth()->user();
        $order = Payment::findOrFail($history->payment_id)->order;

        abort_unless($user->role === 'admin' || $order->user_id === $user->id, 403);

        $disk = Storage::disk('public');

        abort_unless(
            $history->bukti_pembayaran && $disk->exists($history->bukti_pembayaran),
            404,
            'File bukti transfer tidak ditemukan.'
        );

        return response()->file($disk->path($history->bukti_pembayaran));
    }
}
