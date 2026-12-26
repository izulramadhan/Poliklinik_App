<?php

namespace App;

use App\Models\Obat;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MedicineStock
{
    public function recordMovement(int $medicineId, int $quantity, bool $isIncoming, int $userId, string $note, ?int $examinationId = null): void
    {
        DB::transaction(function () use ($medicineId, $quantity, $isIncoming, $userId, $note, $examinationId): void {
            $medicine = Obat::lockForUpdate()->findOrFail($medicineId);
            $previousStock = $medicine->stok;
            $newStock = $previousStock + ($isIncoming ? $quantity : -$quantity);

            if ($quantity < 1 || $quantity > 2147483647) {
                throw ValidationException::withMessages(['jumlah' => 'Jumlah harus antara 1 dan 2147483647 unit.']);
            }

            if ($newStock < 0) {
                throw ValidationException::withMessages(['jumlah' => 'Stok '.$medicine->nama_obat.' tidak mencukupi. Tersedia '.$previousStock.' unit.']);
            }

            if ($newStock > 2147483647) {
                throw ValidationException::withMessages(['jumlah' => 'Stok akhir tidak boleh melebihi 2147483647 unit.']);
            }

            $medicine->stok = $newStock;
            $medicine->save();
            DB::table('mutasi_stok_obat')->insert([
                'id_obat' => $medicine->id,
                'id_user' => $userId,
                'id_periksa' => $examinationId,
                'jenis' => $isIncoming ? 'masuk' : 'keluar',
                'jumlah' => $quantity,
                'stok_sebelum' => $previousStock,
                'stok_sesudah' => $newStock,
                'keterangan' => $note,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
    }
}
