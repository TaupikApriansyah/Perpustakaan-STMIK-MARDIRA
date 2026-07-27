<article class="bg-brand-creamCard rounded-2xl p-4 border border-brand-accentGold/20 h-full">
  <div class="rounded-xl overflow-hidden border border-brand-accentGold/10 bg-white">
    @if($book->cover_url)
      <img src="{{ $book->cover_url }}" alt="{{ $book->judul }}" class="w-full h-40 object-cover">
    @else
      <div class="relative h-40">
        <img src="{{ asset('assets/book-catalog-hero.jpg') }}" alt="Koleksi buku perpustakaan" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-t from-brand-maroon/85 via-brand-maroon/10 to-transparent"></div>
        <div class="absolute left-3 right-3 bottom-3 text-white">
          <strong class="text-sm leading-tight line-clamp-2">{{ $book->judul }}</strong>
          <span class="mt-2 block text-[11px] bg-white/20 px-2 py-1 rounded w-max">{{ $book->kategori_label }}</span>
        </div>
      </div>
    @endif
  </div>

  <div class="mt-3 space-y-1">
    <h3 class="text-sm font-bold text-slate-900 leading-tight line-clamp-2">{{ $book->judul }}</h3>
    <p class="text-xs text-slate-500 line-clamp-1">{{ $book->penulis ?: 'Penulis belum tersedia' }}</p>
    @if($book->nim || $book->program_studi)
      <p class="text-[11px] font-semibold text-brand-maroon line-clamp-1">
        @if($book->nim)NIM {{ $book->nim }}@endif
        @if($book->nim && $book->program_studi) • @endif
        @if($book->program_studi){{ $book->program_studi }}@endif
      </p>
    @endif
    <p class="text-xs text-slate-500">Stok: <strong>{{ $book->jumlah_eksemplar }}</strong></p>
    <p class="text-xs text-slate-500 line-clamp-1">Penerbit: {{ $book->penerbit ?: '-' }}</p>
  </div>

  <div class="mt-4">
    @if($isMahasiswaLogin)
      <details class="rounded-xl border border-brand-accentGold/20 bg-brand-creamBg p-3">
        <summary class="cursor-pointer text-center text-xs font-bold text-brand-maroon">{{ $book->jumlah_eksemplar > 0 ? 'Form Peminjaman' : 'Stok Habis' }}</summary>
        @if($book->jumlah_eksemplar > 0)
          <form action="{{ route('mahasiswa.peminjaman.store') }}" method="POST" class="mt-3 space-y-3">
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <input type="hidden" name="jumlah" value="1">
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Pinjam</label>
              <input type="date" name="tanggal_pinjam" value="{{ now()->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border border-brand-accentGold/30 px-3 py-2 text-xs">
            </div>
            <div>
              <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Kembali</label>
              <input type="date" name="tanggal_kembali" value="{{ now()->addDays(7)->format('Y-m-d') }}" min="{{ now()->format('Y-m-d') }}" required class="w-full rounded-lg border border-brand-accentGold/30 px-3 py-2 text-xs">
            </div>
            <p class="text-[11px] text-slate-500">Jam pinjam otomatis mengikuti waktu server saat transaksi disimpan: {{ now()->format('H:i') }} WIB.</p>
            <button class="w-full bg-brand-maroon hover:bg-brand-maroonHover text-white py-2 rounded-lg text-xs font-bold">Ajukan Peminjaman</button>
          </form>
        @endif
      </details>
    @else
      <a href="{{ route('mahasiswa.login', ['book_id' => $book->id]) }}" class="w-full inline-flex justify-center bg-brand-maroon hover:bg-brand-maroonHover text-white py-2 rounded-xl text-xs font-bold">Pinjam Buku</a>
    @endif
  </div>
</article>
