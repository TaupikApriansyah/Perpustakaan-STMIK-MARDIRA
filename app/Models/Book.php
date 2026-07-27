<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'induk', 'judul', 'penulis', 'nim', 'program_studi', 'penerbit', 'tahun',
        'kategori', 'category_id', 'jumlah_eksemplar', 'tgl_masuk', 'cover_image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function getKategoriLabelAttribute(): string
    {
        return $this->category?->nama ?? $this->attributes['kategori'] ?? 'Belum berkategori';
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (!$this->cover_image) {
            return null;
        }

        if (str_starts_with($this->cover_image, 'uploads/')) {
            return asset($this->cover_image);
        }

        return asset('storage/' . $this->cover_image);
    }
}
