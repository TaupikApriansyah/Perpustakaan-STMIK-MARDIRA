@extends('layouts.app')
@section('title','Edit Peminjaman')
@section('page_title','Edit Transaksi')
@section('page_description','Transaksi peminjaman tidak diedit langsung agar stok buku tetap konsisten.')
@section('content')
<div class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-8 max-w-3xl"><div class="w-14 h-14 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center mb-5"><i class="fas fa-circle-info text-xl"></i></div><h2 class="text-xl font-extrabold text-slate-800 mb-3">Edit transaksi dibatasi</h2><p class="text-slate-500 leading-relaxed">Untuk menjaga konsistensi stok, transaksi peminjaman tidak disarankan diedit langsung. Jika ada kesalahan, kembalikan atau hapus transaksi, lalu buat transaksi baru dengan memilih mahasiswa dan buku dari form peminjaman.</p><div class="mt-6 flex gap-3"><a href="{{ route('loans.index') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50">Kembali</a><a href="{{ route('loans.create') }}" class="px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700">Buat Transaksi Baru</a></div></div>
@endsection
