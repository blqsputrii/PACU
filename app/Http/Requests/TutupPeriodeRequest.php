<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TutupPeriodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bulan' => [
                'required',
                'integer',
                'between:1,12',

                Rule::unique('penutupan_periode', 'bulan')->where('tahun', $this->tahun),
            ],
            'tahun' => 'required|integer|min:2020|max:'.now()->year,
            'catatan' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'bulan.required' => 'Bulan wajib dipilih.',
            'bulan.between' => 'Bulan tidak valid.',
            'bulan.unique' => 'Periode ini sudah pernah ditutup.',
            'tahun.required' => 'Tahun wajib dipilih.',
            'tahun.max' => 'Tahun tidak boleh melebihi tahun ini.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $periode = now()->setDate((int) $this->tahun, (int) $this->bulan, 1)->startOfMonth();

            if ($periode->gt(now()->startOfMonth())) {
                $validator->errors()->add('bulan', 'Periode di masa depan belum bisa ditutup');
            }
        });
    }
}
