<?php

namespace App\Exports;

use App\Models\VisitorAttendance;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VisitorAttendanceExport implements FromCollection, WithHeadings
{
    public function __construct(private string $bulanInput, private ?string $search = null) {}

    public function collection()
    {
        $bulan = Carbon::parse($this->bulanInput . '-01');

        $query = VisitorAttendance::with('anggota')
            ->whereYear('waktu_absen', $bulan->year)
            ->whereMonth('waktu_absen', $bulan->month)
            ->latest('waktu_absen');

        if ($this->search) {
            $search = trim($this->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('program_studi', 'like', "%{$search}%")
                    ->orWhereHas('anggota', function ($m) use ($search) {
                        $m->where('kelas', 'like', "%{$search}%")
                          ->orWhere('nama', 'like', "%{$search}%")
                          ->orWhere('nim', 'like', "%{$search}%");
                    });
            });
        }

        $totals = VisitorAttendance::selectRaw('nim, COUNT(*) as total')
            ->whereNotNull('nim')
            ->groupBy('nim')
            ->pluck('total', 'nim');

        return $query->get()->map(function ($item, $index) use ($totals) {
            return [
                $index + 1,
                $item->nama,
                $item->nim,
                $item->anggota->kelas ?? '-',
                $item->program_studi ?: '-',
                optional($item->waktu_absen)->format('d/m/Y'),
                optional($item->waktu_absen)->format('H:i'),
                $totals[$item->nim] ?? 1,
                strtoupper(str_replace('_', ' ', $item->status_verifikasi)),
            ];
        });
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'NIM', 'Kelas', 'Program Studi', 'Tanggal', 'Jam', 'Total Kunjungan', 'Status'];
    }
}
