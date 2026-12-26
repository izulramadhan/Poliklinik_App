<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\MedicineStock;
use App\Models\DaftarPoli;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PeriksaPasienController extends Controller
{
    private const BIAYA_JASA = 150000;

    public function index(Request $request): View
    {
        $query = DaftarPoli::whereHas('jadwalPeriksa', fn (Builder $query) => $query->where('id_dokter', $request->user()->id));

        return view('dokter.periksa-pasien.index', [
            'daftarPasien' => (clone $query)->with(['pasien', 'jadwalPeriksa', 'periksas'])
                ->orderBy('no_antrian')->orderBy('id')->paginate(10),
            'totalPasien' => (clone $query)->count(),
            'menunggu' => (clone $query)->whereDoesntHave('periksas')->count(),
            'selesai' => (clone $query)->whereHas('periksas')->count(),
        ]);
    }

    public function create(Request $request, int $id): View|RedirectResponse
    {
        $pendaftaran = DaftarPoli::with(['pasien', 'jadwalPeriksa.dokter.poli', 'periksas'])
            ->whereHas('jadwalPeriksa', fn (Builder $query) => $query->where('id_dokter', $request->user()->id))
            ->findOrFail($id);

        if ($pendaftaran->periksas->isNotEmpty()) {
            return redirect()->route('riwayat-pasien.show', $pendaftaran->periksas->first()->id);
        }

        return view('dokter.periksa-pasien.create', [
            'pendaftaran' => $pendaftaran,
            'obats' => Obat::orderBy('nama_obat')->get(),
            'biayaJasa' => self::BIAYA_JASA,
        ]);
    }

    public function store(Request $request, MedicineStock $stock): RedirectResponse
    {
        $data = $request->validate([
            'id_daftar_poli' => ['required', 'integer'],
            'obat_json' => ['required', 'json'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);
        $selectedMedicines = json_decode($data['obat_json'], true);
        if (is_array($selectedMedicines) && array_is_list($selectedMedicines)) {
            $selectedMedicines = array_map(fn (mixed $medicine): mixed => is_int($medicine) ? ['id' => $medicine, 'jumlah' => 1] : $medicine, $selectedMedicines);
        }
        $pilihan = Validator::make(['obat' => $selectedMedicines], [
            'obat' => ['required', 'array', 'list', 'min:1'],
            'obat.*.id' => ['required', 'integer', 'distinct', 'exists:obat,id'],
            'obat.*.jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ], [
            'obat.required' => 'Pilih sedikitnya satu obat.',
            'obat.*.id.distinct' => 'Obat yang sama cukup ditambahkan satu kali.',
            'obat.*.id.exists' => 'Obat yang dipilih tidak tersedia.',
            'obat.*.jumlah.required' => 'Jumlah setiap obat wajib diisi.',
            'obat.*.jumlah.integer' => 'Jumlah obat harus berupa bilangan bulat.',
            'obat.*.jumlah.min' => 'Jumlah obat minimal 1 unit.',
            'obat.*.jumlah.max' => 'Jumlah obat maksimal 2147483647 unit.',
        ])->validate();

        DB::transaction(function () use ($request, $data, $pilihan, $stock): void {
            $pendaftaran = DaftarPoli::whereHas('jadwalPeriksa', fn (Builder $query) => $query->where('id_dokter', $request->user()->id))
                ->lockForUpdate()->findOrFail($data['id_daftar_poli']);

            if ($pendaftaran->periksas()->exists()) {
                throw ValidationException::withMessages(['id_daftar_poli' => 'Pasien ini sudah diperiksa.']);
            }

            $quantities = collect($pilihan['obat'])->keyBy('id');
            $obats = Obat::whereIn('id', $quantities->keys())->orderBy('id')->lockForUpdate()->get();
            if ($obats->count() !== $quantities->count()) {
                throw ValidationException::withMessages(['obat_json' => 'Salah satu obat sudah tidak tersedia. Pilih ulang obat.']);
            }
            foreach ($obats as $obat) {
                if ($obat->stok < (int) $quantities[$obat->id]['jumlah']) {
                    throw ValidationException::withMessages(['obat_json' => 'Stok '.$obat->nama_obat.' tidak mencukupi. Tersedia '.$obat->stok.' unit.']);
                }
            }
            $totalCost = self::BIAYA_JASA + $obats->sum(fn (Obat $obat): int => $obat->harga * (int) $quantities[$obat->id]['jumlah']);
            if ($totalCost > 2147483647) {
                throw ValidationException::withMessages(['obat_json' => 'Total biaya pemeriksaan melebihi batas yang didukung.']);
            }
            $periksa = Periksa::create([
                'id_daftar_poli' => $pendaftaran->id,
                'tgl_periksa' => now(),
                'catatan' => $data['catatan'] ?? null,
                'biaya_periksa' => $totalCost,
            ]);
            foreach ($obats as $obat) {
                $quantity = (int) $quantities[$obat->id]['jumlah'];
                $periksa->detailPeriksas()->create(['id_obat' => $obat->id, 'jumlah' => $quantity]);
                $stock->recordMovement($obat->id, $quantity, false, $request->user()->id, 'Resep pemeriksaan #'.$periksa->id, $periksa->id);
            }
        });

        return redirect()->route('periksa-pasien.index')->with('success', 'Hasil pemeriksaan dan resep obat berhasil disimpan.');
    }
}
