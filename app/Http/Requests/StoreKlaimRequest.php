<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKlaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jumlah_poin' => 'required|integer|min:1|max:1000000',
            'keterangan' => 'required|string|min:3|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah_poin.required' => 'Jumlah poin wajib diisi.',
            'jumlah_poin.integer' => 'Jumlah poin harus berupa angka bulat.',
            'jumlah_poin.min' => 'Jumlah poin minimal 1.',
            'keterangan.required' => 'Reward yang diminta wajib diisi.',
            'keterangan.min' => 'Keterangan minimal 3 karakter.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ];
    }
}
