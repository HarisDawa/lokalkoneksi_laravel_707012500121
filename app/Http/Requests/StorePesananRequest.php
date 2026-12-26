<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori_id' => ['required', 'integer', 'exists:kategori_jasa,id'],
            'nama_pemesan' => ['required', 'string', 'max:150'],
            'lokasi_alamat' => ['required', 'string', 'max:200'],
            'keterangan' => ['required', 'string'],
            'estimasi_tarif' => ['nullable', 'integer', 'min:10000'],
            'foto' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,webp,pdf', 'max:5120'],
        ];
    }
}
