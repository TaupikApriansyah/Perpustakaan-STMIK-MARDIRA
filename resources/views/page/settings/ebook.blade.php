@extends('layouts.app')
@section('title','Pengaturan E-Book')
@section('page_title','Pengaturan E-Book')
@section('page_description','Tampilan frontend pengaturan e-book, format file, ukuran, dan izin download.')
@section('content')
<div class="grid grid-cols-1 xl:grid-cols-[1fr_22rem] gap-6">
    <form class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-8 space-y-6">
        <div class="rounded-2xl bg-surface border border-brand-100 p-5"><h3 class="font-extrabold text-slate-800 mb-2"><i class="fas fa-file-pdf text-brand-600 mr-2"></i>Konfigurasi E-Book</h3><p class="text-sm text-slate-500">Frontend ini disiapkan agar backend dapat menyimpan preferensi e-book di tabel <code>ebook_settings</code>.</p></div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Status Fitur</label><select class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm"><option>Aktif</option><option>Nonaktif</option></select></div>
            <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Maksimal Ukuran File</label><input type="number" value="10" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm"><p class="text-[11px] text-slate-400 mt-1">Dalam MB.</p></div>
            <div class="md:col-span-2"><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Format File Diizinkan</label><div class="grid grid-cols-2 md:grid-cols-4 gap-3">@foreach(['pdf','doc','docx','epub'] as $f)<label class="flex items-center gap-2 bg-slate-50 rounded-xl px-4 py-3 text-sm font-bold text-slate-600"><input type="checkbox" checked> .{{ $f }}</label>@endforeach</div></div>
            <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Izin Download</label><select class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm"><option>Admin dan mahasiswa aktif</option><option>Admin saja</option></select></div>
            <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Penyimpanan</label><input type="text" value="storage/app/public/ebooks" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm"></div>
        </div>
        <button type="button" class="px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 shadow-md">Simpan Pengaturan</button>
    </form>
    <aside class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-6 h-fit"><h3 class="font-extrabold text-slate-800 mb-4">Flow E-Book</h3><ol class="space-y-4 text-sm">@foreach(['Admin mengaktifkan fitur e-book','Admin menentukan format dan ukuran file','Admin upload file pada data buku','Sistem menampilkan badge Ada E-Book','Pengguna yang berizin dapat download'] as $i=>$s)<li class="flex gap-3"><span class="w-7 h-7 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center text-xs font-extrabold">{{ $i+1 }}</span><span class="text-slate-600 font-semibold">{{ $s }}</span></li>@endforeach</ol></aside>
</div>
@endsection
