@extends('layouts.app')

@section('title', 'Laporan Pengunjung Bulanan')
@section('page_title', 'Laporan Pengunjung Bulanan')
@section('page_description', 'Rekap absensi pengunjung perpustakaan berdasarkan bulan, tanggal, mahasiswa, dan program studi.')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
        <div class="rounded-[1.75rem] bg-white p-6 shadow-card border border-slate-100">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Periode</p>
            <h2 class="text-2xl font-extrabold text-slate-900 mt-1">{{ $bulan->translatedFormat('F Y') }}</h2>
            <p class="mt-2 text-xs font-bold text-slate-400">Data dipisahkan berdasarkan filter bulan, bukan tabel database fisik baru.</p>
        </div>
        <div class="rounded-[1.75rem] bg-white p-6 shadow-card border border-slate-100">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Total Kunjungan</p>
            <h2 class="text-3xl font-extrabold text-brand-700 mt-1">{{ $totalPengunjung }}</h2>
        </div>
        <div class="rounded-[1.75rem] bg-white p-6 shadow-card border border-slate-100">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">Pengunjung Unik</p>
            <h2 class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $pengunjungUnik }}</h2>
        </div>
    </div>

    <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-[16rem_auto] gap-3">
            <input type="month" name="bulan" value="{{ $bulanInput }}" class="rounded-2xl bg-slate-50 border border-slate-200 px-4 py-3 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-300">
            <button class="rounded-2xl bg-brand-600 text-white px-6 py-3 font-extrabold hover:bg-brand-700 w-fit">Tampilkan Laporan</button>
        </form>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-[22rem_1fr] gap-6 mb-6">
        <aside class="space-y-6">
            <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100 h-fit">
                <h3 class="text-lg font-extrabold text-slate-900 mb-5">Rekap per Program Studi</h3>
                <div class="space-y-3">
                    @forelse($rekapProdi as $prodi => $jumlah)
                        <div class="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                            <span class="text-sm font-bold text-slate-600">{{ $prodi }}</span>
                            <strong class="text-brand-700">{{ $jumlah }}</strong>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-5 text-sm text-slate-400 font-bold text-center">Belum ada data.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100 h-fit">
                <h3 class="text-lg font-extrabold text-slate-900 mb-5">Rekap Harian</h3>
                <div class="space-y-3 max-h-[28rem] overflow-y-auto pr-1">
                    @forelse($rekapTanggal as $item)
                        <div class="rounded-2xl bg-slate-50 p-4">
                            <p class="text-sm font-extrabold text-slate-800">{{ $item['label'] }}</p>
                            <p class="mt-1 text-xs font-bold text-slate-500">{{ $item['total'] }} kunjungan • {{ $item['pengunjung_unik'] }} mahasiswa unik</p>
                        </div>
                    @empty
                        <div class="rounded-2xl bg-slate-50 p-5 text-sm text-slate-400 font-bold text-center">Belum ada data harian.</div>
                    @endforelse
                </div>
            </div>
        </aside>

        <div class="space-y-6">
            <div class="bg-white rounded-[2rem] shadow-card border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-lg font-extrabold text-slate-900">Detail Kunjungan Mahasiswa</h3>
                    <p class="mt-1 text-sm font-semibold text-slate-500">Setiap mahasiswa yang berhasil login scan KTM otomatis tercatat sebagai pengunjung pada tanggal tersebut.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-4 px-6">Mahasiswa</th>
                                <th class="py-4 px-6">Program Studi</th>
                                <th class="py-4 px-6">Tanggal/Waktu</th>
                                <th class="py-4 px-6">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td class="py-4 px-6">
                                        <p class="font-extrabold text-slate-900">{{ $attendance->nama }}</p>
                                        <p class="text-xs text-slate-400 font-mono">{{ $attendance->nim }}</p>
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-slate-500">{{ $attendance->program_studi ?: '-' }}</td>
                                    <td class="py-4 px-6 text-slate-500 font-semibold">{{ optional($attendance->waktu_absen)->format('d/m/Y H:i') }}</td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-xl text-xs font-extrabold {{ $attendance->status_verifikasi === 'valid' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ strtoupper(str_replace('_',' ', $attendance->status_verifikasi)) }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-slate-400 font-bold">Tidak ada kunjungan pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-card border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h3 class="text-lg font-extrabold text-slate-900">Rekap Kunjungan per Mahasiswa</h3>
                    <p class="mt-1 text-sm font-semibold text-slate-500">Memudahkan admin melihat siapa saja yang sering datang pada bulan terpilih.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-slate-100">
                            <tr>
                                <th class="py-4 px-6">Mahasiswa</th>
                                <th class="py-4 px-6">Program Studi</th>
                                <th class="py-4 px-6 text-center">Total Kunjungan</th>
                                <th class="py-4 px-6">Kunjungan Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse($rekapMahasiswa as $row)
                                <tr>
                                    <td class="py-4 px-6">
                                        <p class="font-extrabold text-slate-900">{{ $row['nama'] }}</p>
                                        <p class="text-xs text-slate-400 font-mono">{{ $row['nim'] }}</p>
                                    </td>
                                    <td class="py-4 px-6 font-semibold text-slate-500">{{ $row['program_studi'] }}</td>
                                    <td class="py-4 px-6 text-center"><span class="px-3 py-1 rounded-xl bg-brand-50 text-brand-700 font-extrabold text-xs">{{ $row['total_kunjungan'] }}</span></td>
                                    <td class="py-4 px-6 font-semibold text-slate-500">{{ $row['kunjungan_terakhir'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-slate-400 font-bold">Belum ada rekap mahasiswa pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
