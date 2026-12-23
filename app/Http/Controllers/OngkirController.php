<?php

namespace App\Http\Controllers;

use App\Services\OngkirService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OngkirController extends Controller
{
    // Pratinjau ongkir sebelum pesanan dikonfirmasi.
    public function __invoke(Request $request, OngkirService $ongkir)
    {
        $data = $request->validate([
            'metode_pengantaran' => ['required', Rule::in(['antar', 'ambil_sendiri'])],
            'jemput_latitude' => ['nullable', 'required_with:jemput_longitude', 'numeric', 'between:-90,90'],
            'jemput_longitude' => ['nullable', 'required_with:jemput_latitude', 'numeric', 'between:-180,180'],
            'antar_latitude' => ['nullable', 'required_with:antar_longitude', 'numeric', 'between:-90,90'],
            'antar_longitude' => ['nullable', 'required_with:antar_latitude', 'numeric', 'between:-180,180'],
        ]);

        return response()->json($ongkir->hitung($data));
    }
}
