<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa | Perpustakaan STMIK Mardira Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            200: '#fed7aa',
                            300: '#fdba74',
                            400: '#f97316',
                            500: '#b45309',
                            600: '#9f1d24',
                            700: '#7f151b',
                            800: '#5f1015',
                            900: '#3b0a0c'
                        },
                        surface: '#f7f3ee'
                    },
                    boxShadow: {
                        card: '0 18px 70px -30px rgba(95,16,21,.35)',
                        soft: '0 10px 35px -18px rgba(95,16,21,.22)'
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background:
                radial-gradient(circle at 10% 10%, rgba(253, 186, 116, .18), transparent 32%),
                radial-gradient(circle at 90% 90%, rgba(159, 29, 36, .13), transparent 34%),
                #f7f3ee;
        }

        #ktm-reader {
            border: 0 !important;
            min-height: 270px;
            position: relative;
        }

        #ktm-reader video,
        #ktm-reader .fallback-video video {
            border-radius: 1.25rem !important;
            object-fit: cover !important;
        }

        #ktmVideo {
            width: 100%;
            height: 100%;
            min-height: 270px;
            object-fit: cover;
            border-radius: 1.25rem;
        }

        .camera-placeholder {
            min-height: 270px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: rgba(255,255,255,.86);
            padding: 2rem;
        }

        #ktm-reader__dashboard_section,
        #ktm-reader__scan_region img,
        #ktm-reader__header_message {
            display: none !important;
        }

        .scan-corner::before,
        .scan-corner::after {
            content: "";
            position: absolute;
            width: 42px;
            height: 42px;
            border-color: white;
            border-style: solid;
            pointer-events: none;
            z-index: 20;
        }

        .scan-corner::before {
            top: 1.25rem;
            left: 1.25rem;
            border-width: 4px 0 0 4px;
            border-radius: 1rem 0 0 0;
        }

        .scan-corner::after {
            right: 1.25rem;
            bottom: 1.25rem;
            border-width: 0 4px 4px 0;
            border-radius: 0 0 1rem 0;
        }

        .scan-corner-inner::before,
        .scan-corner-inner::after {
            content: "";
            position: absolute;
            width: 42px;
            height: 42px;
            border-color: white;
            border-style: solid;
            pointer-events: none;
            z-index: 20;
        }

        .scan-corner-inner::before {
            right: 1.25rem;
            top: 1.25rem;
            border-width: 4px 4px 0 0;
            border-radius: 0 1rem 0 0;
        }

        .scan-corner-inner::after {
            left: 1.25rem;
            bottom: 1.25rem;
            border-width: 0 0 4px 4px;
            border-radius: 0 0 0 1rem;
        }
    </style>
