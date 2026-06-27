<?php

namespace App\Http\Controllers;

use App\Models\VisitorAttendance;
use Carbon\Carbon;
use App\Exports\VisitorAttendanceExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class VisitorAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $bulanInput = $request->filled('bulan') ? $request->bulan : now()->format('Y-m');
        $bulan = Carbon::parse($bulanInput . '-01');

        $query = VisitorAttendance::with('anggota')
            ->whereYear('waktu_absen', $bulan->year)
            ->whereMonth('waktu_absen', $bulan->month)
            ->latest('waktu_absen');

        if ($request->filled('search')) {
            $search = trim($request->search);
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

        $attendances = $query->paginate(15)->withQueryString();

        $periodeAttendances = VisitorAttendance::with('anggota')
            ->whereYear('waktu_absen', $bulan->year)
            ->whereMonth('waktu_absen', $bulan->month)
            ->latest('waktu_absen')
            ->get();

        $totalPeriode = $periodeAttendances->count();
        $pengunjungUnik = $periodeAttendances->pluck('nim')->filter()->unique()->count();
        $totalHariIni = VisitorAttendance::whereDate('waktu_absen', today())->count();
        $totalBulanIni = VisitorAttendance::whereYear('waktu_absen', now()->year)
            ->whereMonth('waktu_absen', now()->month)
            ->count();

        $rekapTanggal = $periodeAttendances
            ->groupBy(fn ($item) => optional($item->waktu_absen)->format('Y-m-d'))
            ->map(function ($items, $tanggal) {
                return [
                    'tanggal' => $tanggal,
                    'label' => Carbon::parse($tanggal)->translatedFormat('d F Y'),
                    'total' => $items->count(),
                    'pengunjung_unik' => $items->pluck('nim')->filter()->unique()->count(),
                ];
            })
            ->sortByDesc('tanggal')
            ->values();

        $rekapMahasiswa = $periodeAttendances
            ->groupBy('nim')
            ->map(function ($items, $nim) {
                $latest = $items->sortByDesc('waktu_absen')->first();
                return [
                    'nim' => $nim ?: '-',
                    'nama' => $latest->nama ?: '-',
                    'kelas' => $latest->anggota->kelas ?? '-',
                    'program_studi' => $latest->program_studi ?: '-',
                    'total_kunjungan' => $items->count(),
                    'kunjungan_terakhir' => optional($latest->waktu_absen)->format('d/m/Y H:i'),
                ];
            })
            ->sortByDesc('total_kunjungan')
            ->values();

        $visitCountsAllTime = VisitorAttendance::select('nim', DB::raw('COUNT(*) as total'))
            ->whereNotNull('nim')
            ->groupBy('nim')
            ->pluck('total', 'nim');

        return view('page.absensi.index', compact(
            'attendances',
            'bulanInput',
            'bulan',
            'totalPeriode',
            'pengunjungUnik',
            'totalBulanIni',
            'totalHariIni',
            'rekapTanggal',
            'rekapMahasiswa',
            'visitCountsAllTime'
        ));
    }

    public function exportExcel(Request $request)
    {
        $bulanInput = $request->filled('bulan') ? $request->bulan : now()->format('Y-m');
        $filename = 'rekap_pengunjung_' . $bulanInput . '.xlsx';

        return Excel::download(new VisitorAttendanceExport($bulanInput, $request->search), $filename);
    }

    public function exportPdf(Request $request)
    {
        $bulanInput = $request->filled('bulan') ? $request->bulan : now()->format('Y-m');
        $bulan = Carbon::parse($bulanInput . '-01');

        $query = VisitorAttendance::with('anggota')
            ->whereYear('waktu_absen', $bulan->year)
            ->whereMonth('waktu_absen', $bulan->month)
            ->latest('waktu_absen');

        if ($request->filled('search')) {
            $search = trim($request->search);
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

        $attendances = $query->get();
        $visitCountsAllTime = VisitorAttendance::select('nim', DB::raw('COUNT(*) as total'))
            ->whereNotNull('nim')
            ->groupBy('nim')
            ->pluck('total', 'nim');

        $pdf = Pdf::loadView('page.absensi.export-pdf', compact('attendances', 'bulan', 'visitCountsAllTime'));
        return $pdf->download('rekap_pengunjung_' . $bulanInput . '.pdf');
    }

}
