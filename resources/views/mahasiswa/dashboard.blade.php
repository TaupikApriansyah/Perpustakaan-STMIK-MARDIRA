<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa | Perpustakaan STMIK Mardira Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"','sans-serif'] }, colors: { brand:{50:'#fff7ed',100:'#ffedd5',500:'#b45309',600:'#9f1d24',700:'#7f151b',900:'#3b0a0c'}, surface:'#f8f7fb' }, boxShadow:{card:'0 4px 20px -2px rgba(159,29,36,.06)', soft:'0 10px 40px -10px rgba(159,29,36,.10)'} } } }
    </script>
</head>
<body class="min-h-screen bg-surface font-sans text-slate-700">
    <div class="max-w-7xl mx-auto px-5 md:px-8 py-6 md:py-10">
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/stmik-mardira-logo.jpg') }}" alt="Perpustakaan STMIK Mardira Indonesia" class="h-14 w-auto">
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Dashboard Mahasiswa</h1>
                    <p class="text-sm text-slate-500 font-semibold">Scan KTM berhasil — dashboard peminjaman dan absensi</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('mahasiswa.katalog') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-100 text-brand-700 font-bold hover:bg-brand-50 shadow-card"><i class="fas fa-book mr-2"></i>Katalog Buku</a>
                <form action="{{ route('mahasiswa.logout') }}" method="POST">
                    @csrf
                    <button class="px-5 py-3 rounded-2xl bg-white border border-slate-100 text-slate-500 font-bold hover:text-rose-600 shadow-card"><i class="fas fa-sign-out-alt mr-2"></i>Keluar</button>
                </form>
            </div>
        </header>

        @if(session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-100 px-5 py-4 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-100 px-5 py-4 text-sm font-semibold text-rose-700">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-100 px-5 py-4 text-sm font-semibold text-rose-700">{{ $errors->first() }}</div>
        @endif

        @php
            $aktif = $loans->where('status','dipinjam')->count();
            $selesai = $loans->where('status','dikembalikan')->count();
            $denda = $loans->sum('denda');
        @endphp

        <section class="grid grid-cols-1 lg:grid-cols-[1fr_22rem] gap-6 mb-8">
            <div class="rounded-[2rem] bg-gradient-to-br from-brand-600 to-indigo-500 p-8 md:p-10 text-white shadow-soft relative overflow-hidden">
                <div class="absolute -top-16 -right-16 w-60 h-60 bg-white/10 rounded-full blur-3xl"></div>
                <p class="text-brand-100 font-bold text-sm uppercase tracking-wider mb-3">Profil Mahasiswa</p>
                <h2 class="text-3xl md:text-4xl font-extrabold mb-4">{{ $mahasiswa->nama }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-sm relative z-10">
                    <div class="rounded-2xl bg-white/10 border border-white/10 p-4"><span class="block text-white/60 text-xs font-bold uppercase mb-1">NIM</span><strong>{{ $mahasiswa->nim ?: '-' }}</strong></div>
                    <div class="rounded-2xl bg-white/10 border border-white/10 p-4"><span class="block text-white/60 text-xs font-bold uppercase mb-1">Program Studi</span><strong>{{ $mahasiswa->program_studi ?: '-' }}</strong></div>
                    <div class="rounded-2xl bg-white/10 border border-white/10 p-4"><span class="block text-white/60 text-xs font-bold uppercase mb-1">Kelas</span><strong>{{ $mahasiswa->kelas ?: '-' }}</strong></div>
                    <div class="rounded-2xl bg-white/10 border border-white/10 p-4"><span class="block text-white/60 text-xs font-bold uppercase mb-1">Status</span><strong>{{ strtoupper($mahasiswa->status_mahasiswa ?? 'aktif') }}</strong></div>
                </div>
            </div>
            <aside class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
                <h3 class="font-extrabold text-slate-900 mb-4">Ringkasan</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between rounded-2xl bg-brand-50 p-4"><span class="text-sm font-bold text-slate-600">Pinjaman Aktif</span><strong class="text-brand-700">{{ $aktif }}</strong></div>
                    <div class="flex items-center justify-between rounded-2xl bg-emerald-50 p-4"><span class="text-sm font-bold text-slate-600">Selesai</span><strong class="text-emerald-700">{{ $selesai }}</strong></div>
                    <div class="flex items-center justify-between rounded-2xl bg-brand-50 p-4"><span class="text-sm font-bold text-slate-600">Total Denda</span><strong class="text-brand-700">Rp {{ number_format($denda,0,',','.') }}</strong></div>
                    <div class="rounded-2xl bg-slate-50 p-4 text-xs text-slate-500 font-semibold leading-relaxed">Denda otomatis: Rp2.000 per hari, maksimal Rp3.000 per transaksi.</div>
                </div>
            </aside>
        </section>

        <section class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
            <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-extrabold text-slate-900">Absensi Pengunjung Perpustakaan</h3>
                    <span class="text-xs font-bold text-slate-400">{{ $absensiBulanIni->count() }} absen bulan ini</span>
                </div>
                <form action="{{ route('mahasiswa.absensi.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="rounded-2xl bg-brand-50 border border-brand-100 p-5">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-2xl bg-white text-brand-600 flex items-center justify-center shadow-card"><i class="fas fa-id-card"></i></div>
                            <div>
                                <p class="text-xs font-extrabold text-brand-700 uppercase tracking-wider mb-1">Tervalidasi dari Scan KTM</p>
                                <h4 class="font-extrabold text-slate-900">{{ $mahasiswa->nama }}</h4>
                                <p class="text-sm text-slate-500 font-semibold">{{ $mahasiswa->nim ?: '-' }} · {{ $mahasiswa->kelas ?: '-' }} · {{ $mahasiswa->program_studi ?: '-' }}</p>
                                <p class="text-xs text-slate-400 font-semibold mt-2">Tidak perlu mengisi NIM, nama, atau program studi. Sistem memakai data mahasiswa yang sudah cocok setelah KTM discan saat login.</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-slate-500 uppercase mb-2">Foto Verifikasi Opsional</label>
                        <input type="file" name="foto_verifikasi" accept="image/*" class="w-full rounded-2xl bg-slate-50 border border-slate-200 px-4 py-3 text-sm font-semibold">
                        <p class="mt-2 text-xs text-slate-400 font-semibold">Foto bersifat opsional. Absensi utama tetap divalidasi dari hasil scan KTM dan data mahasiswa di database.</p>
                    </div>
                    <button class="w-full rounded-2xl bg-brand-600 text-white py-3 font-extrabold hover:bg-brand-700"><i class="fas fa-clipboard-check mr-2"></i>Absen Masuk Perpustakaan</button>
                </form>
            </div>

            <div class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-lg font-extrabold text-slate-900">Pilih Buku untuk Dipinjam</h3>
                    <a href="{{ route('mahasiswa.katalog') }}" class="text-xs font-extrabold text-brand-600 hover:underline">Lihat semua</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-h-[31rem] overflow-y-auto pr-1">
                    @forelse($books as $book)
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 flex flex-col">
                            <div class="w-12 h-12 rounded-2xl bg-brand-100 text-brand-600 flex items-center justify-center mb-3"><i class="fas fa-book"></i></div>
                            <h4 class="font-extrabold text-slate-800 leading-snug">{{ $book->judul }}</h4>
                            <p class="text-xs text-slate-400 mt-1">{{ $book->penulis }} · {{ $book->category?->nama ?? 'Belum berkategori' }}</p>
                            <p class="text-xs font-bold mt-2 {{ $book->jumlah_eksemplar > 0 ? 'text-emerald-600' : 'text-rose-600' }}">Stok: {{ $book->jumlah_eksemplar }}</p>
                            <form action="{{ route('mahasiswa.peminjaman.store') }}" method="POST" class="mt-4 flex gap-2">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                <input type="number" name="jumlah" value="1" min="1" max="3" class="w-20 rounded-xl bg-white border border-slate-200 px-3 py-2 text-sm font-bold">
                                <button class="flex-1 rounded-xl bg-brand-600 text-white text-xs font-extrabold hover:bg-brand-700 disabled:opacity-50" {{ $book->jumlah_eksemplar <= 0 ? 'disabled' : '' }}><i class="fas fa-hand-holding mr-1"></i>Pinjam</button>
                            </form>
                        </div>
                    @empty
                        <div class="md:col-span-2 rounded-2xl bg-slate-50 border border-slate-100 p-6 text-center text-sm font-semibold text-slate-400">Belum ada buku di katalog.</div>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-extrabold text-slate-900">Peminjaman dan Pengembalian Buku</h3>
                <span class="text-xs font-bold text-slate-400">{{ $loans->count() }} transaksi</span>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @forelse($loans as $loan)
                    <div class="rounded-2xl border border-slate-100 p-4 bg-slate-50/60">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-extrabold text-slate-800">TRX-{{ str_pad($loan->id, 5, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-xs text-slate-400 font-semibold">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-xl text-xs font-extrabold {{ $loan->status === 'dipinjam' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">{{ strtoupper($loan->status) }}</span>
                        </div>
                        <ul class="mt-3 text-sm text-slate-600 space-y-1">
                            @foreach($loan->Details as $detail)
                                <li><i class="fas fa-book text-brand-500 mr-2"></i>{{ $detail->book->judul ?? '-' }} <span class="text-slate-400">x{{ $detail->jumlah }}</span></li>
                            @endforeach
                        </ul>
                        @if($loan->denda > 0)
                            <p class="mt-3 text-sm font-bold text-rose-600">Denda: Rp {{ number_format($loan->denda,0,',','.') }}</p>
                        @endif
                        @if($loan->status === 'dipinjam')
                            <form action="{{ route('mahasiswa.pengembalian.store', $loan->id) }}" method="POST" class="mt-4" onsubmit="return confirm('Proses pengembalian buku ini?')">
                                @csrf
                                @method('PATCH')
                                <button class="w-full rounded-xl bg-emerald-600 text-white py-2.5 text-sm font-extrabold hover:bg-emerald-700"><i class="fas fa-rotate-left mr-2"></i>Kembalikan Buku</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="lg:col-span-2 rounded-2xl bg-slate-50 border border-slate-100 p-6 text-center text-sm font-semibold text-slate-400">Belum ada riwayat peminjaman.</div>
                @endforelse
            </div>
        </section>
    </div>
</body>
</html>
