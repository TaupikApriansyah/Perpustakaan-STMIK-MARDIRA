@extends('layouts.app')
@section('title','Katalog Buku')
@section('page_title','Katalog Buku')
@section('page_description','Kelola tambah, edit, hapus buku. Buku harus mengikuti kategori yang dibuat admin.')
@section('content')
<div class="space-y-5">
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-[1fr_14rem_auto] gap-3 w-full xl:max-w-4xl">
            <div class="relative"><i class="fas fa-search absolute left-4 top-3.5 text-slate-400 text-sm"></i><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, NIM, prodi, nomor induk, atau kategori..." class="w-full pl-10 pr-4 py-2.5 bg-white border-none shadow-card rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"></div>
            <select name="category_id" class="w-full px-4 py-2.5 bg-white border-none shadow-card rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-400 font-semibold text-slate-500">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->nama }}</option>
                @endforeach
            </select>
            <button class="px-5 py-2.5 rounded-2xl bg-white text-brand-700 font-bold shadow-card hover:bg-brand-50"><i class="fas fa-filter mr-2"></i>Filter</button>
        </form>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('kategori.index') }}" class="bg-white text-brand-700 border border-brand-100 px-5 py-2.5 rounded-xl hover:bg-brand-50 shadow-card flex items-center justify-center font-semibold text-sm"><i class="fas fa-tags mr-2"></i>Kelola Kategori</a>
            <a href="{{ route('buku.create') }}" class="bg-brand-600 text-white px-5 py-2.5 rounded-xl hover:bg-brand-700 shadow-md flex items-center justify-center font-semibold text-sm"><i class="fas fa-plus mr-2"></i>Tambah Buku</a>
        </div>
    </div>

    @if($categories->isEmpty())
        <div class="rounded-[1.5rem] bg-amber-50 border border-amber-100 p-5 text-sm text-amber-800 font-semibold">
            <i class="fas fa-triangle-exclamation mr-2"></i>Kategori buku masih kosong. Tambahkan kategori terlebih dahulu sebelum membuat data buku baru.
            <a href="{{ route('kategori.create') }}" class="underline font-extrabold ml-1">Tambah kategori sekarang</a>
        </div>
    @endif

    <div class="bg-white rounded-[1.5rem] shadow-card border border-slate-100/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-slate-100"><tr><th class="py-4 px-6">Cover</th><th class="py-4 px-6">Info Buku</th><th class="py-4 px-6">Kategori</th><th class="py-4 px-6">Penerbit/Tahun</th><th class="py-4 px-6 text-center">Stok</th><th class="py-4 px-6 text-right">Tindakan</th></tr></thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($buku as $b)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-4 px-6">
                                @if($b->cover_image)
                                    <img src="{{ $b->cover_url }}" alt="{{ $b->judul }}" class="w-14 h-20 object-cover rounded-lg border border-slate-200 bg-white shadow-sm">
                                @else
                                    <div class="w-14 h-20 bg-brand-100 rounded-lg flex items-center justify-center text-brand-600 border border-brand-100"><i class="fas fa-book"></i></div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ $b->judul }}</p>
                                    <p class="text-xs text-slate-400">{{ $b->penulis }} · Induk {{ $b->induk }}</p>
                                    @if($b->nim || $b->program_studi)
                                        <p class="mt-1 text-xs font-semibold text-brand-700">
                                            @if($b->nim)NIM {{ $b->nim }}@endif
                                            @if($b->nim && $b->program_studi) · @endif
                                            @if($b->program_studi){{ $b->program_studi }}@endif
                                        </p>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6"><span class="px-3 py-1 rounded-xl bg-brand-50 text-brand-700 font-bold text-xs">{{ $b->category?->nama ?? 'Belum berkategori' }}</span></td>
                            <td class="py-4 px-6 text-slate-500"><p class="font-semibold">{{ $b->penerbit }}</p><p class="text-xs text-slate-400">{{ $b->tahun }}</p></td>
                            <td class="py-4 px-6 text-center"><span class="px-3 py-1 rounded-xl text-xs font-extrabold {{ $b->jumlah_eksemplar > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $b->jumlah_eksemplar }}</span></td>
                            <td class="py-4 px-6"><div class="flex justify-end gap-2"><a href="{{ route('buku.edit',$b->id) }}" class="px-3 py-2 bg-brand-50 text-brand-600 rounded-xl text-xs font-bold hover:bg-brand-100">Edit</a><form action="{{ route('buku.destroy',$b->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">@csrf @method('DELETE')<button class="px-3 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold hover:bg-rose-100">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 px-6 text-center text-slate-400 font-semibold">Data buku belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $buku->links() }}</div>
    </div>
</div>
@endsection