</head>
<body class="min-h-screen font-sans text-slate-700 antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-8 sm:px-6 lg:px-8">
        <section class="w-full max-w-7xl overflow-hidden rounded-[2.6rem] bg-white/95 shadow-card border border-white grid grid-cols-1 lg:grid-cols-[1.05fr_.95fr]">
            <div class="relative min-h-[280px] lg:min-h-[680px] overflow-hidden bg-brand-900">
                <img src="{{ asset('assets/perpustakaan-stmik-login.png') }}" alt="Perpustakaan STMIK Mardira Indonesia" class="absolute inset-0 h-full w-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-brand-900/80 via-brand-900/15 to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-8 sm:p-12 text-white">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur-md border border-white/20 px-4 py-2 text-xs font-extrabold tracking-[.18em] uppercase mb-5">
                        <i class="fas fa-id-card"></i>
                        Scan KTM Mahasiswa
                    </div>
                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-[.22em] mb-4">WELCOME</h1>
                    <p class="max-w-md text-lg font-semibold leading-relaxed text-white/90">Selamat datang di Perpustakaan STMIK Mardira Indonesia.</p>
                </div>
            </div>

            <div class="relative bg-white px-6 py-8 sm:px-10 lg:px-12 lg:py-12 flex items-center">
                <div class="w-full max-w-[34rem] mx-auto">
                    <div class="flex items-center gap-4 mb-6">
                        <img src="{{ asset('assets/stmik-mardira-logo.jpg') }}" alt="Logo STMIK Mardira Indonesia" class="h-16 w-16 rounded-2xl object-contain border border-brand-100 bg-white p-1 shadow-soft">
                        <div>
                            <p class="text-xl font-extrabold text-slate-900 leading-tight">Perpustakaan</p>
                            <p class="text-2xl font-extrabold text-brand-700 leading-tight">STMIK Mardira Indonesia</p>
                        </div>
                    </div>

                    <div class="mb-5">
                        <h2 class="text-3xl font-extrabold text-slate-900 mb-3">Halo Mahasiswa!</h2>
                        <p class="text-slate-500 font-medium leading-relaxed">Login menggunakan KTM. Arahkan kartu ke kamera, sistem akan membaca NIM dan nama pada kartu lalu memvalidasinya ke database.</p>
                    </div>

                    @if(session('success'))
                        <div class="mb-5 rounded-2xl bg-emerald-50 border border-emerald-100 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-sm font-semibold text-rose-700">{{ session('error') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-sm font-semibold text-rose-700">{{ $errors->first() }}</div>
                    @endif
                    @if(request()->filled('book_id'))
                        <div class="mb-5 rounded-2xl bg-brand-50 border border-brand-100 px-4 py-3 text-sm font-extrabold text-brand-700">
                            Silakan login dengan scan KTM terlebih dahulu untuk melanjutkan peminjaman buku.
                        </div>
                    @endif

                    <div class="rounded-[1.5rem] border border-brand-100 bg-gradient-to-br from-brand-50 via-white to-orange-50 p-3 sm:p-4 shadow-soft">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="h-10 w-10 rounded-2xl bg-brand-600 text-white flex items-center justify-center shadow-soft">
                                <i class="fas fa-camera"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-slate-900">Scan Kartu Tanda Mahasiswa (KTM)</h3>
                                <p class="text-xs text-slate-500 font-semibold">Arahkan sisi depan KTM ke kamera portrait.</p>
                            </div>
                        </div>

                        <div class="relative overflow-hidden rounded-[1.35rem] bg-slate-950 scan-corner scan-corner-inner">
                            <div id="ktm-reader" class="h-[230px] sm:h-[270px] w-full flex items-center justify-center text-white text-sm font-bold">
                                <div id="cameraPlaceholder" class="camera-placeholder">
                                    <div>
                                        <i class="fas fa-camera text-3xl mb-3 text-white/70"></i>
                                        <p>Menyiapkan kamera portrait...</p>
                                    </div>
                                </div>
                            </div>
                            <div class="absolute inset-y-10 left-1/2 w-[2px] -translate-x-1/2 bg-gradient-to-b from-transparent via-white/70 to-transparent opacity-70 pointer-events-none"></div>
                            <div class="absolute inset-x-10 top-1/2 h-[2px] -translate-y-1/2 bg-gradient-to-r from-transparent via-white/85 to-transparent opacity-80 pointer-events-none"></div>
                            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/45 backdrop-blur-md px-4 py-2 text-[11px] font-extrabold tracking-wide text-white/90 pointer-events-none">
                                MODE PORTRAIT • POSISIKAN KTM DI TENGAH
                            </div>
                        </div>

                        <div class="mt-4 space-y-2 text-sm font-semibold text-slate-600">
                            <p class="flex gap-2"><i class="fas fa-location-crosshairs text-brand-600 mt-1"></i><span>Arahkan KTM ke kamera untuk membaca NIM dan nama pada kartu.</span></p>
                            <p class="flex gap-2"><i class="fas fa-shield-halved text-brand-600 mt-1"></i><span>Sistem akan memvalidasi NIM dan nama mahasiswa pada database.</span></p>
                        </div>
                    </div>

                    <form id="ktmScanForm" action="{{ route('mahasiswa.login.post') }}" method="POST" class="mt-4 space-y-4">
                        @csrf
                        <input id="kodeKtmInput" type="hidden" name="kode_ktm">
                        @if(request()->filled('book_id'))
                            <input type="hidden" name="intended_book_id" value="{{ request('book_id') }}">
                        @endif

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">NIM</label>
                                <input id="previewNim" type="text" value="Menunggu pembacaan" readonly class="w-full px-4 py-3 rounded-2xl bg-slate-100 border border-slate-100 text-slate-500 font-bold outline-none cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 mb-1.5 uppercase tracking-wide">Nama Mahasiswa</label>
                                <input id="previewNama" type="text" value="Menunggu validasi" readonly class="w-full px-4 py-3 rounded-2xl bg-slate-100 border border-slate-100 text-slate-500 font-bold outline-none cursor-not-allowed">
                            </div>
                        </div>

                        <div id="scanStatus" class="rounded-2xl bg-brand-50 border border-brand-100 p-4 text-sm font-extrabold text-brand-700 text-center">
                            Menyiapkan kamera scanner KTM...
                        </div>

                        <button id="submitLoginButton" type="submit" disabled class="w-full py-3.5 rounded-2xl bg-brand-600 text-white font-extrabold hover:bg-brand-700 transition-all shadow-soft disabled:opacity-45 disabled:cursor-not-allowed flex items-center justify-center gap-3">
                            <i class="fas fa-right-to-bracket"></i>
                            Masuk Mahasiswa
                        </button>

                        <button id="restartScanner" type="button" class="hidden w-full py-3 rounded-2xl border border-brand-200 text-brand-700 font-extrabold hover:bg-brand-50 transition-all">
                            Mulai Scan Ulang
                        </button>
                    </form>

                    <a href="{{ route('mahasiswa.home') }}" class="mt-3 w-full py-3 rounded-2xl border border-brand-200 text-brand-700 font-extrabold hover:bg-brand-50 transition-all flex items-center justify-center gap-3">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Beranda
                    </a>

                    <div class="mt-7 flex items-center gap-3 text-xs font-bold text-slate-400">
                        <span class="h-px flex-1 bg-slate-200"></span>
                        Layanan Perpustakaan
                        <span class="h-px flex-1 bg-slate-200"></span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-4">
                        <div class="rounded-2xl border border-brand-100 bg-white p-3 text-center shadow-soft">
                            <i class="fas fa-user-check text-brand-600"></i>
                            <p class="mt-2 text-[11px] font-extrabold text-slate-600 leading-tight">Pencatatan<br>Kunjungan</p>
                        </div>
                        <div class="rounded-2xl border border-brand-100 bg-white p-3 text-center shadow-soft">
                            <i class="fas fa-book-open text-brand-600"></i>
                            <p class="mt-2 text-[11px] font-extrabold text-slate-600 leading-tight">Akses Katalog<br>Koleksi</p>
                        </div>
                        <div class="rounded-2xl border border-brand-100 bg-white p-3 text-center shadow-soft">
                            <i class="fas fa-briefcase text-brand-600"></i>
                            <p class="mt-2 text-[11px] font-extrabold text-slate-600 leading-tight">Layanan<br>Peminjaman</p>
                        </div>
                        <div class="rounded-2xl border border-brand-100 bg-white p-3 text-center shadow-soft">
                            <i class="fas fa-right-left text-brand-600"></i>
                            <p class="mt-2 text-[11px] font-extrabold text-slate-600 leading-tight">Pengelolaan<br>Denda</p>
                        </div>
                    </div>

                    <p class="mt-6 text-center text-xs font-semibold text-slate-400">Admin masuk melalui alamat <span class="font-extrabold text-brand-700">/admin</span>.</p>
                </div>
            </div>
        </section>
    </main>

    <script>
        const statusEl = document.getElementById('scanStatus');
        const form = document.getElementById('ktmScanForm');
        const input = document.getElementById('kodeKtmInput');
        const restartButton = document.getElementById('restartScanner');
        const submitLoginButton = document.getElementById('submitLoginButton');
        const previewNim = document.getElementById('previewNim');
        const previewNama = document.getElementById('previewNama');
        const reader = document.getElementById('ktm-reader');

        let videoStream = null;
        let scanTimer = null;
        let processing = false;
        let locked = false;
        let lastText = '';

        function setStatus(type, message) {
            const classes = {
                info: 'rounded-2xl bg-brand-50 border border-brand-100 p-4 text-sm font-extrabold text-brand-700 text-center',
                success: 'rounded-2xl bg-emerald-50 border border-emerald-100 p-4 text-sm font-extrabold text-emerald-700 text-center',
                error: 'rounded-2xl bg-rose-50 border border-rose-100 p-4 text-sm font-extrabold text-rose-700 text-center'
            };
            statusEl.className = classes[type] || classes.info;
            statusEl.textContent = message;
        }

        function cleanLine(line) {
            return String(line || '')
                .replace(/[|_~`^*+=<>\[\]{}]/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function titleCase(value) {
            return String(value || '')
                .toLowerCase()
                .replace(/\b[a-z]/g, char => char.toUpperCase());
        }

        function extractNim(text) {
            const match = String(text || '').match(/\b\d{6,20}\b/);
            return match ? match[0] : null;
        }

        function isLikelyNameLine(line) {
            const raw = cleanLine(line);
            if (!raw) return false;
            if (/\d/.test(raw)) return false;

            const lettersOnly = raw.replace(/[^A-Za-zÀ-ÿ\s.'-]/g, '').replace(/\s+/g, ' ').trim();
            if (lettersOnly.length < 4) return false;

            const upper = lettersOnly.toUpperCase();
            const blocked = [
                'STMIK', 'MARDIRA', 'INDONESIA', 'KARTU', 'TANDA', 'MAHASISWA',
                'TEKNIK', 'INFORMATIKA', 'SISTEM', 'INFORMASI', 'KOMPUTER',
                'FAKULTAS', 'PROGRAM', 'STUDI', 'S1', 'D3', 'WELCOME'
            ];

            if (blocked.some(word => upper.includes(word))) return false;
            return /[A-Za-zÀ-ÿ]/.test(lettersOnly);
        }

        function parseKtmOcrText(text) {
            const ocrText = String(text || '')
                .replace(/\r/g, '\n')
                .replace(/[\t]+/g, ' ')
                .replace(/\n{2,}/g, '\n')
                .trim();

            const nim = extractNim(ocrText);
            let nama = null;

            const lines = ocrText
                .split('\n')
                .map(cleanLine)
                .filter(Boolean);

            if (nim) {
                const nimIndex = lines.findIndex(line => line.includes(nim));
                if (nimIndex > 0) {
                    for (let i = nimIndex - 1; i >= 0; i--) {
                        if (isLikelyNameLine(lines[i])) {
                            nama = lines[i].replace(/[^A-Za-zÀ-ÿ\s.'-]/g, ' ').replace(/\s+/g, ' ').trim();
                            break;
                        }
                    }
                }
            }

            if (!nama) {
                const candidate = lines.find(isLikelyNameLine);
                if (candidate) {
                    nama = candidate.replace(/[^A-Za-zÀ-ÿ\s.'-]/g, ' ').replace(/\s+/g, ' ').trim();
                }
            }

            return {
                nim,
                nama: nama ? titleCase(nama) : null,
                raw: ocrText
            };
        }

        function buildPayload(parsed) {
            return JSON.stringify({
                nim: parsed.nim,
                nama: parsed.nama,
                ocr_text: parsed.raw,
                scan_type: 'ocr_ktm_text'
            });
        }

        async function stopScanner() {
            if (scanTimer) {
                clearInterval(scanTimer);
                scanTimer = null;
            }
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
        }

        function drawPreprocessedFrame(video) {
            const canvas = document.getElementById('ktmCanvas');
            const ctx = canvas.getContext('2d', { willReadFrequently: true });

            const vw = video.videoWidth || 720;
            const vh = video.videoHeight || 1280;

            // Ambil area tengah video agar fokus ke kartu, bukan background.
            const cropW = Math.floor(vw * 0.86);
            const cropH = Math.floor(vh * 0.82);
            const cropX = Math.floor((vw - cropW) / 2);
            const cropY = Math.floor((vh - cropH) / 2);

            canvas.width = 900;
            canvas.height = 1200;
            ctx.drawImage(video, cropX, cropY, cropW, cropH, 0, 0, canvas.width, canvas.height);

            const image = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const data = image.data;
            for (let i = 0; i < data.length; i += 4) {
                const gray = (data[i] * 0.299 + data[i + 1] * 0.587 + data[i + 2] * 0.114);
                const contrast = gray > 145 ? 255 : Math.max(0, gray - 25);
                data[i] = contrast;
                data[i + 1] = contrast;
                data[i + 2] = contrast;
            }
            ctx.putImageData(image, 0, 0);
            return canvas;
        }

        async function scanFrameWithOcr() {
            if (processing || locked) return;
            if (!window.Tesseract) {
                setStatus('error', 'Library OCR belum termuat. Pastikan koneksi internet tersedia, lalu mulai scan ulang.');
                return;
            }

            const video = document.getElementById('ktmVideo');
            if (!video || video.readyState < 2) return;

            processing = true;
            setStatus('info', 'Membaca teks pada KTM... Pastikan NIM dan nama terlihat jelas.');

            try {
                const canvas = drawPreprocessedFrame(video);
                const result = await Tesseract.recognize(canvas, 'eng', {
                    logger: message => {
                        if (message.status === 'recognizing text') {
                            const percent = Math.round((message.progress || 0) * 100);
                            setStatus('info', `Membaca teks KTM... ${percent}%`);
                        }
                    }
                });

                const text = result?.data?.text || '';
                lastText = text;
                const parsed = parseKtmOcrText(text);

                if (parsed.nim) {
                    locked = true;
                    input.value = buildPayload(parsed);
                    previewNim.value = parsed.nim;
                    previewNama.value = parsed.nama || 'Nama divalidasi dari database';
                    submitLoginButton.disabled = false;
                    restartButton.classList.remove('hidden');
                    setStatus('success', 'NIM pada KTM terbaca. Sistem sedang memvalidasi data mahasiswa ke database...');

                    await stopScanner();
                    setTimeout(() => form.requestSubmit(), 700);
                } else {
                    setStatus('info', 'NIM belum terbaca. Dekatkan KTM, pastikan tidak blur, dan posisikan nama/NIM di tengah kamera.');
                }
            } catch (error) {
                setStatus('error', 'OCR gagal membaca KTM. Perbaiki pencahayaan, posisikan kartu secara portrait, lalu coba lagi.');
            } finally {
                processing = false;
            }
        }

        async function startScanner() {
            locked = false;
            processing = false;
            input.value = '';
            previewNim.value = 'Menunggu pembacaan';
            previewNama.value = 'Menunggu validasi';
            submitLoginButton.disabled = true;
            submitLoginButton.innerHTML = '<i class="fas fa-right-to-bracket"></i> Masuk Mahasiswa';
            restartButton.classList.add('hidden');
            setStatus('info', 'Meminta izin kamera portrait. Arahkan bagian nama dan NIM KTM ke tengah layar.');

            await stopScanner();

            try {
                reader.innerHTML = `
                    <video id="ktmVideo" autoplay muted playsinline></video>
                    <canvas id="ktmCanvas" class="hidden"></canvas>
                `;

                const video = document.getElementById('ktmVideo');
                videoStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'environment' },
                        width: { ideal: 720 },
                        height: { ideal: 1280 },
                        aspectRatio: { ideal: 0.5625 }
                    },
                    audio: false
                });

                video.srcObject = videoStream;
                await video.play();

                setStatus('info', 'Scanner OCR aktif. Posisikan KTM portrait, nama dan NIM harus terlihat jelas.');
                scanTimer = setInterval(scanFrameWithOcr, 2600);
                setTimeout(scanFrameWithOcr, 900);
            } catch (error) {
                reader.innerHTML = `
                    <div class="camera-placeholder">
                        <div>
                            <i class="fas fa-triangle-exclamation text-3xl mb-3 text-rose-200"></i>
                            <p>Kamera tidak dapat diakses.</p>
                            <p class="mt-2 text-xs text-white/70">Pastikan izin kamera aktif, gunakan HTTPS/localhost, dan kamera tidak sedang dipakai aplikasi lain.</p>
                        </div>
                    </div>
                `;
                setStatus('error', 'Scanner belum dapat berjalan. Aktifkan izin kamera lalu klik Mulai Scan Ulang.');
                restartButton.classList.remove('hidden');
            }
        }

        form.addEventListener('submit', function (event) {
            if (!input.value.trim()) {
                event.preventDefault();
                setStatus('error', 'KTM belum terbaca. Silakan scan kartu terlebih dahulu.');
                return;
            }
            submitLoginButton.disabled = true;
            submitLoginButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memvalidasi Database...';
            setStatus('info', 'Memvalidasi NIM dan nama mahasiswa pada database...');
        });

        restartButton.addEventListener('click', startScanner);
        window.addEventListener('load', startScanner);
        window.addEventListener('beforeunload', stopScanner);
    </script>
</body>
</html>
