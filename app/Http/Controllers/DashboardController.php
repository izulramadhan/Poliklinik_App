<?php

namespace App\Http\Controllers;

use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('dashboard', [
            'cards' => [
                ['label' => 'Poli', 'value' => Poli::count(), 'icon' => 'clinic', 'route' => 'polis.index'],
                ['label' => 'Dokter', 'value' => User::where('role', 'dokter')->count(), 'icon' => 'doctor', 'route' => 'dokter.index'],
                ['label' => 'Pasien', 'value' => User::where('role', 'pasien')->count(), 'icon' => 'patients', 'route' => 'pasien.index'],
                ['label' => 'Obat', 'value' => Obat::count(), 'icon' => 'medicine', 'route' => 'obat.index'],
            ],
            'items' => Obat::where('stok', 0)->orderBy('nama_obat')->orderBy('id')->limit(5)->get(),
        ]);
    }

    public function dokter(Request $request): View
    {
        $registrations = DaftarPoli::whereHas('jadwalPeriksa', fn (Builder $query): Builder => $query->where('id_dokter', $request->user()->id));
        $waiting = (clone $registrations)->whereDoesntHave('periksas');

        return view('dashboard', [
            'cards' => [
                ['label' => 'Jadwal Periksa', 'value' => JadwalPeriksa::where('id_dokter', $request->user()->id)->count(), 'icon' => 'schedule', 'route' => 'jadwal-periksa.index'],
                ['label' => 'Menunggu', 'value' => (clone $waiting)->count(), 'icon' => 'examination', 'route' => 'periksa-pasien.index'],
                ['label' => 'Selesai', 'value' => (clone $registrations)->whereHas('periksas')->count(), 'icon' => 'history', 'route' => 'riwayat-pasien.index'],
            ],
            'items' => $waiting->with(['pasien', 'jadwalPeriksa'])->orderBy('no_antrian')->orderBy('id')->limit(5)->get(),
        ]);
    }

    public function pasien(Request $request): View
    {
        $registrations = $request->user()->daftarPolis();

        return view('dashboard', [
            'cards' => [
                ['label' => 'Pendaftaran', 'value' => (clone $registrations)->count(), 'icon' => 'registration', 'route' => 'pasien.riwayat-poli.index'],
                ['label' => 'Menunggu', 'value' => (clone $registrations)->whereDoesntHave('periksas')->count(), 'icon' => 'schedule', 'route' => 'pasien.riwayat-poli.index'],
                ['label' => 'Selesai', 'value' => (clone $registrations)->whereHas('periksas')->count(), 'icon' => 'history', 'route' => 'pasien.riwayat-poli.index'],
            ],
            'items' => $registrations->with(['jadwalPeriksa.dokter.poli', 'periksas'])->orderByDesc('id')->limit(5)->get(),
        ]);
    }
}
