@extends('layouts.app')
@section('title','Kategori Buku')
@section('page_title','Kategori Buku')
@section('page_description','Kelola kategori buku. Data awal kategori dikosongkan agar admin dapat menambahkan kategori sesuai kebutuhan perpustakaan.')
@section('content')
<div class="space-y-5">
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-4">
        <form method="GET" class="relative w-full"><i class="fas fa-search absolute left-4 top-3.5 text-slate-400 text-sm"></i><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori atau deskripsi..." class="w-full pl-10 pr-4 py-2.5 bg-white border-none shadow-card rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"></form>
        <a href="{{ route('kategori.create') }}" class="bg-brand-600 text-white px-5 py-2.5 rounded-xl hover:bg-brand-700 shadow-md flex items-center justify-center font-semibold text-sm"><i class="fas fa-plus mr-2"></i>Tambah Kategori</a>
    </div>

    <div class="rounded-[1.5rem] bg-brand-50 border border-brand-100 p-5 text-sm text-brand-800 font-semibold">
        <i class="fas fa-circle-info mr-2"></i>Template kategori awal sengaja kosong. Admin harus menambahkan kategori terlebih dahulu, lalu buku baru dapat dipilihkan kategori dari daftar tersebut.
    </div>

    <div class="bg-white rounded-[1.5rem] shadow-card border border-slate-100/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-slate-100">
                    <tr><th class="py-4 px-6">Kategori</th><th class="py-4 px-6">Deskripsi</th><th class="py-4 px-6 text-center">Jumlah Buku</th><th class="py-4 px-6">Status</th><th class="py-4 px-6 text-right">Tindakan</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-4 px-6"><div class="flex items-center gap-3"><div class="w-11 h-11 rounded-xl bg-brand-100 text-brand-700 flex items-center justify-center"><i class="fas fa-tags"></i></div><div><p class="font-extrabold text-slate-800">{{ $category->nama }}</p><p class="text-xs text-slate-400">{{ $category->slug }}</p></div></div></td>
                            <td class="py-4 px-6 text-slate-500 max-w-sm truncate">{{ $category->deskripsi ?: '-' }}</td>
                            <td class="py-4 px-6 text-center"><span class="px-3 py-1 rounded-xl bg-slate-100 text-slate-600 font-extrabold text-xs">{{ $category->books_count }}</span></td>
                            <td class="py-4 px-6"><span class="px-3 py-1 rounded-xl text-xs font-bold {{ $category->status === 'aktif' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">{{ ucfirst($category->status) }}</span></td>
                            <td class="py-4 px-6"><div class="flex justify-end gap-2"><a href="{{ route('kategori.edit', $category->id) }}" class="px-3 py-2 bg-brand-50 text-brand-600 rounded-xl text-xs font-bold hover:bg-brand-100">Edit</a><form action="{{ route('kategori.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="px-3 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold hover:bg-rose-100">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 px-6 text-center"><div class="max-w-md mx-auto"><div class="w-16 h-16 rounded-2xl bg-brand-50 text-brand-600 flex items-center justify-center mx-auto mb-4"><i class="fas fa-tags text-2xl"></i></div><h3 class="font-extrabold text-slate-800 mb-2">Kategori belum tersedia</h3><p class="text-slate-400 font-semibold mb-5">Tambahkan kategori terlebih dahulu agar admin bisa mengelompokkan buku berdasarkan kategori yang sesuai.</p><a href="{{ route('kategori.create') }}" class="inline-flex items-center px-5 py-2.5 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700"><i class="fas fa-plus mr-2"></i>Tambah Kategori Pertama</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
