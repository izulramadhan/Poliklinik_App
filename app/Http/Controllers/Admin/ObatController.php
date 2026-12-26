<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\MedicineStock;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function index(): View
    {
        return view('admin.obat.index', [
            'obats' => Obat::withCount('detailPeriksas')->addSelect(['has_stock_movements' => DB::table('mutasi_stok_obat')->selectRaw('1')->whereColumn('id_obat', 'obat.id')->limit(1)])->orderBy('nama_obat')->paginate(10),
            'totalStock' => Obat::sum('stok'),
            'outOfStock' => Obat::where('stok', 0)->count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.obat.create', ['obat' => new Obat]);
    }

    public function store(Request $request, MedicineStock $stock): RedirectResponse
    {
        $data = $this->validatedData($request);
        DB::transaction(function () use ($request, $data, $stock): void {
            $initialStock = (int) $data['stok_awal'];
            unset($data['stok_awal']);
            $obat = Obat::create($data);
            if ($initialStock > 0) {
                $stock->recordMovement($obat->id, $initialStock, true, $request->user()->id, 'Stok awal obat baru');
            }
        });

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat): View
    {
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat): RedirectResponse
    {
        $obat->update($this->validatedData($request));

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat): RedirectResponse
    {
        DB::transaction(function () use ($obat): void {
            $record = Obat::lockForUpdate()->findOrFail($obat->id);
            if ($record->stok > 0 || DB::table('mutasi_stok_obat')->where('id_obat', $record->id)->exists()) {
                throw ValidationException::withMessages(['obat' => 'Obat yang memiliki stok atau riwayat mutasi tidak dapat dihapus.']);
            }
            if ($record->detailPeriksas()->exists()) {
                throw ValidationException::withMessages(['obat' => 'Obat sudah digunakan pada riwayat pemeriksaan dan tidak dapat dihapus.']);
            }
            $record->delete();
        });

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }

    /** @return array{nama_obat: string, kemasan?: ?string, harga: int|string, stok_awal?: int|string} */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_obat' => ['required', 'string', 'max:255'],
            'kemasan' => ['nullable', 'string', 'max:35'],
            'stok_awal' => $request->routeIs('obat.store') ? ['required', 'integer', 'min:0', 'max:2147483647'] : ['exclude'],
            'harga' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'kemasan.max' => 'Kemasan maksimal 35 karakter.',
            'stok_awal.required' => 'Stok awal wajib diisi.',
            'stok_awal.integer' => 'Stok awal harus berupa bilangan bulat.',
            'stok_awal.min' => 'Stok awal tidak boleh negatif.',
            'stok_awal.max' => 'Stok awal maksimal 2147483647 unit.',
            'harga.min' => 'Harga obat tidak boleh negatif.',
        ]);
    }
}
