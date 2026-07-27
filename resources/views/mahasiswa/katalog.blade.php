<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku Mahasiswa | Perpustakaan STMIK Mardira Indonesia</title>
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
            <div class="flex items-center gap-4">
                <img src="{{ asset('assets/stmik-mardira-logo.jpg') }}" alt="Perpustakaan STMIK Mardira Indonesia" class="h-14 w-auto hidden sm:block">
                <div>
                <h1 class="text-3xl font-extrabold text-slate-900">Katalog Buku</h1>
                <p class="text-sm text-slate-500 font-semibold mt-1">Pilih buku yang tersedia untuk dipinjam oleh mahasiswa.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('mahasiswa.dashboard') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-100 text-brand-700 font-bold hover:bg-brand-50 shadow-card"><i class="fas fa-arrow-left mr-2"></i>Dashboard</a>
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

        <section class="rounded-[2rem] bg-white p-6 shadow-card border border-slate-100 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-[1fr_14rem_auto] gap-3">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-4 top-3.5 text-slate-400"></i>
                    <input name="search" value="{{ request('search') }}" placeholder="Cari judul, penulis, NIM, prodi, atau kategori..." class="w-full pl-11 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 font-semibold focus:outline-none focus:ring-2 focus:ring-brand-300">
                </div>
                <select name="category_id" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 font-semibold text-slate-500 focus:outline-none focus:ring-2 focus:ring-brand-300">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->nama }}</option>
                    @endforeach
                </select>
                <button class="px-6 py-3 rounded-2xl bg-brand-600 text-white font-extrabold hover:bg-brand-700">Cari Buku</button>
            </form>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse($books as $book)
                <article class="rounded-[1.75rem] bg-white border border-slate-100 shadow-card p-5 flex flex-col">
                    <div class="h-44 rounded-3xl overflow-hidden bg-brand-50 mb-5 border border-brand-100">
                        <img src="{{ $book->cover_url ?: asset('assets/book-catalog-hero.jpg') }}" alt="{{ $book->judul }}" class="w-full h-full object-cover">
                    </div>
                    <h2 class="font-extrabold text-slate-900 leading-tight">{{ $book->judul }}</h2>
                    <p class="text-xs text-slate-400 font-semibold mt-1">{{ $book->penulis ?: '-' }}</p>
                    @if($book->nim || $book->program_studi)
                        <p class="mt-1 text-xs font-bold text-brand-700">
                            @if($book->nim)NIM {{ $book->nim }}@endif
                            @if($book->nim && $book->program_studi) · @endif
                            @if($book->program_studi){{ $book->program_studi }}@endif
                        </p>
                    @endif
                    <div class="mt-4 flex flex-wrap gap-2 text-xs font-bold">
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-500">{{ $book->category?->nama ?? 'Belum berkategori' }}</span>
                        <span class="px-3 py-1 rounded-full {{ $book->jumlah_eksemplar > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">Stok {{ $book->jumlah_eksemplar }}</span>
                    </div>
                    <form action="{{ route('mahasiswa.peminjaman.store') }}" method="POST" class="mt-5 flex gap-2">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <input type="number" name="jumlah" value="1" min="1" max="3" class="w-20 rounded-xl bg-slate-50 border border-slate-200 px-3 py-2 text-sm font-bold">
                        <button class="flex-1 rounded-xl bg-brand-600 text-white text-sm font-extrabold hover:bg-brand-700 disabled:opacity-50" {{ $book->jumlah_eksemplar <= 0 ? 'disabled' : '' }}>Pinjam</button>
                    </form>
                </article>
            @empty
                <div class="col-span-full rounded-[2rem] bg-white border border-slate-100 p-10 text-center text-slate-400 font-bold shadow-card">Buku tidak ditemukan.</div>
            @endforelse
        </section>

        <div class="mt-8">
            {{ $books->links() }}
        </div>
    </div>
</body>
</html>
