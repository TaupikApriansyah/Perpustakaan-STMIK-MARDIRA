<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Perpustakaan STMIK Mardira Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        accent: { 500: '#2347b5', 600: '#173a9a' }
                    },
                    boxShadow: {
                        card: '0 18px 45px rgba(15, 23, 42, .12)'
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen bg-[#efefef] font-sans text-slate-700 antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-8">
        <section class="w-full max-w-[430px] rounded-2xl bg-white border border-slate-200 shadow-card px-7 py-8 sm:px-10 sm:py-10">
            <div class="text-center">
                <img src="{{ asset('assets/stmik-mardira-logo.png') }}" alt="Logo STMIK Mardira Indonesia" class="mx-auto h-28 w-28 object-contain">
                <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-slate-900">Perpustakaan STMIK Mardira Indonesia</h1>
                <p class="mt-2 text-sm font-medium text-slate-500">Login Administrator</p>
            </div>

            @if(session('success'))
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('PostLogin') }}" method="POST" class="mt-7 space-y-5">
                @csrf
                <div>
                    <label for="username" class="mb-2 block text-sm font-semibold text-slate-700">Username atau Email</label>
                    <div class="relative">
                        <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan username atau email" required autofocus class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 pr-11 text-sm text-slate-800 outline-none transition focus:border-accent-500 focus:ring-2 focus:ring-accent-500/15">
                        <i class="fas fa-user absolute right-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    </div>
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" placeholder="Masukkan password" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3.5 pr-11 text-sm text-slate-800 outline-none transition focus:border-accent-500 focus:ring-2 focus:ring-accent-500/15">
                        <button type="button" onclick="togglePassword('password', this)" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600" aria-label="Tampilkan password">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full rounded-xl bg-accent-500 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-accent-600 focus:outline-none focus:ring-4 focus:ring-accent-500/20">
                    Login
                </button>
            </form>

            <p class="mt-7 text-center text-xs text-slate-400">© {{ date('Y') }} Perpustakaan STMIK Mardira Indonesia</p>
        </section>
    </main>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        }
    </script>
</body>
</html>
