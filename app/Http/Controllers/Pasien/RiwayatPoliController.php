<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatPoliController extends Controller
{
    public function index(Request $request): View
    {
        $registrations = $request->user()->daftarPolis();

        return view('pasien.riwayat-poli.index', [
            'pendaftarans' => (clone $registrations)
                ->with('jadwalPeriksa.dokter.poli')->withExists('periksas')
                ->orderByDesc('created_at')->orderByDesc('id')->paginate(10),
            'total' => (clone $registrations)->count(),
            'waiting' => (clone $registrations)->whereDoesntHave('periksas')->count(),
            'completed' => (clone $registrations)->whereHas('periksas')->count(),
        ]);
    }

    public function show(Request $request, int $id): View
    {
        $pendaftaran = $request->user()->daftarPolis()
            ->with('jadwalPeriksa.dokter.poli')->whereHas('periksas')->findOrFail($id);
        $periksa = $pendaftaran->periksas()->with('detailPeriksas.obat')
            ->orderByDesc('tgl_periksa')->orderByDesc('id')->firstOrFail();

        return view('pasien.riwayat-poli.show', compact('pendaftaran', 'periksa'));
    }
}
