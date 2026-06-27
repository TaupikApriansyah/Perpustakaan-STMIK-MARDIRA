<form action="{{ $action }}" method="POST" class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-8 max-w-4xl">
    @csrf
    @if($method !== 'POST') @method($method) @endif
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="md:col-span-2"><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Nama Kategori</label><input type="text" name="nama" value="{{ old('nama', $category->nama ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" placeholder="Contoh: Sistem Informasi, Pemrograman, Manajemen, Novel"></div>
        <div class="md:col-span-2"><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Deskripsi</label><textarea name="deskripsi" rows="4" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" placeholder="Deskripsi singkat kategori...">{{ old('deskripsi', $category->deskripsi ?? '') }}</textarea></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Status</label><select name="status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"><option value="aktif" @selected(old('status', $category->status ?? 'aktif') === 'aktif')>Aktif</option><option value="nonaktif" @selected(old('status', $category->status ?? 'aktif') === 'nonaktif')>Nonaktif</option></select></div>
    </div>
    @if($errors->any())<div class="mt-5 rounded-2xl bg-rose-50 border border-rose-100 p-4 text-sm text-rose-700"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <div class="mt-8 flex flex-wrap gap-3"><button type="submit" class="px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 shadow-md">Simpan</button><a href="{{ route('kategori.index') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50">Kembali</a></div>
</form>
