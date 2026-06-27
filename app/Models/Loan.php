<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    public const DENDA_PER_HARI = 2000;
    public const DENDA_MAKSIMAL = 3000;

    protected $fillable = [
        'anggota_id',
        'tanggal_pinjam',
        'jam_pinjam',
        'tanggal_kembali',
        'tanggal_pengembalian',
        'jam_pengembalian',
        'denda',
        'status',
        'returned_by',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function Details()
    {
        return $this->hasMany(LoanDetail::class);
    }

    public function returnBook()
    {
        return $this->hasOne(ReturnBook::class, 'loan_id');
    }

    public function getDurasiPinjamHariAttribute(): int
    {
        if (!$this->tanggal_pinjam || !$this->tanggal_kembali) {
            return 0;
        }

        return Carbon::parse($this->tanggal_pinjam)->startOfDay()
            ->diffInDays(Carbon::parse($this->tanggal_kembali)->startOfDay());
    }

    public function getTerlambatHariAttribute(): int
    {
        if (!$this->tanggal_kembali) {
            return 0;
        }

        $batas = Carbon::parse($this->tanggal_kembali)->startOfDay();
        $tanggalPembanding = $this->status === 'dikembalikan' && $this->tanggal_pengembalian
            ? Carbon::parse($this->tanggal_pengembalian)->startOfDay()
            : today();

        return $tanggalPembanding->gt($batas) ? $tanggalPembanding->diffInDays($batas) : 0;
    }

    public function getDendaBerjalanAttribute(): int
    {
        if ($this->status === 'dikembalikan') {
            return (int) ($this->denda ?? min($this->terlambat_hari * self::DENDA_PER_HARI, self::DENDA_MAKSIMAL));
        }

        return min($this->terlambat_hari * self::DENDA_PER_HARI, self::DENDA_MAKSIMAL);
    }

    public function getStatusKeterlambatanAttribute(): string
    {
        return $this->terlambat_hari > 0 ? 'terlambat' : 'tepat_waktu';
    }
}
