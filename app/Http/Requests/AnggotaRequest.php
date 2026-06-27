<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnggotaRequest extends FormRequest
{
    public function rules(): array
    {
        $id = $this->route('id') ?? $this->route('anggota');

        return [
            'nama' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:50', Rule::unique('anggotas', 'nim')->ignore($id)],
            'kelas' => ['required', 'string', 'max:100'],
            'nomor_ktm' => ['nullable', 'string', 'max:100', Rule::unique('anggotas', 'nomor_ktm')->ignore($id)],
            'kode_ktm' => ['nullable', 'string', 'max:150', Rule::unique('anggotas', 'kode_ktm')->ignore($id)],
            'program_studi' => ['required', 'string', 'max:150'],
            'fakultas' => ['nullable', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_telp' => ['nullable', 'string', 'max:20'],
            'status_mahasiswa' => ['nullable', 'in:aktif,nonaktif'],
        ];
    }
}
