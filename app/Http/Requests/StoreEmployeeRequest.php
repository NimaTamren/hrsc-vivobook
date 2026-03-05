<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_id' => 'required|string|unique:employees,no_id',
            'nik' => 'required|string|unique:employees,nik',
            'name' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'position' => 'required|string',
            'department' => 'required|string',
            'office_location' => 'required|string',
            'contractor_id' => 'required|exists:contractors,id',
            'pic' => 'required|string',
            'group_leader' => 'required|string',

            // Validasi Foto: Wajib, tipe gambar, max 2MB
            'photo' => 'required|image|mimes:jpg,png,jpeg|max:2048',

            // Semua field sekarang REQUIRED (Wajib Isi)
            'birth_date' => 'required|date|before_or_equal:-18 years',
            'join_date' => 'required|date',
            'address' => 'required|string',

            // Validasi ID wilayah yang dikirim dari form
            'province_id' => 'required|numeric',
            'regency_id' => 'required|numeric',
            'district_id' => 'required|numeric',

            'status' => 'required|in:Aktif,Non-Aktif',
        ];
    }

    public function messages()
    {
        return [
            'nik.unique' => 'NIK sudah terdaftar di sistem.',
            'no_id.unique' => 'No ID/Badge sudah digunakan.',
            'photo.required' => 'Foto Wajah wajib diunggah.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
            'birth_date.before_or_equal' => 'Tenaga kerja harus berusia minimal 18 tahun.',
        ];
    }
}
