@extends('layouts.app')
@section('title','Transaksi Peminjaman')
@section('page_title','Transaksi Peminjaman dan Pengembalian')
@section('page_description','Seluruh data buku yang dipinjam mahasiswa, status pengembalian, denda, dan rekap transaksi.')
@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-6 gap-4">
        <div class="rounded-[1.4rem] bg-white border border-slate-100 p-5 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wide text-slate-400">Total Transaksi</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $rekap['total_transaksi'] ?? 0 }}</p></div>
        <div class="rounded-[1.4rem] bg-white border border-slate-100 p-5 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wide text-amber-500">Sedang Dipinjam</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $rekap['sedang_dipinjam'] ?? 0 }}</p></div>
        <div class="rounded-[1.4rem] bg-white border border-slate-100 p-5 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wide text-emerald-500">Dikembalikan</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $rekap['dikembalikan'] ?? 0 }}</p></div>
        <div class="rounded-[1.4rem] bg-white border border-slate-100 p-5 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wide text-rose-500">Terlambat Aktif</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $rekap['terlambat_aktif'] ?? 0 }}</p></div>
        <div class="rounded-[1.4rem] bg-white border border-slate-100 p-5 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wide text-brand-600">Total Buku</p><p class="mt-2 text-3xl font-extrabold text-slate-800">{{ $rekap['total_buku_dipinjam'] ?? 0 }}</p></div>
        <div class="rounded-[1.4rem] bg-white border border-slate-100 p-5 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wide text-brand-600">Total Denda</p><p class="mt-2 text-xl font-extrabold text-slate-800">Rp{{ number_format($rekap['total_denda'] ?? 0,0,',','.') }}</p></div>
    </div>

    <div class="flex flex-col xl:flex-row justify-between gap-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-[1fr_13rem_auto] gap-3 w-full xl:max-w-4xl">
            <div class="relative">
                <i class="fas fa-search absolute left-4 top-3.5 text-slate-400 text-sm"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIM, kelas, prodi, judul buku, atau nomor induk..." class="w-full pl-10 pr-4 py-2.5 bg-white border-none shadow-card rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-400">
            </div>
            <select name="status" class="w-full px-4 py-2.5 bg-white border-none shadow-card rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 font-semibold text-slate-500">
                <option value="">Semua Status</option>
                <option value="dipinjam" @selected(request('status') === 'dipinjam')>Sedang Dipinjam</option>
                <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Dikembalikan</option>
            </select>
            <button class="px-5 py-2.5 rounded-2xl bg-white text-brand-700 font-bold shadow-card hover:bg-brand-50"><i class="fas fa-filter mr-2"></i>Filter</button>
        </form>
        <div class="flex flex-col sm:flex-row gap-3">
            @if(\Illuminate\Support\Facades\Route::has('laporan.dipinjam'))
                <a href="{{ route('laporan.dipinjam') }}" class="bg-white text-brand-700 border border-brand-100 px-5 py-2.5 rounded-xl hover:bg-brand-50 shadow-card flex items-center justify-center font-semibold text-sm"><i class="fas fa-clipboard-list mr-2"></i>Rekap Dipinjam</a>
            @endif
            <a href="{{ route('loans.create') }}" class="bg-brand-600 text-white px-5 py-2.5 rounded-xl hover:bg-brand-700 shadow-md flex items-center justify-center font-semibold text-sm"><i class="fas fa-plus mr-2"></i>Buat Transaksi</a>
        </div>
    </div>

    <div class="bg-white rounded-[1.5rem] shadow-card border border-slate-100/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-[1120px] w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-slate-100">
                    <tr>
                        <th class="py-4 px-6">No. Transaksi</th>
                        <th class="py-4 px-6">Data Mahasiswa</th>
                        <th class="py-4 px-6">Buku yang Dipinjam</th>
                        <th class="py-4 px-6">Tanggal</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Denda</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($loans as $loan)
                        @php
                            $isLate = $loan->terlambat_hari > 0;
                            $totalItem = $loan->Details->sum('jumlah');
                            $dendaBerjalan = $loan->denda_berjalan;
                        @endphp
                        <tr class="hover:bg-slate-50/80 align-top">
                            <td class="py-4 px-6">
                                <p class="font-mono text-xs font-bold text-slate-700">TRX-{{ str_pad($loan->id,5,'0',STR_PAD_LEFT) }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">Total item: {{ $totalItem }}</p>
                                <p class="text-[11px] text-slate-400">Input: {{ optional($loan->created_at)->format('d/m/Y H:i') }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-bold text-slate-800">{{ $loan->anggota->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">NIM: <strong>{{ $loan->anggota->nim ?? '-' }}</strong></p>
                                <p class="text-xs text-slate-500">Kelas: {{ $loan->anggota->kelas ?? '-' }}</p>
                                <p class="text-xs text-slate-500">Prodi: {{ $loan->anggota->program_studi ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <div class="space-y-2 max-w-[360px] whitespace-normal">
                                    @foreach($loan->Details as $d)
                                        <div class="rounded-xl bg-slate-50 border border-slate-100 px-3 py-2">
                                            <p class="text-sm font-extrabold text-slate-800">{{ $d->book->judul ?? '-' }}</p>
                                            <p class="text-xs text-slate-500">Penulis: {{ $d->book->penulis ?? '-' }} • Jumlah: <strong>{{ $d->jumlah }}</strong></p>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <p class="text-xs text-slate-500">Pinjam: <strong>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') }}</strong> {{ $loan->jam_pinjam ? substr($loan->jam_pinjam,0,5).' WIB' : '' }}</p>
                                <p class="text-xs text-slate-500">Durasi: <strong>{{ $loan->durasi_pinjam_hari }} hari</strong></p>
                                <p class="text-xs text-slate-500">Batas: <strong>{{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') : '-' }}</strong></p>
                                <p class="text-xs text-slate-500">Kembali: <strong>{{ $loan->tanggal_pengembalian ? \Carbon\Carbon::parse($loan->tanggal_pengembalian)->format('d/m/Y') : '-' }}</strong> {{ $loan->jam_pengembalian ? substr($loan->jam_pengembalian,0,5).' WIB' : '' }}</p>
                                @if($loan->terlambat_hari > 0)
                                    <p class="mt-1 text-xs font-extrabold text-rose-600">Telat: {{ $loan->terlambat_hari }} hari</p>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($loan->status==='dipinjam')
                                    <span class="px-2.5 py-1 bg-amber-50 text-amber-600 text-xs font-bold rounded-lg">Dipinjam</span>
                                @else
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-lg">Dikembalikan</span>
                                @endif
                                @if($isLate)
                                    <div class="mt-2"><span class="px-2.5 py-1 bg-rose-50 text-rose-600 text-[11px] font-bold rounded-lg">Terlambat</span></div>
                                @endif
                                @if($loan->returned_by)
                                    <p class="mt-2 text-[11px] text-slate-400">Diproses oleh: {{ $loan->returned_by }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-extrabold text-slate-700">Rp {{ number_format($dendaBerjalan,0,',','.') }}</p>
                                @if($loan->status === 'dipinjam' && $loan->terlambat_hari > 0)
                                    <p class="mt-1 text-[11px] font-bold text-rose-600">Denda berjalan</p>
                                @elseif($loan->status === 'dikembalikan')
                                    <p class="mt-1 text-[11px] font-bold text-slate-400">Denda final</p>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('loans.show',$loan->id) }}" class="px-3 py-2 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200">Detail</a>
                                    @if($loan->status==='dipinjam')
                                        <form action="{{ route('loans.update',$loan->id) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku ini?')">@csrf @method('PUT')<button class="px-3 py-2 bg-emerald-50 text-emerald-600 rounded-xl text-xs font-bold hover:bg-emerald-100">Kembalikan</button></form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 px-6 text-center text-slate-400 font-semibold">Belum ada transaksi peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $loans->links() }}</div>
    </div>
</div>
@endsection
