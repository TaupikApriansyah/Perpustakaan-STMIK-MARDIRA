<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login QR Mahasiswa | EduLib</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter','sans-serif'] }, colors: { cream:'#F9F8F3', teal:'#1A4D54', orange:'#D47C1B' } } } }
    </script>
</head>
<body class="min-h-screen bg-cream font-sans text-slate-700">
    <main class="min-h-screen grid grid-cols-1 lg:grid-cols-[1fr_34rem]">
        <section class="relative overflow-hidden flex items-center px-8 md:px-16 lg:px-24 py-16 bg-[#1A4D54] text-white">
            <div class="absolute inset-0 opacity-20" style="background-image:radial-gradient(circle at 20% 20%,#D47C1B 0,transparent 25%),radial-gradient(circle at 80% 80%,#fff 0,transparent 28%)"></div>
            <div class="relative z-10 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-sm font-bold mb-8">
                    <i class="fas fa-qrcode"></i> Login Mahasiswa Berbasis QR/KTM
                </div>
                <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-6">Scan QR KTM untuk masuk ke EduLib.</h1>
                <p class="text-white/75 text-lg leading-relaxed max-w-xl">Arahkan kamera ke QR pada KTM mahasiswa. QR harus berisi salah satu kode yang tersimpan di database: NIM, nomor KTM, atau kode KTM.</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-10">
                    <div class="rounded-3xl bg-white/10 border border-white/10 p-5"><i class="fas fa-id-card text-orange text-xl"></i><p class="mt-3 text-sm font-bold">Validasi KTM</p></div>
                    <div class="rounded-3xl bg-white/10 border border-white/10 p-5"><i class="fas fa-user-check text-orange text-xl"></i><p class="mt-3 text-sm font-bold">Status Aktif</p></div>
                    <div class="rounded-3xl bg-white/10 border border-white/10 p-5"><i class="fas fa-book-open text-orange text-xl"></i><p class="mt-3 text-sm font-bold">Dashboard Mahasiswa</p></div>
                </div>
            </div>
        </section>
        <section class="flex items-center justify-center p-6 md:p-10">
            <div class="w-full max-w-lg bg-white rounded-[2rem] shadow-2xl shadow-teal/10 border border-slate-100 p-7 md:p-9">
                <div class="text-center mb-6">
                    <div class="w-16 h-16 mx-auto rounded-3xl bg-teal text-white flex items-center justify-center mb-4 shadow-lg"><i class="fas fa-qrcode text-2xl"></i></div>
                    <h2 class="text-2xl font-extrabold text-slate-900">Login Mahasiswa</h2>
                    <p class="text-sm text-slate-500 mt-1">Scan QR KTM atau isi kode manual untuk pengujian.</p>
                </div>

                @if(session('success'))
                    <div class="mb-4 rounded-2xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-sm font-semibold text-rose-700">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-4 rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-sm font-semibold text-rose-700">{{ $errors->first() }}</div>
                @endif

                <div id="reader" class="rounded-3xl overflow-hidden border border-slate-200 bg-slate-50 min-h-[280px]"></div>
                <p id="scanStatus" class="text-center text-xs text-slate-400 mt-3">Kamera akan aktif setelah izin browser diberikan.</p>

                <form id="qrLoginForm" action="{{ route('mahasiswa.login.qr.post') }}" method="POST" class="space-y-4 mt-6">
                    @csrf
                    <div>
                        <label class="block text-xs font-extrabold text-slate-500 uppercase tracking-wider mb-2">Kode QR/KTM</label>
                        <input type="text" name="qr_code" id="qrCodeInput" value="{{ old('qr_code') }}" placeholder="Contoh: 2310123456" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-teal/40" required>
                    </div>
                    <button type="submit" class="w-full bg-orange text-white rounded-2xl py-3.5 font-extrabold hover:opacity-90 transition-all"><i class="fas fa-right-to-bracket mr-2"></i>Masuk Mahasiswa</button>
                </form>

                <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-100 p-4 text-xs text-slate-500 leading-relaxed">
                    <strong class="text-slate-700">Kode uji coba:</strong> scan QR berisi <code>2310123456</code> atau <code>2310123457</code>. Untuk produksi, QR pada KTM sebaiknya berisi <code>kode_ktm</code> unik, bukan nama mahasiswa.
                </div>
                <div class="flex justify-between mt-6 text-sm font-bold">
                    <a href="{{ route('mahasiswa.home') }}" class="text-slate-400 hover:text-teal"><i class="fas fa-arrow-left mr-2"></i>Beranda</a>
                    <a href="{{ route('login') }}" class="text-slate-400 hover:text-teal">Login Admin</a>
                </div>
            </div>
        </section>
    </main>
    <script>
        const qrInput = document.getElementById('qrCodeInput');
        const form = document.getElementById('qrLoginForm');
        const statusText = document.getElementById('scanStatus');
        let submitted = false;

        function submitQr(decodedText) {
            if (submitted) return;
            submitted = true;
            qrInput.value = decodedText.trim();
            statusText.textContent = 'QR terbaca. Memproses login...';
            form.submit();
        }

        function onScanFailure(error) {
            // Dibiarkan kosong agar tidak menampilkan noise setiap frame.
        }

        if (window.Html5QrcodeScanner) {
            const scanner = new Html5QrcodeScanner('reader', {
                fps: 10,
                qrbox: { width: 240, height: 240 },
                rememberLastUsedCamera: true,
                supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
            }, false);
            scanner.render(submitQr, onScanFailure);
        } else {
            statusText.textContent = 'Library QR gagal dimuat. Gunakan input manual.';
        }
    </script>
</body>
</html>
