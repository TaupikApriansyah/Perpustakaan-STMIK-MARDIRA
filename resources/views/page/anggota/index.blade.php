@extends('layouts.app')
@section('title','Data Mahasiswa')
@section('page_title','Data Mahasiswa')
@section('page_description','Kelola identitas mahasiswa, NIM, kelas, program studi, dan status kelayakan pinjam.')
@section('content')
<div class="space-y-5">

    @if(session('import_errors') && count(session('import_errors')))
        <div class="rounded-[1.5rem] border border-amber-200 bg-amber-50 p-5 text-amber-800 shadow-card">
            <h4 class="font-extrabold mb-2"><i class="fas fa-triangle-exclamation mr-2"></i>Catatan Import</h4>
            <ul class="list-disc pl-5 text-sm font-semibold space-y-1">
                @foreach(array_slice(session('import_errors'), 0, 8) as $importError)
                    <li>{{ $importError }}</li>
                @endforeach
            </ul>
            @if(count(session('import_errors')) > 8)
                <p class="text-xs font-bold mt-3">Masih ada {{ count(session('import_errors')) - 8 }} catatan lain yang tidak ditampilkan.</p>
            @endif
        </div>
    @endif

    @error('file_mahasiswa')
        <div class="rounded-[1.5rem] border border-rose-200 bg-rose-50 p-4 text-sm font-bold text-rose-700 shadow-card">
            {{ $message }}
        </div>
    @enderror
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" class="relative w-full md:w-96"><i class="fas fa-search absolute left-4 top-3.5 text-slate-400 text-sm"></i><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIM, KTM, telepon..." class="w-full pl-10 pr-4 py-2.5 bg-white border-none shadow-card rounded-2xl text-sm focus:outline-none focus:ring-2 focus:ring-brand-400"></form>
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('anggota.template') }}" class="bg-white border border-brand-100 text-brand-700 px-5 py-2.5 rounded-xl hover:bg-brand-50 shadow-card flex items-center justify-center font-semibold text-sm"><i class="fas fa-file-csv mr-2"></i>Template Import</a>
            <a href="{{ route('anggota.create') }}" class="bg-brand-600 text-white px-5 py-2.5 rounded-xl hover:bg-brand-700 shadow-md flex items-center justify-center font-semibold text-sm"><i class="fas fa-user-plus mr-2"></i>Tambah Mahasiswa</a>
        </div>
    </div>

    <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-5 items-center">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900 mb-2"><i class="fas fa-upload text-brand-600 mr-2"></i>Import Data Mahasiswa</h3>
                <p class="text-sm text-slate-500 font-semibold leading-relaxed">Upload file <strong>CSV/XLS/XLSX</strong> cukup berisi kolom wajib <span class="font-mono text-slate-700">nama</span>, <span class="font-mono text-slate-700">nim</span>, <span class="font-mono text-slate-700">kelas</span>, dan <span class="font-mono text-slate-700">program_studi</span>. Urutan kolom bebas, tetapi nama header harus sesuai. Sistem otomatis mengisi <span class="font-mono">nomor_ktm</span> dan <span class="font-mono">kode_ktm</span> dari NIM untuk validasi scan KTM/OCR.</p>
                <p class="text-xs text-slate-400 font-bold mt-2">Kolom alamat, no_telp, fakultas, dan status mahasiswa bersifat opsional. Jika tidak ada, sistem memakai nilai default.</p>
            </div>
            <form action="{{ route('anggota.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 lg:w-[34rem]">
                @csrf
                <input type="file" name="file_mahasiswa" accept=".csv,.txt,.xls,.xlsx" required class="flex-1 rounded-2xl bg-slate-50 border border-slate-200 px-4 py-3 text-sm font-semibold">
                <button class="rounded-2xl bg-brand-600 text-white px-6 py-3 font-extrabold hover:bg-brand-700"><i class="fas fa-file-import mr-2"></i>Import</button>
            </form>
        </div>
    </div>
    <div class="bg-white rounded-[1.5rem] shadow-card border border-slate-100/50 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-slate-50 text-slate-400 text-xs uppercase tracking-wider font-bold border-b border-slate-100"><tr><th class="py-4 px-6">Profil Mahasiswa</th><th class="py-4 px-6">Akademik</th><th class="py-4 px-6">Kelas</th><th class="py-4 px-6">Status</th><th class="py-4 px-6 text-right">Tindakan</th></tr></thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($anggota as $m)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-4 px-6"><div class="flex items-center space-x-3"><div class="w-11 h-11 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center text-sm font-extrabold">{{ strtoupper(substr($m->nama,0,1)) }}</div><div><p class="font-bold text-slate-800 text-sm">{{ $m->nama }}</p><p class="text-xs text-slate-400">{{ $m->no_telp }}</p><p class="text-[11px] text-slate-400 max-w-[220px] truncate">{{ $m->alamat }}</p></div></div></td>
                            <td class="py-4 px-6"><p class="font-bold text-slate-800">{{ $m->nim ?? '-' }}</p><p class="text-xs text-slate-400">{{ $m->program_studi ?? '-' }}</p></td>
                            <td class="py-4 px-6"><p class="font-bold text-slate-800">{{ $m->kelas ?? '-' }}</p><p class="text-[11px] text-slate-400">Kode KTM: {{ $m->kode_ktm ?? $m->nim ?? '-' }}</p></td>
                            <td class="py-4 px-6">@if(($m->status_mahasiswa ?? 'aktif') === 'aktif')<span class="px-2.5 py-1 bg-emerald-50 text-emerald-600 text-xs font-bold rounded-lg">Aktif</span>@else<span class="px-2.5 py-1 bg-rose-50 text-rose-600 text-xs font-bold rounded-lg">Nonaktif</span>@endif</td>
                            <td class="py-4 px-6 text-right"><div class="flex justify-end gap-2"><a href="{{ route('anggota.edit',$m->id) }}" class="px-3 py-2 bg-brand-50 text-brand-600 rounded-xl text-xs font-bold hover:bg-brand-100">Edit</a><form action="{{ route('anggota.destroy',$m->id) }}" method="POST" onsubmit="return confirm('Hapus mahasiswa ini?')">@csrf @method('DELETE')<button class="px-3 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold hover:bg-rose-100">Hapus</button></form></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 px-6 text-center text-slate-400 font-semibold">Data mahasiswa belum tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $anggota->links() }}</div>
    </div>
</div>
@endsection
