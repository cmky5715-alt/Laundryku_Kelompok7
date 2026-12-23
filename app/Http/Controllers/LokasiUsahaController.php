<?php

namespace App\Http\Controllers;

use App\Models\LokasiUsaha;
use Illuminate\Http\Request;

class LokasiUsahaController extends Controller
{
    public function edit()
    {
        return inertia('Admin/Lokasi/Edit', [
            'lokasi' => LokasiUsaha::first(),
            'mapsKey' => config('services.geoapify.browser_key'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'alamat' => ['required', 'string', 'max:2000'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ], [
            'alamat.required' => 'Alamat usaha wajib diisi.',
            'latitude.required' => 'Pilih titik lokasi usaha pada peta.',
        ]);

        $lokasi = LokasiUsaha::first() ?? new LokasiUsaha();
        $lokasi->fill($data)->save();

        return back()->with('success', 'Lokasi usaha berhasil disimpan.');
    }
}
