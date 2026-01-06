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
            'contractor_id' => 'required|exists:contractors,id',
            // Validasi Foto: Wajib, tipe gambar, max 2MB
            'photo' => 'required|image|mimes:jpg,png,jpeg|max:2048', 
            
            // Field nullable lainnya sesuai skema
            'birth_date' => 'nullable|date',
            'join_date' => 'nullable|date',
            'address' => 'nullable|string',
            'district' => 'nullable|string',
            'regency' => 'nullable|string',
            'province' => 'nullable|string',
            'status' => 'required|in:Aktif,Non-Aktif',
        ];
    }
    
    public function messages()
    {
        return [
            'nik.unique' => 'NIK sudah terdaftar di sistem.',
            'no_id.unique' => 'No ID/Badge sudah digunakan.',
            'photo.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}