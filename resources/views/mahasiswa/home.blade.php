<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perpustakaan STMIK Mardira Indonesia</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              maroon: '#5B1919',
              maroonHover: '#441111',
              creamBg: '#FAF6F0',
              creamCard: '#FFFFFF',
              accentGold: '#D3A261',
              accentGoldHover: '#BE8E4D',
              footerBg: '#EFEAE0'
            }
          },
          fontFamily: { sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'] },
          boxShadow: { card: '0 18px 45px -30px rgba(91,25,25,.35)' }
        }
      }
    }
  </script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <style>
    ::-webkit-scrollbar{width:6px;height:6px}::-webkit-scrollbar-track{background:#FAF6F0}::-webkit-scrollbar-thumb{background:#D3A261;border-radius:3px}::-webkit-scrollbar-thumb:hover{background:#5B1919}
    .line-clamp-1{overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical}.line-clamp-2{overflow:hidden;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical}.line-clamp-3{overflow:hidden;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical}
    .slider-track{transition:transform .6s cubic-bezier(.2,.8,.2,1)}
    .page-section{scroll-margin-top:92px}
  </style>
</head>
<body class="bg-brand-creamBg text-slate-800 font-sans min-h-screen flex flex-col selection:bg-brand-maroon selection:text-white">
@php
  $isMahasiswaLogin = session()->has('mahasiswa_id') && isset($mahasiswa) && $mahasiswa;
  $activeLoans = ($loans ?? collect())->where('status','dipinjam');
  $overdueLoans = $activeLoans->filter(fn($loan) => $loan->terlambat_hari > 0);
  $booksCollection = ($books ?? collect())->values();
  $featuredCollection = (($featuredBooks ?? collect())->count() ? $featuredBooks : $booksCollection)->values();
  $attendanceAll = ($absensiSemua ?? collect())->values();
  $attendanceMonth = ($absensiBulanIni ?? collect())->values();
@endphp

<header class="sticky top-0 z-40 bg-brand-creamBg/90 backdrop-blur-md border-b border-brand-accentGold/20 px-4 lg:px-16 py-4">
  <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
    <a href="{{ route('mahasiswa.home') }}" class="flex items-center gap-3 min-w-0">
      <img src="{{ asset('assets/stmik-mardira-logo.jpg') }}" alt="Logo STMIK Mardira Indonesia" class="w-10 h-10 rounded-lg bg-white object-contain p-1 border border-brand-accentGold/20 shadow-sm shrink-0">
      <div class="min-w-0">
        <span class="block font-bold text-lg text-brand-maroon leading-tight tracking-wide truncate">Perpustakaan</span>
        <span class="block text-xs text-brand-accentGold font-semibold tracking-wider truncate">STMIK Mardira Indonesia</span>
      </div>
    </a>

    <nav class="hidden md:flex items-center gap-8 font-medium">
      <button type="button" onclick="showSection('beranda')" class="tab-btn active-tab text-brand-maroon border-b-2 border-brand-maroon pb-1 transition-all" id="tab-beranda">Beranda</button>
      <button type="button" onclick="showSection('katalog')" class="tab-btn text-slate-500 hover:text-brand-maroon pb-1 transition-all" id="tab-katalog">Katalog</button>
      <button type="button" onclick="showSection('layanan')" class="tab-btn text-slate-500 hover:text-brand-maroon pb-1 transition-all" id="tab-layanan">Layanan</button>
      <button type="button" onclick="showSection('kategori')" class="tab-btn text-slate-500 hover:text-brand-maroon pb-1 transition-all" id="tab-kategori">Kategori</button>
      @if($isMahasiswaLogin)
        <button type="button" onclick="showSection('aktivitas')" class="tab-btn text-slate-500 hover:text-brand-maroon pb-1 transition-all" id="tab-aktivitas">Aktivitas Saya</button>
      @endif
    </nav>

    <div class="flex items-center gap-3">
      <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2 text-brand-maroon focus:outline-none" aria-label="Menu">
        <i data-lucide="menu" class="w-6 h-6"></i>
      </button>
      @if($isMahasiswaLogin)
        <div class="hidden sm:block text-right leading-tight">
          <p class="text-xs font-extrabold text-brand-maroon">{{ $mahasiswa->nama }}</p>
          <p class="text-[11px] font-bold text-slate-500">{{ $mahasiswa->nim }}</p>
        </div>
        <form action="{{ route('mahasiswa.logout') }}" method="POST">
          @csrf
          <button class="bg-white border border-brand-accentGold/30 text-brand-maroon px-4 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-maroon/5 transition-colors">Keluar</button>
        </form>
      @else
        <a href="{{ route('mahasiswa.login') }}" class="bg-brand-maroon text-white px-5 py-2.5 rounded-xl font-bold text-sm hover:bg-brand-maroonHover transition-colors shadow-sm active:scale-95 flex items-center gap-2">
          Login Mahasiswa
        </a>
      @endif
    </div>
  </div>

  <div id="mobile-menu" class="hidden md:hidden mt-4 pt-4 border-t border-brand-accentGold/20 flex flex-col gap-2 font-medium">
    <button onclick="showSection('beranda'); toggleMobileMenu()" class="text-left py-2 px-3 rounded-lg hover:bg-brand-maroon/5 text-brand-maroon">Beranda</button>
    <button onclick="showSection('katalog'); toggleMobileMenu()" class="text-left py-2 px-3 rounded-lg hover:bg-brand-maroon/5 text-slate-600">Katalog</button>
    <button onclick="showSection('layanan'); toggleMobileMenu()" class="text-left py-2 px-3 rounded-lg hover:bg-brand-maroon/5 text-slate-600">Layanan</button>
    <button onclick="showSection('kategori'); toggleMobileMenu()" class="text-left py-2 px-3 rounded-lg hover:bg-brand-maroon/5 text-slate-600">Kategori</button>
    @if($isMahasiswaLogin)
      <button onclick="showSection('aktivitas'); toggleMobileMenu()" class="text-left py-2 px-3 rounded-lg hover:bg-brand-maroon/5 text-slate-600">Aktivitas Saya</button>
    @endif
  </div>
</header>

<main class="flex-grow max-w-7xl mx-auto w-full px-4 lg:px-16 py-8">
  @if(session('success'))
    <div class="mb-6 rounded-2xl border border-emerald-100 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-700">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="mb-6 rounded-2xl border border-rose-100 bg-rose-50 px-5 py-4 text-sm font-bold text-rose-700">{{ session('error') }}</div>
  @endif

  <section id="page-beranda" class="page-section space-y-14">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center bg-transparent py-4">
      <div class="lg:col-span-7 space-y-6">
        <span class="inline-block text-xs font-bold text-brand-accentGold uppercase tracking-widest bg-brand-accentGold/10 px-3 py-1 rounded-full">Layanan Perpustakaan Mahasiswa</span>
        <h1 class="text-4xl lg:text-5xl font-extrabold text-brand-maroon leading-tight tracking-tight">Temukan Buku <br><span class="text-brand-maroon">Berikutnya</span></h1>
        <p class="text-slate-600 leading-relaxed max-w-lg text-sm lg:text-base">Akses koleksi Perpustakaan STMIK Mardira Indonesia secara lebih mudah. Mahasiswa dapat menelusuri katalog, login menggunakan akun mahasiswa, mencatat kunjungan, meminjam buku, dan mengelola pengembalian.</p>
        <div class="flex flex-wrap gap-4 pt-2">
          <button type="button" onclick="showSection('katalog')" class="px-6 py-3 bg-brand-accentGold text-white font-bold rounded-xl hover:bg-brand-accentGoldHover transition-colors shadow-sm flex items-center gap-2"><span>Jelajahi Katalog</span><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
          @if($isMahasiswaLogin)
            <button type="button" onclick="showSection('aktivitas')" class="px-6 py-3 border-2 border-brand-maroon text-brand-maroon font-bold rounded-xl hover:bg-brand-maroon/5 transition-colors flex items-center gap-2"><span>Lihat Aktivitas Saya</span></button>
          @else
            <a href="{{ route('mahasiswa.login') }}" class="px-6 py-3 border-2 border-brand-maroon text-brand-maroon font-bold rounded-xl hover:bg-brand-maroon/5 transition-colors flex items-center gap-2"><span>Login Mahasiswa</span></a>
          @endif
        </div>
      </div>
      <div class="lg:col-span-5">
        <div class="relative w-full aspect-[4/3] rounded-3xl overflow-hidden shadow-md border border-brand-accentGold/20 bg-white">
          <div id="hero-ad-track" class="flex h-full transition-transform duration-700">
            @forelse($featuredCollection as $book)
              <div class="min-w-full h-full relative overflow-hidden bg-gradient-to-br from-brand-maroon via-brand-maroon/90 to-brand-accentGold/70">
                <div class="absolute -top-14 -right-10 w-36 h-36 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-10 -left-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute top-5 right-5 h-14 w-14 rounded-2xl border border-white/20 bg-white/10 backdrop-blur-sm flex items-center justify-center text-white/80">
                  <i data-lucide="book-open" class="w-8 h-8"></i>
                </div>
                <div class="absolute left-5 right-5 bottom-5 text-white">
                  <p class="text-xs font-bold uppercase tracking-wider text-brand-accentGold">Rekomendasi Perpustakaan</p>
                  <h3 class="mt-1 text-xl font-extrabold leading-tight line-clamp-2">{{ $book->judul }}</h3>
                  <p class="mt-1 text-xs opacity-90">{{ $book->penulis ?: 'Penulis belum tersedia' }} • Stok {{ $book->jumlah_eksemplar }}</p>
                  @if($book->nim || $book->program_studi)
                    <p class="mt-1 text-[11px] font-semibold text-white/90">
                      @if($book->nim)NIM {{ $book->nim }}@endif
                      @if($book->nim && $book->program_studi) • @endif
                      @if($book->program_studi){{ $book->program_studi }}@endif
                    </p>
                  @endif
                </div>
              </div>
            @empty
              <div class="min-w-full h-full relative overflow-hidden bg-gradient-to-br from-brand-maroon via-brand-maroon/90 to-brand-accentGold/70">
                <div class="absolute -top-14 -right-10 w-36 h-36 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute -bottom-10 -left-8 w-32 h-32 rounded-full bg-white/10 blur-2xl"></div>
                <div class="absolute top-5 right-5 h-14 w-14 rounded-2xl border border-white/20 bg-white/10 backdrop-blur-sm flex items-center justify-center text-white/80">
                  <i data-lucide="library" class="w-8 h-8"></i>
                </div>
                <div class="absolute left-5 right-5 bottom-5 text-white">
                  <p class="text-xs font-bold uppercase tracking-wider text-brand-accentGold">Perpustakaan STMIK Mardira</p>
                  <h3 class="mt-1 text-xl font-extrabold">Koleksi buku akan tampil di sini</h3>
                  <p class="mt-1 text-xs opacity-90">Admin dapat menambahkan buku dan cover melalui menu Katalog Buku.</p>
                </div>
              </div>
            @endforelse
          </div>
          <div id="hero-ad-dots" class="absolute bottom-3 left-0 right-0 flex justify-center gap-2"></div>
        </div>
      </div>
    </div>

    <div class="space-y-6">
      <div class="flex items-center justify-between border-b border-brand-accentGold/10 pb-4">
        <h2 class="text-2xl font-bold text-brand-maroon">Rekomendasi Buku</h2>
        <button type="button" onclick="showSection('katalog')" class="text-brand-maroon hover:text-brand-accentGold font-bold text-sm flex items-center gap-1"><span>Lihat katalog</span><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
      </div>

      <div class="relative overflow-hidden">
        <div id="recommendation-track" class="slider-track flex gap-6">
          @forelse($featuredCollection as $book)
            <div class="recommendation-slide min-w-full sm:min-w-[calc(50%-12px)] lg:min-w-[calc(33.333%-16px)]">
              @include('mahasiswa.partials.book-card', ['book' => $book, 'isMahasiswaLogin' => $isMahasiswaLogin])
            </div>
          @empty
            <div class="min-w-full rounded-2xl bg-white/60 border border-dashed border-brand-accentGold/30 p-8 text-center text-sm font-semibold text-slate-500">Belum ada buku yang tersedia. Admin dapat menambahkan buku melalui halaman Katalog Buku.</div>
          @endforelse
        </div>
        <div id="recommendation-dots" class="mt-5 flex items-center justify-center gap-2"></div>
      </div>
    </div>

    <div class="space-y-6">
      <div class="flex items-center justify-between border-b border-brand-accentGold/10 pb-4">
        <h2 class="text-2xl font-bold text-brand-maroon">Kategori</h2>
        <button type="button" onclick="showSection('kategori')" class="text-brand-maroon hover:text-brand-accentGold font-bold text-sm flex items-center gap-1"><span>Lihat semua</span><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
      </div>
      @if(($categories ?? collect())->count())
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
          @foreach($categories->take(8) as $category)
            <button type="button" onclick="showSection('katalog')" class="bg-white/70 border border-brand-accentGold/20 rounded-2xl p-5 text-center hover:border-brand-maroon transition-colors">
              <i data-lucide="book-open" class="w-7 h-7 mx-auto text-brand-accentGold mb-3"></i>
              <span class="text-sm font-extrabold text-brand-maroon">{{ $category->nama }}</span>
            </button>
          @endforeach
        </div>
      @else
        <div class="bg-white/40 border border-dashed border-brand-accentGold/30 rounded-2xl p-8 text-center"><p class="text-sm text-slate-500 font-medium">Kategori masih kosong.<br>Admin dapat menambahkan kategori melalui menu Kategori Buku.</p></div>
      @endif
    </div>
  </section>

  <section id="page-katalog" class="page-section hidden space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-brand-accentGold/10 pb-6">
      <div>
        <h1 class="text-3xl font-bold text-brand-maroon">Katalog Koleksi Buku</h1>
        <p class="text-slate-500 text-sm mt-1">Pilih buku yang tersedia. Jika belum login, sistem akan mengarahkan ke halaman login mahasiswa.</p>
      </div>
      <div class="relative w-full md:w-80">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400"><i data-lucide="search" class="w-4 h-4"></i></span>
        <input type="text" id="katalog-search-input" onkeyup="filterKatalog()" placeholder="Cari judul, penulis, NIM, prodi, atau kategori..." class="w-full pl-10 pr-4 py-2 border border-brand-accentGold/30 rounded-xl bg-white text-sm focus:outline-none focus:border-brand-maroon">
      </div>
    </div>
    <div id="katalog-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
      @forelse($booksCollection as $book)
        <div class="book-search-item" data-search="{{ strtolower($book->judul.' '.$book->penulis.' '.$book->nim.' '.$book->program_studi.' '.$book->kategori_label) }}">
          @include('mahasiswa.partials.book-card', ['book' => $book, 'isMahasiswaLogin' => $isMahasiswaLogin])
        </div>
      @empty
        <div class="col-span-full rounded-2xl bg-white/60 border border-dashed border-brand-accentGold/30 p-8 text-center text-sm font-semibold text-slate-500">Katalog buku belum tersedia.</div>
      @endforelse
    </div>
  </section>

  <section id="page-layanan" class="page-section hidden space-y-8">
    <div>
      <h1 class="text-3xl font-bold text-brand-maroon">Layanan Mandiri Perpustakaan</h1>
      <p class="text-slate-500 text-sm mt-1">Semua tombol di halaman ini terhubung ke proses sistem yang aktif.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white border border-brand-accentGold/20 rounded-2xl p-6 flex flex-col justify-between">
        <div class="space-y-4"><h3 class="text-lg font-bold text-brand-maroon">Absensi Kunjungan</h3><p class="text-slate-600 text-xs leading-relaxed">Kunjungan otomatis tercatat saat mahasiswa berhasil login. Mahasiswa juga dapat mencatat ulang absensi bila belum tercatat hari ini.</p></div>
        @if($isMahasiswaLogin)
          <form action="{{ route('mahasiswa.absensi.store') }}" method="POST" class="mt-6">@csrf<button class="w-full bg-brand-maroon hover:bg-brand-maroonHover text-white py-2 px-4 rounded-xl text-xs font-bold transition-colors">Catat Absensi Hari Ini</button></form>
        @else
          <a href="{{ route('mahasiswa.login') }}" class="w-full mt-6 inline-flex justify-center bg-brand-maroon hover:bg-brand-maroonHover text-white py-2 px-4 rounded-xl text-xs font-bold transition-colors">Login Mahasiswa</a>
        @endif
      </div>
      <div class="bg-white border border-brand-accentGold/20 rounded-2xl p-6 flex flex-col justify-between">
        <div class="space-y-4"><h3 class="text-lg font-bold text-brand-maroon">Peminjaman Buku</h3><p class="text-slate-600 text-xs leading-relaxed">Peminjaman otomatis tercatat pada admin lengkap dengan nama, NIM, buku, tanggal pinjam, dan batas kembali.</p></div>
        <button onclick="showSection('katalog')" class="w-full mt-6 bg-brand-accentGold hover:bg-brand-accentGoldHover text-white py-2 px-4 rounded-xl text-xs font-bold transition-colors">Pilih Buku</button>
      </div>
      <div class="bg-white border border-brand-accentGold/20 rounded-2xl p-6 flex flex-col justify-between">
        <div class="space-y-4"><h3 class="text-lg font-bold text-brand-maroon">Pengembalian & Denda</h3><p class="text-slate-600 text-xs leading-relaxed">Denda berjalan muncul otomatis jika buku melewati batas kembali: Rp2.000/hari, maksimal Rp3.000 per transaksi.</p></div>
        @if($isMahasiswaLogin)
          <button onclick="showSection('aktivitas')" class="w-full mt-6 bg-brand-maroon hover:bg-brand-maroonHover text-white py-2 px-4 rounded-xl text-xs font-bold transition-colors">Cek Pinjaman</button>
        @else
          <a href="{{ route('mahasiswa.login') }}" class="w-full mt-6 inline-flex justify-center bg-brand-maroon hover:bg-brand-maroonHover text-white py-2 px-4 rounded-xl text-xs font-bold transition-colors">Login untuk Cek</a>
        @endif
      </div>
    </div>
  </section>

  <section id="page-kategori" class="page-section hidden space-y-8">
    <div><h1 class="text-3xl font-bold text-brand-maroon">Kategori Buku</h1><p class="text-slate-500 text-sm mt-1">Kategori berasal dari data yang dikelola admin.</p></div>
    @if(($categories ?? collect())->count())
      <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        @foreach($categories as $category)
          <button type="button" onclick="showSection('katalog')" class="bg-white border border-brand-accentGold/20 rounded-2xl p-6 text-center hover:border-brand-maroon transition-colors"><i data-lucide="folder-open" class="w-8 h-8 mx-auto text-brand-accentGold mb-4"></i><span class="font-bold text-brand-maroon">{{ $category->nama }}</span></button>
        @endforeach
      </div>
    @else
      <div class="bg-white border border-brand-accentGold/20 rounded-2xl p-12 text-center space-y-4 max-w-xl mx-auto"><h3 class="text-lg font-bold text-brand-maroon">Kategori Masih Kosong</h3><p class="text-xs text-slate-500 leading-relaxed">Admin dapat menambahkan kategori baru melalui halaman admin.</p></div>
    @endif
  </section>

  @if($isMahasiswaLogin)
    <section id="page-aktivitas" class="page-section hidden space-y-8">
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-brand-accentGold/20 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Total Kunjungan</p><p class="mt-2 text-3xl font-extrabold text-brand-maroon">{{ $totalKunjungan ?? 0 }}</p><p class="mt-1 text-xs font-semibold text-slate-500">Semua kunjungan tercatat</p></div>
        <div class="bg-white rounded-2xl p-5 border border-brand-accentGold/20 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Bulan Ini</p><p class="mt-2 text-3xl font-extrabold text-brand-maroon">{{ $attendanceMonth->count() }}</p><p class="mt-1 text-xs font-semibold text-slate-500">{{ now()->translatedFormat('F Y') }}</p></div>
        <div class="bg-white rounded-2xl p-5 border border-brand-accentGold/20 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Pinjaman Aktif</p><p class="mt-2 text-3xl font-extrabold text-brand-maroon">{{ $activeLoans->count() }}</p><p class="mt-1 text-xs font-semibold text-slate-500">Buku belum dikembalikan</p></div>
        <div class="bg-white rounded-2xl p-5 border border-brand-accentGold/20 shadow-card"><p class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Denda Berjalan</p><p class="mt-2 text-2xl font-extrabold text-brand-maroon">Rp{{ number_format($activeLoans->sum(fn($loan) => $loan->denda_berjalan),0,',','.') }}</p><p class="mt-1 text-xs font-semibold text-slate-500">{{ $overdueLoans->count() }} transaksi terlambat</p></div>
      </div>

      <div class="grid grid-cols-1 xl:grid-cols-[1.15fr_.85fr] gap-6">
        <div class="bg-white border border-brand-accentGold/20 rounded-2xl overflow-hidden shadow-card">
          <div class="p-5 border-b border-brand-accentGold/10"><h2 class="text-xl font-bold text-brand-maroon">Peminjaman & Pengembalian</h2><p class="text-xs font-semibold text-slate-500 mt-1">Jika terlambat, jumlah hari dan total denda tampil otomatis.</p></div>
          <div class="divide-y divide-brand-accentGold/10">
            @forelse(($loans ?? collect()) as $loan)
              @php($firstDetail = $loan->Details->first())
              <div class="p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h3 class="font-extrabold text-slate-900">{{ $firstDetail?->book?->judul ?? 'Buku tidak ditemukan' }}</h3>
                  <p class="mt-1 text-xs font-semibold text-slate-500">Pinjam: {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d/m/Y') }} {{ $loan->jam_pinjam ? substr($loan->jam_pinjam,0,5).' WIB' : '' }} • Batas: {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d/m/Y') }} • Durasi: {{ $loan->durasi_pinjam_hari }} hari</p>
                  <div class="mt-2 flex flex-wrap gap-2 text-[11px] font-extrabold">
                    <span class="px-2 py-1 rounded-lg {{ $loan->status === 'dipinjam' ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">{{ strtoupper($loan->status) }}</span>
                    @if($loan->terlambat_hari > 0)<span class="px-2 py-1 rounded-lg bg-rose-50 text-rose-700">Telat {{ $loan->terlambat_hari }} hari</span>@endif
                    <span class="px-2 py-1 rounded-lg bg-brand-creamBg text-brand-maroon">Denda Rp{{ number_format($loan->denda_berjalan,0,',','.') }}</span>
                  </div>
                </div>
                @if($loan->status === 'dipinjam')
                  <form action="{{ route('mahasiswa.pengembalian.store', $loan->id) }}" method="POST">@csrf @method('PATCH')<button class="bg-brand-maroon text-white px-4 py-2 rounded-xl text-xs font-bold hover:bg-brand-maroonHover">Kembalikan Buku</button></form>
                @endif
              </div>
            @empty
              <div class="p-8 text-center text-sm font-semibold text-slate-500">Belum ada riwayat peminjaman.</div>
            @endforelse
          </div>
        </div>

        <div class="bg-white border border-brand-accentGold/20 rounded-2xl overflow-hidden shadow-card">
          <div class="p-5 border-b border-brand-accentGold/10"><h2 class="text-xl font-bold text-brand-maroon">Riwayat Kunjungan</h2><p class="text-xs font-semibold text-slate-500 mt-1">Tanggal dan jam kunjungan tercatat otomatis saat mahasiswa berhasil login.</p></div>
          <div class="max-h-[34rem] overflow-y-auto divide-y divide-brand-accentGold/10">
            @forelse($attendanceAll as $attendance)
              <div class="p-4 flex items-center justify-between gap-3">
                <div>
                  <p class="text-sm font-extrabold text-slate-900">{{ optional($attendance->waktu_absen)->format('d/m/Y') }}</p>
                  <p class="text-xs font-semibold text-slate-500">Jam {{ optional($attendance->waktu_absen)->format('H:i') }} WIB</p>
                </div>
                <span class="px-3 py-1 rounded-xl text-[11px] font-extrabold {{ $attendance->status_verifikasi === 'valid' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ strtoupper(str_replace('_',' ', $attendance->status_verifikasi)) }}</span>
              </div>
            @empty
              <div class="p-8 text-center text-sm font-semibold text-slate-500">Belum ada riwayat kunjungan.</div>
            @endforelse
          </div>
        </div>
      </div>
    </section>
  @endif
