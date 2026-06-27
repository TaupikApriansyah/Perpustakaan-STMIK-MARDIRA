@extends('layouts.app')
@section('title','Buat Peminjaman')
@section('page_title','Buat Transaksi Peminjaman')
@section('page_description','Pilih mahasiswa valid, pilih buku, validasi stok, lalu simpan transaksi peminjaman.')
@section('content')
@php
    $membersJson = $anggota->map(function ($m) {
        return [
            'id' => $m->id,
            'nama' => $m->nama,
            'nim' => $m->nim ?? '',
            'nomor_ktm' => $m->nomor_ktm ?? '',
            'program_studi' => $m->program_studi ?? '',
            'kelas' => $m->kelas ?? '',
            'fakultas' => $m->fakultas ?? '',
            'status' => $m->status_mahasiswa ?? 'aktif',
        ];
    })->values();
    $booksJson = $books->map(function ($b) {
        return [
            'id' => $b->id,
            'judul' => $b->judul,
            'stok' => $b->jumlah_eksemplar,
        ];
    })->values();
@endphp
<form action="{{ route('loans.store') }}" method="POST" class="grid grid-cols-1 xl:grid-cols-[1fr_22rem] gap-6">
    @csrf
    <div class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-6 sm:p-8 space-y-6 min-w-0">
        <div class="rounded-2xl bg-surface border border-brand-100 p-5">
            <label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Cari Mahasiswa berdasarkan NIM atau Nama</label>
            <div class="flex flex-col sm:flex-row gap-3">
                <input type="text" id="studentSearch" placeholder="Ketik NIM atau nama mahasiswa" class="flex-1 bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-brand-500 outline-none" autofocus>
                <button type="button" onclick="findMemberByData()" class="px-5 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700"><i class="fas fa-search mr-2"></i>Cari</button>
            </div>
            <p class="text-xs text-slate-400 mt-2">Mahasiswa dianggap valid apabila NIM dan nama sudah tersimpan di database mahasiswa.</p>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Mahasiswa</label>
            <select name="anggota_id" id="anggotaSelect" required onchange="selectMember(this.value)" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                <option value="">-- Pilih mahasiswa --</option>
                @foreach($anggota as $m)
                    <option value="{{ $m->id }}">{{ $m->nama }}{{ $m->nim ? ' - '.$m->nim : '' }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Tanggal Pinjam</label><input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
            <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Batas Kembali</label><input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', now()->addDays(7)->format('Y-m-d')) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
        </div>
        <div>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-3">
                <h3 class="font-extrabold text-slate-800">Daftar Buku Dipinjam</h3>
                <button type="button" onclick="addBookRow()" class="px-3 py-2 bg-brand-50 text-brand-600 rounded-xl text-xs font-bold"><i class="fas fa-plus mr-1"></i>Tambah Baris</button>
            </div>
            <div id="bookRows" class="space-y-3"></div>
        </div>
        @if($errors->any())<div class="rounded-2xl bg-rose-50 border border-rose-100 p-4 text-sm text-rose-700"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
        <div class="flex flex-col sm:flex-row gap-3"><button type="submit" class="px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 shadow-md">Simpan Transaksi</button><a href="{{ route('loans.index') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50 text-center">Kembali</a></div>
    </div>
    <aside class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-6 h-fit">
        <h3 class="font-extrabold text-slate-800 mb-4"><i class="fas fa-id-card text-brand-600 mr-2"></i>Data Mahasiswa</h3>
        <div id="memberCard" class="rounded-2xl bg-surface p-5 border border-slate-100 text-sm text-slate-500">Belum ada mahasiswa dipilih.</div>
        <div class="mt-5 rounded-2xl bg-brand-50 p-5 text-xs text-brand-800 leading-relaxed"><strong>Catatan:</strong> Jika mahasiswa tidak ditemukan, tambahkan data mahasiswa terlebih dahulu pada menu Data Mahasiswa.</div>
    </aside>
</form>
@endsection
@push('scripts')
<script>
const members = {!! json_encode($membersJson, JSON_UNESCAPED_UNICODE) !!};
const books = {!! json_encode($booksJson, JSON_UNESCAPED_UNICODE) !!};
function memberTemplate(m){return `<div class="space-y-2"><div class="w-12 h-12 rounded-full bg-brand-100 text-brand-700 flex items-center justify-center font-extrabold">${String(m.nama || '?').substring(0,1).toUpperCase()}</div><p class="font-extrabold text-slate-800">${m.nama || '-'}</p><p>NIM: <strong>${m.nim || '-'}</strong></p><p>KTM: <strong>${m.nomor_ktm || '-'}</strong></p><p>Prodi: ${m.program_studi || '-'}</p><p>Kelas: ${m.kelas || '-'}</p><p>Status: <span class="px-2 py-1 rounded-lg text-xs font-bold ${m.status==='aktif'?'bg-emerald-50 text-emerald-600':'bg-rose-50 text-rose-600'}">${m.status}</span></p></div>`}
function selectMember(id){const m=members.find(x=>String(x.id)===String(id));document.getElementById('memberCard').innerHTML=m?memberTemplate(m):'Belum ada mahasiswa dipilih.';}
function findMemberByData(){const keyword=document.getElementById('studentSearch').value.trim().toLowerCase();if(!keyword)return;const m=members.find(x=>String(x.nim).toLowerCase()===keyword || String(x.nama).toLowerCase().includes(keyword));if(!m){document.getElementById('memberCard').innerHTML='<div class="text-rose-600 font-bold"><i class="fas fa-circle-exclamation mr-2"></i>Mahasiswa tidak ditemukan.</div>';return;}document.getElementById('anggotaSelect').value=m.id;selectMember(m.id);}
document.getElementById('studentSearch').addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();findMemberByData();}});
function bookOptions(){return books.map(b=>`<option value="${b.id}">${b.judul} — Stok ${b.stok}</option>`).join('')}
function addBookRow(){const row=document.createElement('div');row.className='grid grid-cols-1 sm:grid-cols-[1fr_7rem_3rem] gap-3 items-center';row.innerHTML=`<select name="book_id[]" required class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"><option value="">-- Pilih Buku --</option>${bookOptions()}</select><input type="number" name="jumlah[]" min="1" value="1" required class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"><button type="button" onclick="this.parentElement.remove()" class="h-11 rounded-xl bg-rose-50 text-rose-600"><i class="fas fa-trash"></i></button>`;document.getElementById('bookRows').appendChild(row)}
addBookRow();
</script>
@endpush
