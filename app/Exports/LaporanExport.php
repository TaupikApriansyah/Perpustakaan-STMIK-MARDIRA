<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Book::with('category')->get()->map(function ($book) {
            return [
                'id' => $book->id,
                'induk' => $book->induk,
                'judul' => $book->judul,
                'penulis' => $book->penulis,
                'penerbit' => $book->penerbit,
                'kategori' => $book->category?->nama ?? 'Belum berkategori',
                'tahun' => $book->tahun,
                'jumlah_eksemplar' => $book->jumlah_eksemplar,
            ];
        });
    }

    public function headings(): array
    {
        return ["ID", "No Induk", "Judul", "Penulis", "Penerbit", "Kategori", "Tahun", "Jumlah Buku"];
    }
}