</main>

<footer class="bg-brand-footerBg border-t border-brand-accentGold/20 text-slate-700 mt-16 pt-12 pb-6">
  <div class="max-w-7xl mx-auto px-4 lg:px-16 grid grid-cols-1 md:grid-cols-4 gap-8">
    <div class="space-y-4"><h4 class="font-bold text-brand-maroon text-base">Perpustakaan</h4><p class="text-xs text-slate-500 leading-relaxed">Perpustakaan STMIK Mardira Indonesia menyajikan akses literasi untuk mendukung aktivitas akademik dan layanan sirkulasi mahasiswa.</p></div>
    <div class="space-y-3"><h4 class="font-bold text-brand-maroon text-sm uppercase tracking-wider">Layanan Mahasiswa</h4><ul class="space-y-2 text-xs"><li>Katalog</li><li>Absensi Kunjungan</li><li>Peminjaman</li><li>Pengembalian</li></ul></div>
    <div class="space-y-3"><h4 class="font-bold text-brand-maroon text-sm uppercase tracking-wider">Informasi</h4><ul class="space-y-2 text-xs text-slate-500"><li>Validasi KTM</li><li>Rekap Kunjungan</li><li>Denda Otomatis</li></ul></div>
    <div class="space-y-3"><h4 class="font-bold text-brand-maroon text-sm uppercase tracking-wider">Kontak</h4><ul class="space-y-2.5 text-xs text-slate-500"><li class="flex items-start gap-2"><i data-lucide="map-pin" class="w-4 h-4 text-brand-accentGold flex-shrink-0"></i><span>Perpustakaan STMIK Mardira Indonesia.</span></li><li class="flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4 text-brand-accentGold"></i><span>info@mardiraindonesia.com</span></li></ul></div>
  </div>
  <div class="max-w-7xl mx-auto px-4 lg:px-16 mt-8 pt-6 border-t border-brand-accentGold/10 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-slate-500"><p>© {{ date('Y') }} Perpustakaan STMIK Mardira Indonesia.</p><p>Denda keterlambatan: Rp2.000/hari, maksimal Rp3.000.</p></div>
