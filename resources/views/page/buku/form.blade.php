<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-[2rem] shadow-card border border-slate-100 p-8 max-w-5xl">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    @if(($categories ?? collect())->isEmpty())
        <div class="mb-6 rounded-2xl bg-amber-50 border border-amber-100 p-5 text-sm text-amber-800 font-semibold">
            <i class="fas fa-triangle-exclamation mr-2"></i>Belum ada kategori aktif. Admin harus menambahkan kategori terlebih dahulu sebelum menyimpan buku.
            <a href="{{ route('kategori.create') }}" class="underline font-extrabold ml-1">Tambah kategori</a>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Nomor Induk</label><input type="text" name="induk" value="{{ old('induk', $data->induk ?? '') }}" required maxlength="20" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" placeholder="Contoh: 150735"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Judul Buku</label><input type="text" name="judul" value="{{ old('judul', $data->judul ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Penulis</label><input type="text" name="penulis" value="{{ old('penulis', $data->penulis ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">NIM Penulis <span class="normal-case text-slate-400">(khusus skripsi)</span></label><input type="text" name="nim" value="{{ old('nim', $data->nim ?? '') }}" maxlength="30" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" placeholder="Contoh: 221100123"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Program Studi <span class="normal-case text-slate-400">(khusus skripsi)</span></label><input type="text" name="program_studi" value="{{ old('program_studi', $data->program_studi ?? '') }}" maxlength="150" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none" placeholder="Contoh: Sistem Informasi"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Penerbit</label><input type="text" name="penerbit" value="{{ old('penerbit', $data->penerbit ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Tahun</label><input type="number" name="tahun" value="{{ old('tahun', $data->tahun ?? '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Tanggal Masuk</label><input type="date" name="tgl_masuk" value="{{ old('tgl_masuk', isset($data->tgl_masuk) ? \Carbon\Carbon::parse($data->tgl_masuk)->format('Y-m-d') : '') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Kategori</label><select name="category_id" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"><option value="">-- Pilih kategori --</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $data->category_id ?? '') == $category->id)>{{ $category->nama }}</option>@endforeach</select><p class="mt-1 text-xs text-slate-400 font-semibold">Kategori hanya berasal dari data yang ditambahkan admin.</p></div>
        <div><label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Stok</label><input type="number" name="jumlah_eksemplar" min="0" value="{{ old('jumlah_eksemplar', $data->jumlah_eksemplar ?? 1) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></div>
        <div class="md:col-span-2">
            <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase">Gambar Cover Buku</label>
            <input type="file" name="cover_image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none file:mr-4 file:rounded-lg file:border-0 file:bg-brand-600 file:px-4 file:py-2 file:text-sm file:font-bold file:text-white hover:file:bg-brand-700">
            <p class="mt-1 text-xs text-slate-400 font-semibold">Pilih file gambar cover buku (JPG, PNG, WEBP). Opsional, tetapi disarankan agar katalog mahasiswa tampil lebih baik.</p>
            @if(!empty($data?->cover_image))
                <div class="mt-4 flex items-center gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-4 w-max">
                    <img src="{{ $data->cover_url }}" alt="Cover {{ $data->judul }}" class="h-24 w-16 object-cover rounded-lg border border-slate-200 bg-white">
                    <div>
                        <p class="text-sm font-bold text-slate-700">Cover saat ini</p>
                        <p class="text-xs text-slate-500">Unggah file baru jika ingin mengganti gambar cover.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @if($errors->any())
        <div class="mt-5 rounded-2xl bg-rose-50 border border-rose-100 p-4 text-sm text-rose-700"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    <div class="mt-8 flex flex-wrap gap-3"><button type="submit" @disabled(($categories ?? collect())->isEmpty()) class="px-6 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 shadow-md disabled:opacity-50 disabled:cursor-not-allowed">Simpan</button><a href="{{ route('buku.index') }}" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 rounded-xl font-bold hover:bg-slate-50">Kembali</a><a href="{{ route('kategori.index') }}" class="px-6 py-3 bg-brand-50 text-brand-700 rounded-xl font-bold hover:bg-brand-100"><i class="fas fa-tags mr-2"></i>Kelola Kategori</a></div>
</form>
