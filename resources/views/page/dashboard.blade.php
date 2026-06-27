@extends('layouts.app')
@section('title','Dashboard')
@section('page_title','Dashboard Perpustakaan')
@section('page_description','Ringkasan buku, mahasiswa, peminjaman, pengembalian, dan absensi pengunjung.')
@section('content')
<div class="grid grid-cols-1 xl:grid-cols-[1fr_18rem] gap-6">
    <div class="space-y-6">
        <div class="hero-gradient rounded-3xl p-8 flex flex-col md:flex-row justify-between items-start md:items-center text-white shadow-soft relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
            <div class="relative z-10 max-w-2xl">
                <p class="text-brand-100 text-xs font-bold uppercase tracking-[0.2em] mb-3">Perpustakaan STMIK Mardira Indonesia</p>
                <h2 class="text-3xl font-extrabold mb-3">Hi, {{ Auth::user()->name ?? 'Administrator' }}</h2>
                <p class="text-brand-100 text-sm font-medium leading-relaxed">Sistem perpustakaan mahasiswa dengan login KTM, katalog buku, absensi pengunjung, peminjaman, pengembalian, denda otomatis, dan laporan pengunjung bulanan.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('absensi.index') }}" class="px-5 py-2.5 bg-white/15 border border-white/25 hover:bg-white/25 backdrop-blur-sm rounded-xl text-sm font-bold transition-all"><i class="fas fa-id-card mr-2"></i>Kelola Absensi</a>
                    <a href="{{ route('loans.create') }}" class="px-5 py-2.5 bg-white text-brand-700 hover:bg-brand-50 rounded-xl text-sm font-bold transition-all"><i class="fas fa-plus mr-2"></i>Buat Peminjaman</a>
                </div>
            </div>
            <div class="relative z-10 hidden md:block w-36 h-36 mt-8 md:mt-0">
                <div class="absolute bottom-0 right-0 w-28 h-8 bg-brand-900/30 rounded-[50%] blur-md"></div>
                <div class="absolute bottom-5 right-3 w-32 h-5 bg-amber-200 rounded-md border-b-4 border-amber-300 shadow-lg transform rotate-3"></div>
                <div class="absolute bottom-10 right-8 w-24 h-20 bg-emerald-400 rounded-xl shadow-xl border-l-4 border-emerald-500 flex items-center justify-center transform -rotate-6"><i class="fas fa-book text-4xl text-emerald-100 opacity-50"></i></div>
                <div class="absolute bottom-16 right-16 w-20 h-24 bg-rose-400 rounded-xl shadow-xl border-l-4 border-rose-500 flex items-center justify-center transform rotate-6"><i class="fas fa-bookmark text-3xl text-rose-100 opacity-50"></i></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('buku.index') }}" class="bg-white rounded-[1.5rem] p-5 shadow-card border border-slate-100 hover:shadow-soft transition-all">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-500 flex items-center justify-center mb-4"><i class="fas fa-book text-xl"></i></div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Buku</p><p class="text-3xl font-extrabold text-slate-800 mt-1">{{ $buku ?? 0 }}</p>
            </a>
            <a href="{{ route('anggota.index') }}" class="bg-white rounded-[1.5rem] p-5 shadow-card border border-slate-100 hover:shadow-soft transition-all">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-500 flex items-center justify-center mb-4"><i class="fas fa-user-graduate text-xl"></i></div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Mahasiswa</p><p class="text-3xl font-extrabold text-slate-800 mt-1">{{ $member ?? 0 }}</p>
            </a>
            <a href="{{ route('loans.index') }}" class="bg-white rounded-[1.5rem] p-5 shadow-card border border-slate-100 hover:shadow-soft transition-all">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-500 flex items-center justify-center mb-4"><i class="fas fa-exchange-alt text-xl"></i></div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Dipinjam</p><p class="text-3xl font-extrabold text-slate-800 mt-1">{{ $loan ?? 0 }}</p>
            </a>
            <a href="{{ route('laporan.pengunjung.bulanan') }}" class="bg-white rounded-[1.5rem] p-5 shadow-card border border-slate-100 hover:shadow-soft transition-all">
                <div class="w-12 h-12 rounded-2xl bg-brand-100 text-brand-600 flex items-center justify-center mb-4"><i class="fas fa-users-viewfinder text-xl"></i></div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pengunjung Bulan Ini</p><p class="text-3xl font-extrabold text-slate-800 mt-1">{{ $pengunjungBulanIni ?? 0 }}</p>
            </a>
        </div>

        <div class="bg-white rounded-[1.5rem] p-6 shadow-card border border-slate-100">
            <div class="flex justify-between items-center mb-5"><h3 class="text-lg font-bold text-slate-800">Halaman Website Aktif</h3></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach([
                    ['Login Admin','Akses pengelolaan data','fa-right-to-bracket'],
                    ['Login Mahasiswa','Validasi NIM dan nama pada KTM','fa-id-card'],
                    ['Katalog Buku','Daftar buku dan stok tersedia','fa-book-open'],
                    ['Absensi Pengunjung','Verifikasi nama, prodi, dan foto opsional','fa-clipboard-check'],
                    ['Peminjaman/Pengembalian','Transaksi buku dan denda otomatis','fa-right-left'],
                    ['Laporan Pengunjung','Rekap kunjungan bulanan','fa-chart-column'],
                ] as $item)
                    <div class="rounded-2xl bg-surface p-4 border border-brand-100/70">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 text-white flex items-center justify-center mb-3"><i class="fas {{ $item[2] }}"></i></div>
                        <h4 class="font-bold text-slate-800 text-sm">{{ $item[0] }}</h4><p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $item[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <aside class="space-y-6">
        <div class="bg-white rounded-[2rem] p-6 shadow-card border border-slate-100">
            <h3 class="font-bold text-slate-800 text-sm mb-2">Kesiapan Fitur</h3>
            @foreach([['Scan KTM',100],['Absensi',100],['Katalog Buku',100],['Denda Otomatis',100]] as $p)
                <div class="mb-4"><div class="flex justify-between text-xs font-semibold mb-1"><span class="text-brand-600">{{ $p[0] }}</span><span class="text-slate-400">{{ $p[1] }}%</span></div><div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden"><div class="bg-brand-500 h-full rounded-full" style="width:{{ $p[1] }}%"></div></div></div>
            @endforeach
        </div>
        <div class="bg-white rounded-[2rem] p-6 shadow-card border border-slate-100">
            <h3 class="font-bold text-slate-800 text-sm mb-4">Aksi Cepat</h3>
            <div class="space-y-3">
                <a href="{{ route('kategori.create') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-surface hover:bg-brand-50 text-sm font-bold text-slate-600"><i class="fas fa-tags text-brand-600"></i>Tambah Kategori</a>
                <a href="{{ route('buku.create') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-surface hover:bg-brand-50 text-sm font-bold text-slate-600"><i class="fas fa-plus text-brand-600"></i>Tambah Buku</a>
                <a href="{{ route('anggota.create') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-surface hover:bg-brand-50 text-sm font-bold text-slate-600"><i class="fas fa-user-plus text-brand-600"></i>Tambah Mahasiswa</a>
                <a href="{{ route('absensi.index') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-surface hover:bg-brand-50 text-sm font-bold text-slate-600"><i class="fas fa-id-card text-brand-600"></i>Kelola Absensi</a>
                <a href="{{ route('loans.create') }}" class="flex items-center gap-3 p-3 rounded-2xl bg-surface hover:bg-brand-50 text-sm font-bold text-slate-600"><i class="fas fa-exchange-alt text-brand-600"></i>Buat Transaksi</a>
            </div>
        </div>
    </aside>
</div>
@endsection
