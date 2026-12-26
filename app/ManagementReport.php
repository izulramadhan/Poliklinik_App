<?php

namespace App;

use App\Models\Obat;
use App\Models\Poli;
use App\Models\User;

class ManagementReport
{
    /**
     * @param  list<string>  $headings
     * @param  list<list<int|string|null>>  $rows
     */
    public function __construct(public string $title, public array $headings, public array $rows) {}

    public static function forResource(string $resource): self
    {
        return match ($resource) {
            'polis' => new self('Data Poli', ['ID', 'Nama Poli', 'Keterangan', 'Jumlah Dokter'],
                Poli::withCount('dokters')->orderBy('nama_poli')->orderBy('id')->get()
                    ->map(fn (Poli $poli): array => [$poli->id, $poli->nama_poli, $poli->keterangan, $poli->dokters_count])->all()),
            'dokter' => new self('Data Dokter', ['ID', 'Nama Dokter', 'Email', 'Nomor HP', 'NIK', 'Alamat', 'Poli'],
                User::where('role', 'dokter')->with('poli')->orderBy('nama')->orderBy('id')->get()
                    ->map(fn (User $user): array => [$user->id, $user->nama, $user->email, $user->no_hp, $user->no_ktp, $user->alamat, $user->poli?->nama_poli])->all()),
            'pasien' => new self('Data Pasien', ['ID', 'Nomor Rekam Medis', 'Nama Pasien', 'Email', 'Nomor HP', 'NIK', 'Alamat'],
                User::where('role', 'pasien')->orderBy('nama')->orderBy('id')->get()
                    ->map(fn (User $user): array => [$user->id, $user->no_rm, $user->nama, $user->email, $user->no_hp, $user->no_ktp, $user->alamat])->all()),
            'obat' => new self('Data Obat', ['ID', 'Nama Obat', 'Kemasan', 'Harga (Rp)', 'Stok'],
                Obat::orderBy('nama_obat')->orderBy('id')->get()
                    ->map(fn (Obat $obat): array => [$obat->id, $obat->nama_obat, $obat->kemasan, $obat->harga, $obat->stok])->all()),
            default => abort(404),
        };
    }
}
