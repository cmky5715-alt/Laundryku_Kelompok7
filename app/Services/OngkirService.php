<?php

namespace App\Services;

use App\Models\LokasiUsaha;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class OngkirService
{
    /**
     * Satu-satunya tempat ongkir dihitung (pratinjau dan simpan pesanan).
     * Aturan: jarak dibulatkan 1 desimal, biaya = jarak x tarif.
     */
    public function hitung(array $data): array
    {
        $usaha = LokasiUsaha::first();

        $adaJemput = isset($data['jemput_latitude'], $data['jemput_longitude']);
        $antar = $data['metode_pengantaran'] === 'antar'
            && isset($data['antar_latitude'], $data['antar_longitude']);

        if (! $usaha && ($adaJemput || $antar)) {
            $this->gagal('jemput_latitude', 'Lokasi usaha belum diatur. Silakan hubungi admin.');
        }

        $tarif = (int) config('services.geoapify.tarif_per_km');
        // Titik boleh kosong; bagian tanpa titik tidak dikenai ongkir.
        $jarakJemput = $adaJemput
            ? $this->jarak($usaha, $data['jemput_latitude'], $data['jemput_longitude'], 'jemput_latitude')
            : null;

        $jarakAntar = $antar
            ? $this->jarak($usaha, $data['antar_latitude'], $data['antar_longitude'], 'antar_latitude')
            : null;

        $ongkirJemput = (int) round(($jarakJemput ?? 0) * $tarif);
        $ongkirAntar = (int) round(($jarakAntar ?? 0) * $tarif);

        return [
            'jarak_jemput_km' => $jarakJemput,
            'jarak_antar_km' => $jarakAntar,
            'tarif_per_km' => $tarif,
            'ongkir_jemput' => $ongkirJemput,
            'ongkir_antar' => $ongkirAntar,
            'total_ongkir' => $ongkirJemput + $ongkirAntar,
        ];
    }

    private function jarak(LokasiUsaha $usaha, $lat, $lng, string $field): float
    {
        $mode = config('services.geoapify.travel_mode');
        $key = 'rute:' . md5("{$usaha->latitude},{$usaha->longitude},{$lat},{$lng},{$mode}");

        // Cache 30 menit agar angka pratinjau sama dengan angka yang disimpan.
        $meter = Cache::remember($key, now()->addMinutes(30), function () use ($usaha, $lat, $lng, $mode, $field) {
            try {
                $response = Http::timeout(15)->get('https://api.geoapify.com/v1/routing', [
                    'waypoints' => "{$usaha->latitude},{$usaha->longitude}|{$lat},{$lng}",
                    'mode' => $mode,
                    'apiKey' => config('services.geoapify.server_key'),
                ]);
            } catch (Throwable $e) {
                // Pesan error bisa memuat URL berisi API key, jadi tidak ikut dicatat.
                Log::error('Layanan rute tidak dapat dihubungi.', ['jenis' => get_class($e)]);
                $this->gagal($field, 'Layanan peta sedang tidak dapat dihubungi. Coba lagi.');
            }

            if ($response->failed()) {
                Log::error('Layanan rute gagal.', ['status' => $response->status(), 'response' => $response->body()]);
                $this->gagal($field, 'Jarak belum bisa dihitung. Pilih titik dekat jalan atau coba lagi.');
            }

            $jarak = $response->json('features.0.properties.distance');

            if ($jarak === null) {
                $this->gagal($field, 'Tidak ada rute jalan ke titik ini. Pilih titik lain.');
            }

            return (int) round($jarak);
        });

        $km = round($meter / 1000, 1);

        if ($km > (float) config('services.geoapify.maks_km')) {
            $this->gagal($field, "Lokasi di luar jangkauan layanan ({$km} km).");
        }

        return $km;
    }

    private function gagal(string $field, string $pesan): never
    {
        throw ValidationException::withMessages([$field => $pesan]);
    }
}
