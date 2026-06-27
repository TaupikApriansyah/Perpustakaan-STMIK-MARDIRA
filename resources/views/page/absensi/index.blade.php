@extends('layouts.app')

@section('title', 'Absensi Pengunjung')
@section('page_title', 'Daftar Pengunjung Perpustakaan')
@section('page_description', 'Menampilkan siapa saja yang datang, NIM, kelas, program studi, tanggal, jam, dan total kunjungan mahasiswa.')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="rounded-[1.75rem] bg-white p-6 shadow-card border border-slate-100">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Kunjungan Periode</p>
            <h2 class="text-3xl font-extrabold text-slate-900 mt-1">{{ $totalPeriode }}</h2>
            <p class="text-xs font-bold text-slate-400 mt-1">{{ $bulan->translatedFormat('F Y') }}</p>
        </div>
        <div class="rounded-[1.75rem] bg-white p-6 shadow-card border border-slate-100">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Mahasiswa Unik</p>
            <h2 class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $pengunjungUnik }}</h2>
            <p class="text-xs font-bold text-slate-400 mt-1">Berdasarkan NIM</p>
        </div>
        <div class="rounded-[1.75rem] bg-white p-6 shadow-card border border-slate-100">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Pengunjung Hari Ini</p>
            <h2 class="text-3xl font-extrabold text-brand-700 mt-1">{{ $totalHariIni }}</h2>
            <p class="text-xs font-bold text-slate-400 mt-1">{{ now()->format('d/m/Y') }}</p>
        </div>
        <div class="rounded-[1.75rem] bg-white p-6 shadow-card border border-slate-100">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Bulan Berjalan</p>
            <h2 class="text-3xl font-extrabold text-brand-700 mt-1">{{ $totalBulanIni }}</h2>
            <p class="text-xs font-bold text-slate-400 mt-1">{{ now()->translatedFormat('F Y') }}</p>
        </div>
    </div>

    <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-[1fr_14rem_auto] gap-3">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-3.5 text-slate-400"></i>
                <input name="search" value="{{ request('search') }}" placeholder="Cari nama, NIM, kelas, atau program studi..." class="w-full pl-11 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-300">
            </div>
            <input type="month" name="bulan" value="{{ $bulanInput }}" class="rounded-2xl bg-slate-50 border border-slate-200 px-4 py-3 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-300">
            <button class="rounded-2xl bg-brand-600 text-white px-6 py-3 font-extrabold hover:bg-brand-700">Filter Data</button>
        </form>
        <div class="mt-4 flex flex-wrap gap-3">
            <a href="{{ route('absensi.excel', request()->query()) }}" class="rounded-xl bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-700">Export Excel</a>
            <a href="{{ route('absensi.pdf', request()->query()) }}" class="rounded-xl bg-rose-50 px-4 py-2 text-sm font-bold text-rose-700">Export PDF</a>
        </div>
        <p class="mt-3 text-xs font-semibold text-slate-500">Catatan: mahasiswa otomatis masuk daftar pengunjung ketika berhasil login menggunakan scan KTM. Sistem hanya mencatat satu kunjungan per mahasiswa per tanggal agar data tidak ganda.</p>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-[1fr_22rem] gap-6">
        <div class="bg-white rounded-[2rem] shadow-card border border-slate-100 overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-extrabold text-slate-900">Detail Kedatangan Mahasiswa</h3>
                <p class="mt-1 text-sm font-semibold text-slate-500">Data ini menjawab konteks: siapa yang datang, kapan tanggalnya, jam berapa, dan sudah berapa kali mahasiswa tersebut berkunjung.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-[980px] w-full text-left text-sm whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-slate-100">
                        <tr>
                            <th class="py-4 px-6">Mahasiswa</th>
                            <th class="py-4 px-6">Kelas/Program Studi</th>
                            <th class="py-4 px-6">Tanggal</th>
                            <th class="py-4 px-6">Jam</th>
                            <th class="py-4 px-6 text-center">Total Kunjungan</th>
                            <th class="py-4 px-6">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($attendances as $attendance)
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-extrabold">{{ strtoupper(substr($attendance->nama,0,1)) }}</div>
                                        <div>
                                            <p class="font-extrabold text-slate-900">{{ $attendance->nama }}</p>
                                            <p class="text-xs text-slate-400 font-mono">NIM: {{ $attendance->nim ?: '-' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <p class="font-bold text-slate-700">{{ $attendance->anggota->kelas ?? '-' }}</p>
                                    <p class="text-xs text-slate-500">{{ $attendance->program_studi ?: '-' }}</p>
                                </td>
                                <td class="py-4 px-6 font-semibold text-slate-600">{{ optional($attendance->waktu_absen)->format('d/m/Y') }}</td>
                                <td class="py-4 px-6 font-semibold text-slate-600">{{ optional($attendance->waktu_absen)->format('H:i') }} WIB</td>
                                <td class="py-4 px-6 text-center"><span class="px-3 py-1 rounded-xl bg-brand-50 text-brand-700 font-extrabold text-xs">{{ $visitCountsAllTime[$attendance->nim] ?? 1 }} kali</span></td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 rounded-xl text-xs font-extrabold {{ $attendance->status_verifikasi === 'valid' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ strtoupper(str_replace('_',' ', $attendance->status_verifikasi)) }}</span>
                                    <p class="mt-1 text-[11px] text-slate-400">{{ strtoupper(str_replace('_',' ', $attendance->metode_verifikasi ?? '-')) }}</p>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-10 text-center text-slate-400 font-bold">Belum ada data pengunjung pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">{{ $attendances->links() }}</div>
        </div>

        <aside class="space-y-6">
            <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
                <h3 class="text-lg font-extrabold text-slate-900 mb-5">Rekap per Mahasiswa</h3>
                <div class="space-y-3 max-h-[26rem] overflow-y-auto pr-1">
                    @forelse($rekapMahasiswa as $row)
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-extrabold text-slate-800">{{ $row['nama'] }}</p>
                                    <p class="text-xs font-bold text-slate-500">{{ $row['nim'] }} • {{ $row['kelas'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $row['program_studi'] }}</p>
                                </div>
                                <span class="px-3 py-1 rounded-xl bg-brand-50 text-brand-700 font-extrabold text-xs shrink-0">{{ $row['total_kunjungan'] }}x</span>
                            </div>
                            <p class="mt-2 text-[11px] font-semibold text-slate-400">Terakhir: {{ $row['kunjungan_terakhir'] }}</p>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-5 text-sm text-slate-400 font-bold text-center">Belum ada rekap mahasiswa.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
                <h3 class="text-lg font-extrabold text-slate-900 mb-5">Rekap Harian</h3>
                <div class="space-y-3 max-h-[22rem] overflow-y-auto pr-1">
                    @forelse($rekapTanggal as $item)
                        <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                            <p class="text-sm font-extrabold text-slate-800">{{ $item['label'] }}</p>
                            <p class="mt-1 text-xs font-bold text-slate-500">{{ $item['total'] }} kunjungan • {{ $item['pengunjung_unik'] }} mahasiswa unik</p>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-5 text-sm text-slate-400 font-bold text-center">Belum ada data harian.</div>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
