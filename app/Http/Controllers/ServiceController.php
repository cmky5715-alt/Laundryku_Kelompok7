<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    /**
     * Aturan validasi untuk tambah dan edit layanan.
     */
    private function rules(?Service $service = null): array
    {
        return [
            'nama_layanan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('services', 'nama_layanan')
                    ->ignore($service?->id),
            ],
            'harga_per_kg' => [
                'required',
                'integer',
                'min:1',
                'max:10000000',
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    /**
     * AJAX: pencarian layanan berdasarkan nama atau deskripsi.
     */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $services = Service::query()
            ->where(function ($query) use ($q) {
                $query->where('nama_layanan', 'like', '%' . $q . '%')
                    ->orWhere('deskripsi', 'like', '%' . $q . '%');
            })
            ->orderBy('nama_layanan')
            ->limit(20)
            ->get();

        return response()->json($services);
    }

    /**
     * AJAX: memeriksa ketersediaan nama layanan.
     */
    public function cekNama(Request $request)
    {
        $nama = trim((string) $request->query('nama_layanan', ''));
        $abaikanId = $request->query('abaikan');

        $dipakai = Service::query()
            ->where('nama_layanan', $nama)
            ->when($abaikanId, function ($query, $id) {
                $query->where('id', '!=', $id);
            })
            ->exists();

        return response()->json([
            'tersedia' => ! $dipakai,
        ]);
    }

    /**
     * Menampilkan daftar layanan.
     */
    
    public function index()
    {
        return inertia('Services/Index', [
            'services' => Service::query()
                ->orderBy('nama_layanan')
                ->paginate(10)
                ->withQueryString(),

            'statistik' => [
                'total' => Service::count(),
                'aktif' => Service::where('is_active', true)->count(),
                'tidak_aktif' => Service::where('is_active', false)->count(),
            ],
        ]);
    }


    /**
     * Menampilkan form tambah layanan.
     */
    public function create()
    {
        return inertia('Services/Create');
    }

    /**
     * Menyimpan layanan baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Service::create([
            'nama_layanan' => trim($data['nama_layanan']),
            'harga_per_kg' => (int) $data['harga_per_kg'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_active' => (bool) $data['is_active'],
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan laundry berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit layanan.
     */
    public function edit(Service $service)
    {
        return inertia('Services/Edit', [
            'service' => $service,
        ]);
    }

    /**
     * Memperbarui layanan.
     */
    public function update(Request $request, Service $service)
    {
        $data = $request->validate($this->rules($service));

        $service->update([
            'nama_layanan' => trim($data['nama_layanan']),
            'harga_per_kg' => (int) $data['harga_per_kg'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'is_active' => (bool) $data['is_active'],
        ]);

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan laundry berhasil diperbarui.');
    }

    /**
     * Menghapus layanan.
     */
    public function destroy(Service $service)
    {
        // Layanan yang sudah digunakan dalam pesanan tidak boleh dihapus.
        if ($service->orders()->exists()) {
            return back()->with(
                'error',
                'Layanan tidak dapat dihapus karena sudah digunakan dalam pesanan.'
            );
        }

        $service->delete();

        return redirect()
            ->route('services.index')
            ->with('success', 'Layanan laundry berhasil dihapus.');
    }
}
