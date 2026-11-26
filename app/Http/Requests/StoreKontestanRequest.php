<?php

namespace App\Http\Requests;

use App\Enums\KategoriKontestan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKontestanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nomor_peserta' => ['required', 'string', 'max:10', 'unique:kontestans,nomor_peserta'],
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', Rule::in(KategoriKontestan::values())],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'asal_instansi' => ['required', 'string', 'max:150'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'prestasi' => ['nullable', 'string'],
            'deskripsi' => ['required', 'string'],
        ];
    }
}