</footer>

<script>
  function toggleMobileMenu(){document.getElementById('mobile-menu')?.classList.toggle('hidden')}
  function showSection(name){
    document.querySelectorAll('.page-section').forEach(el=>el.classList.add('hidden'));
    document.getElementById('page-'+name)?.classList.remove('hidden');
    document.querySelectorAll('.tab-btn').forEach(btn=>{btn.classList.remove('text-brand-maroon','border-b-2','border-brand-maroon');btn.classList.add('text-slate-500')});
    const active=document.getElementById('tab-'+name); if(active){active.classList.remove('text-slate-500'); active.classList.add('text-brand-maroon','border-b-2','border-brand-maroon')}
    window.scrollTo({top:0,behavior:'smooth'});
  }
  function filterKatalog(){
    const keyword=(document.getElementById('katalog-search-input')?.value||'').toLowerCase();
    document.querySelectorAll('.book-search-item').forEach(item=>{item.classList.toggle('hidden', !item.dataset.search.includes(keyword));});
  }
  function setupSlider(){
    const track=document.getElementById('recommendation-track'); const dots=document.getElementById('recommendation-dots'); if(!track||!dots) return;
    const slides=Array.from(track.children); if(!slides.length) return; let index=0; let timer=null;
    const perView=()=>window.innerWidth>=1024?3:(window.innerWidth>=640?2:1);
    const maxIndex=()=>Math.max(0, slides.length-perView());
    const renderDots=()=>{dots.innerHTML=''; for(let i=0;i<=maxIndex();i++){const b=document.createElement('button');b.type='button';b.className='h-2 rounded-full transition '+(i===index?'w-7 bg-brand-accentGold':'w-2 bg-brand-accentGold/30');b.onclick=()=>{index=i;update();restart()};dots.appendChild(b)}};
    const update=()=>{const gap=24; const width=slides[0].getBoundingClientRect().width+gap; track.style.transform=`translateX(-${index*width}px)`; Array.from(dots.children).forEach((b,i)=>b.className='h-2 rounded-full transition '+(i===index?'w-7 bg-brand-accentGold':'w-2 bg-brand-accentGold/30'))};
    const start=()=>{if(maxIndex()<=0) return; timer=setInterval(()=>{index=index>=maxIndex()?0:index+1; update()},3500)};
    const restart=()=>{if(timer) clearInterval(timer); start()};
    renderDots(); update(); start(); window.addEventListener('resize',()=>{if(index>maxIndex()) index=maxIndex(); renderDots(); update(); restart()});
  }

  function setupHeroAd(){
    const track=document.getElementById('hero-ad-track'); const dots=document.getElementById('hero-ad-dots');
    if(!track||!dots) return;
    const slides=Array.from(track.children); if(slides.length<2) return;
    let index=0; dots.innerHTML='';
    slides.forEach((_,i)=>{const b=document.createElement('button');b.type='button';b.className='h-2 w-2 rounded-full bg-white/50';b.onclick=()=>{index=i;update()};dots.appendChild(b)});
    const update=()=>{track.style.transform=`translateX(-${index*100}%)`;Array.from(dots.children).forEach((b,i)=>b.className='h-2 rounded-full '+(i===index?'w-6 bg-white':'w-2 bg-white/50'))};
    update(); setInterval(()=>{index=index>=slides.length-1?0:index+1;update()},6000);
  }

  window.addEventListener('DOMContentLoaded',()=>{lucide.createIcons(); setupSlider(); setupHeroAd();});
</script>
</body>
</html>
