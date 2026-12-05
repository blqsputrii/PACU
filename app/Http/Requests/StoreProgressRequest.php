<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProgressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tanggal_prospek' => 'required|date|before_or_equal:today',
            'id_kategori' => 'required|exists:property_categories,id_kategori',
            'domisili' => 'required|string|max:100',
            'nama_agen' => 'required|string|min:3|max:100',
            'no_telp_agen' => ['required', 'regex:/^[0-9]{9,20}$/'],
            'no_telp_kantor' => ['required', 'regex:/^[0-9]{9,20}$/'],
            'is_merespon' => 'required_without_all:is_survey,is_deal',
            'bukti' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_prospek.required' => 'Tanggal wajib diisi.',
            'tanggal_prospek.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
            'id_kategori.required' => 'Kategori agen wajib dipilih.',
            'domisili.required' => 'Domisili wajib diisi.',
            'nama_agen.required' => 'Nama agen wajib diisi.',
            'nama_agen.min' => 'Nama agen minimal 3 karakter.',
            'no_telp_agen.required' => 'Nomor telepon agen wajib diisi.',
            'no_telp_agen.regex' => 'Nomor telepon agen hanya angka.',
            'no_telp_kantor.required' => 'Nomor telepon kantor wajib diisi.',
            'no_telp_kantor.regex' => 'Nomor telepon kantor hanya angka.',
            'is_merespon.required_without_all' => 'Centang minimal satu poin aktivitas.',
            'bukti.required' => 'Bukti pendukung wajib diunggah.',
            'bukti.image' => 'Bukti harus berupa gambar.',
            'bukti.mimes' => 'Bukti harus berformat jpg, jpeg, atau png.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ];
    }
}
