<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Perpustakaan STMIK Mardira Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {50:'#fff7ed',100:'#ffedd5',200:'#fed7aa',500:'#b45309',600:'#9f1d24',700:'#7f151b',800:'#5f1015',900:'#3b0a0c'},
                        surface:'#f7f3ee'
                    },
                    boxShadow: {
                        card:'0 18px 70px -30px rgba(95,16,21,.35)',
                        soft:'0 10px 35px -18px rgba(95,16,21,.22)'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background:
                radial-gradient(circle at 10% 10%, rgba(253,186,116,.18), transparent 32%),
                radial-gradient(circle at 90% 90%, rgba(159,29,36,.13), transparent 34%),
                #f7f3ee;
        }
    </style>
</head>
<body class="min-h-screen font-sans text-slate-700 antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-6 sm:px-6 lg:px-8">
        <section class="w-full max-w-5xl overflow-hidden rounded-[2rem] bg-white/95 shadow-card border border-white grid grid-cols-1 lg:grid-cols-[1fr_.9fr]">
            <div class="relative min-h-[240px] sm:min-h-[300px] lg:min-h-[560px] overflow-hidden bg-brand-900">
                <img src="{{ asset('assets/admin-login-illustration.jpg') }}" alt="Login Admin Perpustakaan" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-900/85 via-brand-900/20 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-6 sm:p-9 text-white">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur-md border border-white/20 px-4 py-2 text-xs font-extrabold tracking-[.18em] uppercase mb-4">
                        <i class="fas fa-user-shield"></i>
                        Area Administrator
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight mb-4">Perpustakaan<br>STMIK Mardira Indonesia</h1>
                    <p class="max-w-md text-sm sm:text-base font-semibold leading-relaxed text-white/90">Kelola data mahasiswa, katalog buku, kategori, peminjaman, pengembalian, absensi, dan laporan pengunjung.</p>
                </div>
            </div>

            <div class="relative bg-white px-5 py-7 sm:px-8 lg:px-10 lg:py-9 flex items-center">
                <div class="w-full max-w-[28rem] mx-auto">
                    <div class="flex items-center gap-4 mb-5">
                        <img src="{{ asset('assets/stmik-mardira-logo.jpg') }}" alt="Logo STMIK Mardira Indonesia" class="h-12 w-12 rounded-2xl object-contain border border-brand-100 bg-white p-1 shadow-soft">
                        <div>
                            <p class="text-lg font-extrabold text-slate-900 leading-tight">Perpustakaan</p>
                            <p class="text-xl font-extrabold text-brand-700 leading-tight">STMIK Mardira Indonesia</p>
                        </div>
                    </div>

                    <div class="mb-5">
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-2">Login Admin</h2>
                        <p class="text-slate-500 font-medium leading-relaxed">Masuk untuk mengelola operasional perpustakaan, mulai dari data mahasiswa, katalog, kategori, transaksi, sampai laporan.</p>
                    </div>

                    @if(session('error'))
                        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-sm font-semibold text-rose-700">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-sm font-semibold text-rose-700">{{ $errors->first() }}</div>
                    @endif

                    <form action="{{ route('PostLogin') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">Email Admin</label>
                            <div class="relative">
                                <i class="fas fa-envelope absolute left-4 top-3 text-slate-400"></i>
                                <input type="email" name="email" value="{{ old('email', 'admin@gmail.com') }}" class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all" required autofocus>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">Password</label>
                            <div class="relative">
                                <i class="fas fa-lock absolute left-4 top-3 text-slate-400"></i>
                                <input type="password" name="password" value="123" class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-700 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:bg-white transition-all" required>
                            </div>
                        </div>
                        <button type="submit" class="w-full py-3 rounded-2xl bg-brand-600 text-white font-extrabold hover:bg-brand-700 transition-all shadow-soft flex items-center justify-center gap-3">
                            <i class="fas fa-right-to-bracket"></i>
                            Masuk Admin
                        </button>
                    </form>

                    <div class="mt-5 rounded-2xl bg-brand-50 border border-brand-100 p-4 text-xs text-brand-800 leading-relaxed font-semibold">
                        <strong>Akun admin default:</strong><br>
                        Email: <code>admin@gmail.com</code><br>
                        Password: <code>123</code>
                    </div>

                    <a href="{{ route('mahasiswa.home') }}" class="mt-3 w-full py-3 rounded-2xl border border-brand-200 text-brand-700 font-extrabold hover:bg-brand-50 transition-all flex items-center justify-center gap-3">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Beranda Mahasiswa
                    </a>

                    <p class="mt-4 text-center text-xs font-semibold text-slate-400">Mahasiswa login melalui pemindaian KTM menggunakan kamera.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
