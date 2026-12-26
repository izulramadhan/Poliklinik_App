<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, list<mixed>> */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user())],
            'no_hp' => ['nullable', 'string', 'regex:/^[0-9]{10,15}$/'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max' => ':attribute maksimal :max karakter.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'no_hp.regex' => 'Nomor HP harus terdiri dari 10 sampai 15 digit angka.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['nama' => 'Nama lengkap', 'email' => 'Email', 'no_hp' => 'Nomor HP', 'alamat' => 'Alamat'];
    }
}
