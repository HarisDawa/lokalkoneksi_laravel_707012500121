<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lokasi_alamat' => ['sometimes', 'required', 'string', 'max:200'],
            'keterangan' => ['sometimes', 'required', 'string'],
            'estimasi_tarif' => ['sometimes', 'nullable', 'integer', 'min:10000'],
            'status' => ['sometimes', 'in:Menunggu Konfirmasi,Mitra Menuju Lokasi,Selesai'],
            'remove_foto' => ['sometimes', 'boolean'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:5120'],
        ];
    }
}
