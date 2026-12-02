<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:15',
            'plat_nomor' => 'required|string|max:20|unique:customers,plat_nomor',
            'merk_motor' => 'required|string|max:100',
            'status' => 'required|in:aktif,nonaktif',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'plat_nomor.required' => 'Plat nomor wajib diisi.',
            'plat_nomor.unique' => 'Plat nomor kendaraan sudah terdaftar.',
            'merk_motor.required' => 'Merk/tipe motor wajib diisi.',
            'status.required' => 'Status pelanggan wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ];
    }
}