@extends('layouts.app')
@section('title','Laporan')
@section('page_title','Laporan Perpustakaan')
@section('page_description','Akses laporan buku, peminjaman, pengembalian, keterlambatan, dan laporan pengunjung bulanan.')
@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-5">
    @foreach([
        ['Daftar Buku','Data koleksi buku dan stok','laporan.buku','fa-book','bg-blue-100 text-blue-500'],
        ['Daftar Pinjaman','Transaksi peminjaman berjalan','laporan.dipinjam','fa-exchange-alt','bg-amber-100 text-amber-500'],
        ['Buku Terlambat','Data keterlambatan dan denda','laporan.terlambat','fa-triangle-exclamation','bg-rose-100 text-rose-500'],
        ['Laporan Bulanan','Rekap aktivitas peminjaman per bulan','laporan.bulanan','fa-calendar-days','bg-emerald-100 text-emerald-500'],
        ['Pengunjung Bulanan','Rekap absensi pengunjung perpustakaan','laporan.pengunjung.bulanan','fa-users-viewfinder','bg-brand-100 text-brand-600'],
    ] as $item)
        <a href="{{ route($item[2]) }}" class="bg-white rounded-[2rem] p-6 shadow-card border border-slate-100 hover:shadow-soft transition-all"><div class="w-14 h-14 rounded-2xl {{ $item[4] }} flex items-center justify-center mb-5"><i class="fas {{ $item[3] }} text-xl"></i></div><h3 class="text-lg font-extrabold text-slate-800">{{ $item[0] }}</h3><p class="text-sm text-slate-500 mt-2">{{ $item[1] }}</p><span class="inline-flex items-center mt-6 text-xs font-extrabold text-brand-600">Buka Laporan <i class="fas fa-arrow-right ml-2"></i></span></a>
    @endforeach
</div>
@endsection
