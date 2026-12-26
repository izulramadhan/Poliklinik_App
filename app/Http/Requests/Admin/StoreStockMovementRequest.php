<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::in(['masuk', 'keluar'])],
            'jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'keterangan' => ['required', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'jenis.in' => 'Pilih jenis transaksi masuk atau keluar.',
            'jumlah.integer' => 'Jumlah harus berupa bilangan bulat.',
            'jumlah.min' => 'Jumlah minimal 1 unit.',
            'jumlah.max' => 'Jumlah maksimal 2147483647 unit.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['jenis' => 'Jenis transaksi', 'jumlah' => 'Jumlah', 'keterangan' => 'Keterangan'];
    }
}
