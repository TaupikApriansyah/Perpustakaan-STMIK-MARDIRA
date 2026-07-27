<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BukuRequest extends FormRequest
{
    public function rules(): array
    {
        $bookId = $this->route('id') ?? $this->route('buku');

        return [
            'induk' => 'required|string|max:20|unique:books,induk,' . $bookId,
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'nim' => 'nullable|string|max:30',
            'program_studi' => 'nullable|string|max:150',
            'penerbit' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1900|max:' . date('Y'),
            'tgl_masuk' => 'required|date',
            'category_id' => 'required|exists:categories,id',
            'jumlah_eksemplar' => 'required|integer|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih. Tambahkan kategori buku terlebih dahulu jika daftar kategori masih kosong.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'nim.max' => 'NIM penulis maksimal 30 karakter.',
            'program_studi.max' => 'Program studi maksimal 150 karakter.',
            'cover_image.image' => 'File cover buku harus berupa gambar.',
            'cover_image.mimes' => 'Format cover buku harus JPG, JPEG, PNG, atau WEBP.',
        ];
    }
}
