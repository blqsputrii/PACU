<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AturanPoinRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $idSaatIni = $this->route('aturan_poin');
        return [
            'kunci_aktivitas' => [
                'required',
                'in:merespon,survey,deal',

                Rule::unique('point_rules', 'kunci_aktivitas')
                    ->where(function ($q) {
                        return $this->filled('id_kategori')
                            ? $q->where('id_kategori', $this->id_kategori)
                            : $q->whereNull('id_kategori');
                    })
                    ->ignore($idSaatIni, 'id_aturan'), ],
            'label_aktivitas' => 'required|string|max:100',
            'nilai_poin' => 'required|integer|min:0|max:10000',
            'id_kategori' => 'nullable|exists:property_categories,id_kategori',
        ];
    }

    public function messages(): array
    {
        return [
            'kunci_aktivitas.required' => 'Jenis aktivitas wajib dipilih',
            'kunci_aktivitas.in' => 'Jenis aktivitas tidak valid',
            'kunci_aktivitas.unique' => 'Aturan untuk aktivitas dan kategori ini sudah ada',
            'label_aktivitas.required' => 'Nama aturan wajib diisi',
            'nilai_poin.required' => 'Nilai poin wajib diisi',
            'nilai_poin.integer' => 'Nilai poin harus berupa angka bulat',
            'nilai_poin.min' => 'Nilai poin tidak boleh negatif',
            'nilai_poin.max' => 'Nilai poin maksimal 10000',
            'id_kategori.exists' => 'Kategori tidak ditemukan',
        ];
    }
}
