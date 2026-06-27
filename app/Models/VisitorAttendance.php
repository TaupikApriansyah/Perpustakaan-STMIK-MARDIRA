<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorAttendance extends Model
{
    protected $table = 'visitor_attendances';

    protected $fillable = [
        'anggota_id',
        'nim',
        'nama',
        'program_studi',
        'foto_verifikasi',
        'metode_verifikasi',
        'status_verifikasi',
        'waktu_absen',
        'keterangan',
    ];

    protected $casts = [
        'waktu_absen' => 'datetime',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'anggota_id');
    }
}
