<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStockMovementRequest;
use App\MedicineStock;
use App\Models\Obat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ObatStockController extends Controller
{
    public function index(Obat $obat): View
    {
        return view('admin.obat.stock', [
            'obat' => $obat,
            'mutations' => DB::table('mutasi_stok_obat')
                ->leftJoin('users', 'users.id', '=', 'mutasi_stok_obat.id_user')
                ->where('id_obat', $obat->id)
                ->select('mutasi_stok_obat.*', 'users.nama as nama_petugas')
                ->orderByDesc('mutasi_stok_obat.id')->paginate(15),
        ]);
    }

    public function store(StoreStockMovementRequest $request, Obat $obat, MedicineStock $stock): RedirectResponse
    {
        $data = $request->validated();
        $stock->recordMovement($obat->id, (int) $data['jumlah'], $data['jenis'] === 'masuk', $request->user()->id, $data['keterangan']);

        return redirect()->route('obat.stock.index', $obat)->with('success', 'Stok obat '.$data['jenis'].' berhasil dicatat.');
    }
}
