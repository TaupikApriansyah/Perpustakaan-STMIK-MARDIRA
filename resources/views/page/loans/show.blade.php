@extends('layouts.app')
@section('title','Detail Peminjaman')
@section('page_title','Detail Peminjaman')
@section('page_description','Informasi lengkap transaksi, mahasiswa, buku, durasi pinjam, status, keterlambatan, dan denda.')
@section('content')
@php
    $telat = $loan->terlambat_hari;
    $dendaBerjalan = $loan->denda_berjalan;
@endphp
<div class="grid grid-cols-1 xl:grid-cols-[1fr_22rem] gap-6">
    <div class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-8">
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Transaksi</p>
                <h2 class="text-2xl font-extrabold text-slate-800">TRX-{{ str_pad($loan->id,5,'0',STR_PAD_LEFT) }}</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @if($loan->status==='dipinjam')
                    <span class="px-3 py-1.5 bg-amber-50 text-amber-600 text-xs font-bold rounded-xl">Dipinjam</span>
                @else
                    <span class="px-3 py-1.5 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-xl">Dikembalikan</span>
                @endif
                @if($telat > 0)
                    <span class="px-3 py-1.5 bg-rose-50 text-rose-600 text-xs font-bold rounded-xl">Terlambat {{ $telat }} hari</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
            <div class="rounded-2xl bg-surface p-5">
                <p class="text-xs font-bold uppercase text-slate-400 mb-2">Mahasiswa</p>
                <p class="font-extrabold text-slate-800">{{ $loan->anggota->nama ?? '-' }}</p>
                <p class="text-sm text-slate-500">NIM: {{ $loan->anggota->nim ?? '-' }}</p>
                <p class="text-sm text-slate-500">Kelas: {{ $loan->anggota->kelas ?? '-' }}</p>
                <p class="text-sm text-slate-500">Program studi: {{ $loan->anggota->program_studi ?? '-' }}</p>
                <p class="text-sm text-slate-500">KTM: {{ $loan->anggota->nomor_ktm ?? '-' }}</p>
            </div>
            <div class="rounded-2xl bg-surface p-5">
                <p class="text-xs font-bold uppercase text-slate-400 mb-2">Tanggal dan Denda</p>
                <p class="text-sm text-slate-600">Pinjam: <strong>{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->translatedFormat('d F Y') }}</strong> {{ $loan->jam_pinjam ? substr($loan->jam_pinjam,0,5).' WIB' : '' }}</p>
                <p class="text-sm text-slate-600">Durasi pinjam: <strong>{{ $loan->durasi_pinjam_hari }} hari</strong></p>
                <p class="text-sm text-slate-600">Batas kembali: <strong>{{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->translatedFormat('d F Y') : '-' }}</strong></p>
                <p class="text-sm text-slate-600">Tanggal pengembalian: <strong>{{ $loan->tanggal_pengembalian ? \Carbon\Carbon::parse($loan->tanggal_pengembalian)->translatedFormat('d F Y') : '-' }}</strong> {{ $loan->jam_pengembalian ? substr($loan->jam_pengembalian,0,5).' WIB' : '' }}</p>
                <p class="text-sm text-slate-600">Terlambat: <strong>{{ $telat }} hari</strong></p>
                <p class="text-sm text-slate-600">Denda: <strong>Rp {{ number_format($dendaBerjalan,0,',','.') }}</strong></p>
                @if($loan->status === 'dipinjam' && $telat > 0)
                    <p class="mt-2 rounded-xl bg-rose-50 px-3 py-2 text-xs font-bold text-rose-700">Denda masih berjalan sampai buku dikembalikan, maksimal Rp3.000.</p>
                @endif
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-100">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-400 text-xs uppercase"><tr><th class="py-3 px-4 text-left">Buku</th><th class="py-3 px-4 text-center">Jumlah</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($loan->Details as $d)
                        <tr>
                            <td class="py-4 px-4"><p class="font-bold text-slate-800">{{ $d->book->judul ?? '-' }}</p><p class="text-xs text-slate-400">{{ $d->book->penulis ?? '-' }}</p></td>
                            <td class="py-4 px-4 text-center font-bold">{{ $d->jumlah }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('loans.index') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50">Kembali</a>
            @if($loan->status==='dipinjam')
                <form action="{{ route('loans.update',$loan->id) }}" method="POST" onsubmit="return confirm('Proses pengembalian buku ini?')">
                    @csrf @method('PUT')
                    <button class="px-6 py-3 bg-emerald-600 text-white rounded-xl font-bold hover:bg-emerald-700 shadow-md"><i class="fas fa-rotate-left mr-2"></i>Kembalikan Buku</button>
                </form>
            @endif
        </div>
    </div>
    <aside class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-6 h-fit">
        <h3 class="font-extrabold text-slate-800 mb-4">Aturan Denda</h3>
        <div class="space-y-3 text-sm text-slate-600">
            <div class="rounded-2xl bg-brand-50 p-4"><strong class="text-brand-700">Rp2.000/hari</strong><p class="text-xs mt-1">Dihitung setelah melewati tanggal batas kembali.</p></div>
            <div class="rounded-2xl bg-brand-50 p-4"><strong class="text-brand-700">Maksimal Rp3.000</strong><p class="text-xs mt-1">Batas denda per transaksi peminjaman.</p></div>
            <div class="rounded-2xl bg-slate-50 p-4"><strong class="text-slate-700">Otomatis tercatat</strong><p class="text-xs mt-1">Transaksi mahasiswa langsung muncul di admin setelah peminjaman berhasil.</p></div>
        </div>
    </aside>
</div>
@endsection
