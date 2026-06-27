<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggotas';

    protected $fillable = [
        'nama',
        'nim',
        'kelas',
        'nomor_ktm',
        'kode_ktm',
        'program_studi',
        'fakultas',
        'alamat',
        'no_telp',
        'status_mahasiswa',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function visitorAttendances()
    {
        return $this->hasMany(VisitorAttendance::class, 'anggota_id');
    }
}
