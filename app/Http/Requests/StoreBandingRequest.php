<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBandingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alasan' => 'required|string|min:10|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'alasan.required' => 'Alasan banding wajib diisi',
            'alasan.min' => 'Alasan banding minimal 10 karakter',
            'alasan.max' => 'Alasan banding maksimal 500 karakter',
        ];
    }
}
