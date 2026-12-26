<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKategoriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kategori' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'tingkat_prioritas' => ['nullable', 'in:Rendah,Sedang,Tinggi,Kritis'],
            'tarif_mulai' => ['nullable', 'integer', 'min:5000'],
        ];
    }
}
