<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa | Perpustakaan STMIK Mardira Indonesia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        accent: {
                            500: '#2347b5',
                            600: '#173a9a'
                        }
                    },
                    boxShadow: {
                        card: '0 18px 45px rgba(15, 23, 42, .12)'
                    }
                }
            }
        }
    </script>
    <style>
        body { background: #efefef; }
        #ktm-reader { border: 0 !important; min-height: 270px; position: relative; }
        #ktm-reader video,
        #ktm-reader .fallback-video video,
        #ktmVideo {
            width: 100%;
            height: 100%;
            min-height: 270px;
            border-radius: 1.25rem !important;
            object-fit: cover !important;
        }
        .camera-placeholder {
            min-height: 270px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: rgba(255,255,255,.90);
            padding: 2rem;
        }
        .scan-frame {
            position: absolute;
            inset: .65rem;
            border: 4px solid rgba(255,255,255,.96);
            border-radius: 1rem;
            pointer-events: none;
            z-index: 20;
            box-sizing: border-box;
        }
    </style>
</head>
<body class="min-h-screen bg-[#efefef] font-sans text-slate-700 antialiased">
    <main class="min-h-screen flex items-center justify-center px-4 py-8">
        <section class="w-full max-w-[520px] rounded-2xl bg-white border border-slate-200 shadow-card px-5 py-6 sm:px-8 sm:py-8">
            <div class="text-center">
                <img src="{{ asset('assets/stmik-mardira-logo.png') }}" alt="Logo STMIK Mardira Indonesia" class="mx-auto h-28 w-28 object-contain">
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-slate-900">Perpustakaan STMIK Mardira Indonesia</h1>
                <p class="mt-2 text-sm font-medium text-slate-500">Login Mahasiswa</p>
            </div>

            @if(session('success'))
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-700">{{ $errors->first() }}</div>
            @endif

            <div class="mt-7 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-accent-500 text-white">
                        <i class="fas fa-camera"></i>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Scan Kartu Tanda Mahasiswa (KTM)</h2>
                        <p class="text-xs font-medium text-slate-500">Arahkan sisi depan KTM ke kamera portrait.</p>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[1.35rem] bg-slate-950">
                    <div id="ktm-reader" class="h-[230px] sm:h-[270px] w-full flex items-center justify-center text-white text-sm font-bold">
                        <div id="cameraPlaceholder" class="camera-placeholder">
                            <div>
                                <i class="fas fa-camera text-3xl mb-3 text-white/70"></i>
                                <p>Menyiapkan kamera...</p>
                            </div>
                        </div>
                    </div>
                    <div class="scan-frame" aria-hidden="true"></div>
                    <div class="absolute top-3 right-3 rounded-full bg-black/55 px-3 py-1.5 text-[10px] font-extrabold tracking-wide text-white/90 pointer-events-none">POSISIKAN KTM HINGGA MENYENTUH SUDUT PANDUAN</div>
                </div>

                <div class="mt-4 space-y-2 text-sm font-medium text-slate-600">
                    <p class="flex gap-2"><i class="fas fa-location-crosshairs mt-1 text-accent-500"></i><span>Arahkan KTM ke kamera untuk membaca NIM dan nama pada kartu.</span></p>
                    <p class="flex gap-2"><i class="fas fa-shield-halved mt-1 text-accent-500"></i><span>Sistem akan memvalidasi data mahasiswa pada database.</span></p>
                </div>
            </div>

            <form id="ktmScanForm" action="{{ route('mahasiswa.login.post') }}" method="POST" class="mt-5 space-y-4">
                @csrf
                <input id="kodeKtmInput" type="hidden" name="kode_ktm">
                @if(request()->filled('book_id'))
                    <input type="hidden" name="intended_book_id" value="{{ request('book_id') }}">
                @endif

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-500">NIM</label>
                        <input id="previewNim" type="text" value="Menunggu pembacaan" readonly class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-3.5 text-sm font-semibold text-slate-500 outline-none">
                    </div>
                    <div>
                        <label class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-500">Nama Mahasiswa</label>
                        <input id="previewNama" type="text" value="Menunggu validasi" readonly class="w-full rounded-xl border border-slate-200 bg-slate-100 px-4 py-3.5 text-sm font-semibold text-slate-500 outline-none">
                    </div>
                </div>

                <div id="scanStatus" class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 text-center text-sm font-semibold text-slate-700">
                    Menyiapkan kamera scanner KTM...
                </div>

                <button id="submitLoginButton" type="submit" disabled class="w-full rounded-xl bg-accent-500 px-5 py-3.5 text-sm font-bold text-white transition hover:bg-accent-600 disabled:cursor-not-allowed disabled:opacity-50">
                    <i class="fas fa-right-to-bracket mr-2"></i> Login Mahasiswa
                </button>

                <button id="restartScanner" type="button" class="hidden w-full rounded-xl border border-slate-300 bg-white px-5 py-3.5 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    Mulai Scan Ulang
                </button>
            </form>

            <a href="{{ route('mahasiswa.home') }}" class="mt-4 block w-full rounded-xl border border-slate-300 bg-white px-5 py-3.5 text-center text-sm font-bold text-slate-700 transition hover:bg-slate-50">Kembali ke Beranda</a>
            <p class="mt-7 text-center text-xs text-slate-400">© {{ date('Y') }} Perpustakaan STMIK Mardira Indonesia</p>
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

        function setStatus(type, message) {
            const styles = {
                info: 'rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 text-center text-sm font-semibold text-slate-700',
                success: 'rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-center text-sm font-semibold text-emerald-700',
                error: 'rounded-xl border border-slate-200 bg-slate-50 px-4 py-4 text-center text-sm font-semibold text-slate-700'
            };
            statusEl.className = styles[type] || styles.info;
            statusEl.textContent = message;
        }

        function cleanLine(line) {
            return String(line || '').replace(/[|_~`^*+=<>\[\]{}]/g, ' ').replace(/\s+/g, ' ').trim();
        }

        function titleCase(value) {
            return String(value || '').toLowerCase().replace(/\b[a-z]/g, char => char.toUpperCase());
        }

        function extractNim(text) {
            const match = String(text || '').match(/\b\d{6,20}\b/);
            return match ? match[0] : null;
        }

        function isLikelyNameLine(line) {
            const raw = cleanLine(line);
            if (!raw || /\d/.test(raw)) return false;
            const lettersOnly = raw.replace(/[^A-Za-zÀ-ÿ\s.'-]/g, '').replace(/\s+/g, ' ').trim();
            if (lettersOnly.length < 4) return false;
            const upper = lettersOnly.toUpperCase();
            const blocked = ['STMIK', 'MARDIRA', 'INDONESIA', 'KARTU', 'TANDA', 'MAHASISWA', 'TEKNIK', 'INFORMATIKA', 'SISTEM', 'INFORMASI', 'KOMPUTER', 'FAKULTAS', 'PROGRAM', 'STUDI', 'S1', 'D3', 'WELCOME'];
            if (blocked.some(word => upper.includes(word))) return false;
            return /[A-Za-zÀ-ÿ]/.test(lettersOnly);
        }

        function parseKtmOcrText(text) {
            const ocrText = String(text || '').replace(/\r/g, '\n').replace(/[\t]+/g, ' ').replace(/\n{2,}/g, '\n').trim();
            const nim = extractNim(ocrText);
            let nama = null;
            const lines = ocrText.split('\n').map(cleanLine).filter(Boolean);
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
                if (candidate) nama = candidate.replace(/[^A-Za-zÀ-ÿ\s.'-]/g, ' ').replace(/\s+/g, ' ').trim();
            }
            return { nim, nama: nama ? titleCase(nama) : null, raw: ocrText };
        }

        function buildPayload(parsed) {
            return JSON.stringify({ nim: parsed.nim, nama: parsed.nama, ocr_text: parsed.raw, scan_type: 'ocr_ktm_text' });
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
            const cropW = Math.floor(vw * 0.86);
            const cropH = Math.floor(vh * 0.82);
            const cropX = Math.floor((vw - cropW) / 2);
            const cropY = Math.floor((vh - cropH) / 2);
            canvas.width = 540;
            canvas.height = 720;
            ctx.drawImage(video, cropX, cropY, cropW, cropH, 0, 0, canvas.width, canvas.height);
            const image = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const data = image.data;
            for (let i = 0; i < data.length; i += 4) {
                const gray = (data[i] * 0.299 + data[i + 1] * 0.587 + data[i + 2] * 0.114);
                const contrast = gray > 145 ? 255 : Math.max(0, gray - 25);
                data[i] = contrast; data[i + 1] = contrast; data[i + 2] = contrast;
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
                    tessedit_pageseg_mode: '11',
                    preserve_interword_spaces: '1',
                    logger: message => {
                        if (message.status === 'recognizing text') {
                            const percent = Math.round((message.progress || 0) * 100);
                            setStatus('info', `Membaca teks KTM... ${percent}%`);
                        }
                    }
                });
                const text = result?.data?.text || '';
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
                    setStatus('info', 'NIM belum terbaca. Dekatkan KTM, pastikan tidak blur, dan pastikan seluruh KTM berada di dalam sudut panduan.');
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
            submitLoginButton.innerHTML = '<i class="fas fa-right-to-bracket mr-2"></i> Login Mahasiswa';
            restartButton.classList.add('hidden');
            setStatus('info', 'Meminta izin kamera. Arahkan KTM hingga memenuhi sudut panduan kamera.');
            await stopScanner();
            try {
                reader.innerHTML = '<video id="ktmVideo" autoplay muted playsinline></video><canvas id="ktmCanvas" class="hidden"></canvas>';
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
                setStatus('info', 'Scanner OCR aktif. Posisikan KTM portrait hingga menyentuh sudut panduan. Nama dan NIM harus terlihat jelas.');
                scanTimer = setInterval(scanFrameWithOcr, 2000);
                setTimeout(scanFrameWithOcr, 650);
            } catch (error) {
                reader.innerHTML = '<div class="camera-placeholder"><div><i class="fas fa-triangle-exclamation text-3xl mb-3 text-rose-200"></i><p>Kamera tidak dapat diakses.</p><p class="mt-2 text-xs text-white/70">Pastikan izin kamera aktif, gunakan HTTPS atau localhost, dan kamera tidak sedang dipakai aplikasi lain.</p></div></div>';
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
            submitLoginButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memvalidasi Database...';
            setStatus('info', 'Memvalidasi NIM dan nama mahasiswa pada database...');
        });

        restartButton.addEventListener('click', startScanner);
        window.addEventListener('load', startScanner);
        window.addEventListener('beforeunload', stopScanner);
    </script>
</body>
</html>
