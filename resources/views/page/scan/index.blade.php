@extends('layouts.app')
@section('title','Scan KTM')
@section('page_title','Scan KTM Mahasiswa')
@section('page_description','Halaman simulasi scan KTM untuk mencari mahasiswa sebelum transaksi peminjaman.')
@section('content')
<div class="grid grid-cols-1 xl:grid-cols-[1fr_22rem] gap-6">
    <section class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-8">
        <div class="rounded-3xl bg-gradient-to-br from-brand-600 to-indigo-500 text-white p-8 mb-6 relative overflow-hidden"><div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div><h2 class="text-2xl font-extrabold mb-2">Scan KTM untuk Memulai</h2><p class="text-brand-100 text-sm max-w-xl">Gunakan barcode scanner USB atau ketik manual kode KTM/NIM. Setelah data valid, lanjutkan ke form peminjaman.</p></div>
        <div class="rounded-2xl bg-surface border border-brand-100 p-5"><label class="block text-xs font-bold text-slate-500 mb-2 uppercase">Kode KTM / NIM / Barcode</label><div class="flex gap-3"><input type="text" id="scanCode" placeholder="Scan di sini..." autofocus class="flex-1 bg-white border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-brand-500 outline-none"><button onclick="scanMember()" class="px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700"><i class="fas fa-id-card mr-2"></i>Scan</button></div></div>
        <div id="result" class="mt-6 rounded-2xl bg-slate-50 border border-slate-100 p-6 text-slate-500 font-semibold">Belum ada hasil scan.</div>
    </section>
    <aside class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-6 h-fit"><h3 class="font-extrabold text-slate-800 mb-4">Flow Scan KTM</h3><ol class="space-y-4 text-sm">@foreach(['Mahasiswa menyerahkan KTM','Scanner membaca kode KTM/NIM','Sistem mencocokkan database mahasiswa','Jika aktif, transaksi dapat dibuat','Jika tidak ditemukan, data mahasiswa harus ditambah'] as $i=>$s)<li class="flex gap-3"><span class="w-7 h-7 rounded-xl bg-brand-50 text-brand-600 flex items-center justify-center text-xs font-extrabold">{{ $i+1 }}</span><span class="text-slate-600 font-semibold">{{ $s }}</span></li>@endforeach</ol></aside>
</div>
@endsection
@push('scripts')
<script>
const members=@json($anggota->map(fn($m)=>['id'=>$m->id,'nama'=>$m->nama,'nim'=>$m->nim ?? '', 'nomor_ktm'=>$m->nomor_ktm ?? '', 'kode_ktm'=>$m->kode_ktm ?? '', 'program_studi'=>$m->program_studi ?? '', 'status'=>$m->status_mahasiswa ?? 'aktif']));
function scanMember(){const code=document.getElementById('scanCode').value.trim().toLowerCase();const r=document.getElementById('result');if(!code){r.innerHTML='<span class="text-rose-600">Kode masih kosong.</span>';return;}const m=members.find(x=>[x.nim,x.nomor_ktm,x.kode_ktm].filter(Boolean).map(v=>String(v).toLowerCase()).includes(code));if(!m){r.innerHTML='<div class="text-rose-600 font-bold"><i class="fas fa-circle-exclamation mr-2"></i>Mahasiswa tidak ditemukan. Tambahkan data mahasiswa terlebih dahulu.</div>';return;}const active=m.status==='aktif';r.innerHTML=`<div class="flex flex-col md:flex-row md:items-center justify-between gap-4"><div><p class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-1">Data ditemukan</p><h3 class="text-xl font-extrabold text-slate-800">${m.nama}</h3><p class="text-sm text-slate-500">NIM: ${m.nim || '-'} · KTM: ${m.nomor_ktm || '-'}</p><p class="text-sm text-slate-500">${m.program_studi || '-'} · Status: <span class="font-bold ${active?'text-emerald-600':'text-rose-600'}">${m.status}</span></p></div>${active?`<a href="{{ route('loans.create') }}?anggota_id=${m.id}" class="px-5 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700"><i class="fas fa-arrow-right mr-2"></i>Lanjut Peminjaman</a>`:'<span class="px-4 py-2 bg-rose-50 text-rose-600 rounded-xl text-xs font-bold">Transaksi ditolak</span>'}</div>`;}
document.getElementById('scanCode').addEventListener('keydown',e=>{if(e.key==='Enter'){e.preventDefault();scanMember();}});
</script>
@endpush
