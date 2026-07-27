<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Anggota;
use App\Models\LoanDetail;
use App\Models\VisitorAttendance;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaAuthController extends Controller
{
    private const DENDA_PER_HARI = 2000;
    private const DENDA_MAKSIMAL = 3000;

    public function showLogin()
    {
        return view('mahasiswa.login');
    }

    public function login(Request $request)
    {
        if ($request->filled('kode_ktm')) {
            $validated = $request->validate([
                'kode_ktm' => ['required', 'string', 'max:10000'],
            ], [
                'kode_ktm.required' => 'Kartu Tanda Mahasiswa wajib discan melalui kamera terlebih dahulu.',
            ]);

            $payload = trim($validated['kode_ktm']);
            $parsed = $this->parseKtmPayload($payload);

            $mahasiswa = Anggota::query()
                ->when($parsed['nim'], function ($query) use ($parsed) {
                    $query->where('nim', $parsed['nim']);
                }, function ($query) use ($payload) {
                    $query->where(function ($q) use ($payload) {
                        $q->where('kode_ktm', $payload)
                            ->orWhere('nomor_ktm', $payload)
                            ->orWhere('nim', $payload);
                    });
                })
                ->first();

            if (!$mahasiswa) {
                return back()->with('error', 'Login gagal. Data hasil scan KTM tidak ditemukan pada database mahasiswa.');
            }

            if ($parsed['nama'] && !$this->nameMatches($parsed['nama'], $mahasiswa->nama)) {
                return back()->with('error', 'Login gagal. Nama pada hasil scan KTM tidak sesuai dengan nama mahasiswa pada database.');
            }

            if (!$mahasiswa->nim || !$mahasiswa->nama) {
                return back()->with('error', 'Login gagal. Data NIM atau nama mahasiswa pada database belum lengkap.');
            }

            if (($mahasiswa->status_mahasiswa ?? 'aktif') !== 'aktif') {
                return back()->with('error', 'Mahasiswa nonaktif. Akses login, absensi, peminjaman, dan pengembalian ditolak.');
            }

            $request->session()->regenerate();
            $request->session()->put('mahasiswa_id', $mahasiswa->id);
            $request->session()->put('mahasiswa_nama', $mahasiswa->nama);
            $request->session()->put('mahasiswa_scan_ktm', $payload);

            $attendanceStatus = $this->recordLoginAttendance($mahasiswa, $payload);
            $attendanceMessage = $attendanceStatus === 'created'
                ? 'Kunjungan hari ini otomatis tercatat pada absensi pengunjung.'
                : 'Kunjungan hari ini sudah pernah tercatat, sehingga sistem tidak membuat duplikasi absensi.';

            if ($request->filled('intended_book_id')) {
                $request->session()->put('target_book_id', (int) $request->input('intended_book_id'));

                return redirect()->route('mahasiswa.home')
                    ->with('success', 'Login berhasil. ' . $attendanceMessage . ' Silakan lengkapi form tanggal peminjaman pada buku yang dipilih.');
            }

            return redirect()->route('mahasiswa.home')
                ->with('success', 'Login mahasiswa berhasil. ' . $attendanceMessage);
        }

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'username.required' => 'NIM atau nomor KTM wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $username = trim($validated['username']);
        $password = trim($validated['password']);

        $mahasiswa = Anggota::query()
            ->where('nim', $username)
            ->orWhere('nomor_ktm', $username)
            ->orWhere('kode_ktm', $username)
            ->first();

        if (!$mahasiswa) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Login gagal. NIM atau nomor KTM tidak ditemukan.');
        }

        $validPasswords = array_values(array_filter([
            (string) $mahasiswa->nim,
            (string) $mahasiswa->nomor_ktm,
            (string) $mahasiswa->kode_ktm,
        ]));

        if (!in_array($password, $validPasswords, true)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Login gagal. Password tidak sesuai.');
        }

        if (!$mahasiswa->nim || !$mahasiswa->nama) {
            return back()->with('error', 'Login gagal. Data NIM atau nama mahasiswa pada database belum lengkap.');
        }

        if (($mahasiswa->status_mahasiswa ?? 'aktif') !== 'aktif') {
            return back()->with('error', 'Mahasiswa nonaktif. Akses login, absensi, peminjaman, dan pengembalian ditolak.');
        }

        $request->session()->regenerate();
        $request->session()->put('mahasiswa_id', $mahasiswa->id);
        $request->session()->put('mahasiswa_nama', $mahasiswa->nama);
        $request->session()->put('mahasiswa_login_identifier', $username);

        $attendanceStatus = $this->recordLoginAttendance($mahasiswa, $username);
        $attendanceMessage = $attendanceStatus === 'created'
            ? 'Kunjungan hari ini otomatis tercatat pada absensi pengunjung.'
            : 'Kunjungan hari ini sudah pernah tercatat, sehingga sistem tidak membuat duplikasi absensi.';

        if ($request->filled('intended_book_id')) {
            $request->session()->put('target_book_id', (int) $request->input('intended_book_id'));

            return redirect()->route('mahasiswa.home')
                ->with('success', 'Login berhasil. ' . $attendanceMessage . ' Silakan lengkapi form tanggal peminjaman pada buku yang dipilih.');
        }

        return redirect()->route('mahasiswa.home')
            ->with('success', 'Login mahasiswa berhasil. ' . $attendanceMessage);
    }

    public function dashboard(Request $request)
    {
        $mahasiswa = $this->currentMahasiswa($request);
        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.login')->with('error', 'Silakan login sebagai mahasiswa terlebih dahulu.');
        }

        return redirect()->route('mahasiswa.home');
    }

    public function katalog(Request $request)
    {
        $mahasiswa = $this->currentMahasiswa($request);
        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.login')->with('error', 'Silakan login sebagai mahasiswa terlebih dahulu.');
        }

        $categories = Category::where('status', 'aktif')->orderBy('nama')->get();
        $categoryId = $request->category_id;

        $books = Book::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('program_studi', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($cat) use ($search) {
                            $cat->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('judul')
            ->paginate(12)
            ->withQueryString();

        return view('mahasiswa.katalog', compact('mahasiswa', 'books', 'categories'));
    }

    public function storeAttendance(Request $request)
    {
        $mahasiswa = $this->currentMahasiswa($request);
        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.login')->with('error', 'Silakan login sebagai mahasiswa terlebih dahulu.');
        }

        $validated = $request->validate([
            'foto_verifikasi' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_verifikasi')) {
            $fotoPath = $request->file('foto_verifikasi')->store('absensi-foto', 'public');
        }

        $existingAttendance = VisitorAttendance::where('anggota_id', $mahasiswa->id)
            ->whereDate('waktu_absen', today())
            ->first();

        if ($existingAttendance) {
            return back()->with('success', 'Absensi hari ini sudah tercatat pada ' . optional($existingAttendance->waktu_absen)->format('d/m/Y H:i') . '. Sistem tidak membuat duplikasi kunjungan pada tanggal yang sama.');
        }

        $validData = filled($mahasiswa->nim) && filled($mahasiswa->nama) && filled($mahasiswa->program_studi);

        VisitorAttendance::create([
            'anggota_id' => $mahasiswa->id,
            'nim' => $mahasiswa->nim,
            'nama' => $mahasiswa->nama,
            'program_studi' => $mahasiswa->program_studi,
            'foto_verifikasi' => $fotoPath,
            'metode_verifikasi' => $fotoPath ? 'data_dan_foto' : 'data_mahasiswa',
            'status_verifikasi' => $validData ? 'valid' : 'tidak_valid',
            'waktu_absen' => now(),
            'keterangan' => $validData
                ? 'Absensi valid berdasarkan akun mahasiswa dan kecocokan NIM, nama, serta program studi pada database.'
                : 'Absensi tidak valid karena data NIM, nama, atau program studi mahasiswa belum lengkap pada database.',
        ]);

        if (!$validData) {
            return back()->with('error', 'Absensi gagal. Data NIM, nama, atau program studi mahasiswa belum lengkap pada database.');
        }

        return back()->with('success', 'Absensi pengunjung berhasil. Data mahasiswa tervalidasi dari akun dan database.');
    }

    public function storeBorrow(Request $request)
    {
        $mahasiswa = $this->currentMahasiswa($request);
        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.login')->with('error', 'Silakan login sebagai mahasiswa terlebih dahulu.');
        }

        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:3'],
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ], [
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal pinjam.',
        ]);

        if (($mahasiswa->status_mahasiswa ?? 'aktif') !== 'aktif') {
            return back()->with('error', 'Mahasiswa nonaktif tidak dapat meminjam buku.');
        }

        $pinjamanAktif = Loan::where('anggota_id', $mahasiswa->id)->where('status', 'dipinjam')->count();
        if ($pinjamanAktif >= 3) {
            return back()->with('error', 'Peminjaman ditolak. Mahasiswa masih memiliki 3 transaksi peminjaman aktif.');
        }

        try {
            $message = $this->createMahasiswaLoan(
                $mahasiswa,
                (int) $validated['book_id'],
                (int) $validated['jumlah'],
                $validated['tanggal_pinjam'],
                $validated['tanggal_kembali']
            );
            return redirect()->route('mahasiswa.home')->with('success', $message);
        } catch (\Throwable $e) {
            return back()->with('error', 'Peminjaman gagal: ' . $e->getMessage());
        }
    }

    public function returnBook(Request $request, $id)
    {
        $mahasiswa = $this->currentMahasiswa($request);
        if (!$mahasiswa) {
            return redirect()->route('mahasiswa.login')->with('error', 'Silakan login sebagai mahasiswa terlebih dahulu.');
        }

        $loan = Loan::with('Details.book')
            ->where('anggota_id', $mahasiswa->id)
            ->where('status', 'dipinjam')
            ->findOrFail($id);

        $now = now();
        $tanggalKembaliAktual = $now->copy()->startOfDay();
        $batas = Carbon::parse($loan->tanggal_kembali)->startOfDay();
        $telatHari = $tanggalKembaliAktual->gt($batas) ? $tanggalKembaliAktual->diffInDays($batas) : 0;
        $denda = min($telatHari * self::DENDA_PER_HARI, self::DENDA_MAKSIMAL);

        DB::transaction(function () use ($loan, $tanggalKembaliAktual, $now, $denda) {
            $loan->update([
                'status' => 'dikembalikan',
                'tanggal_pengembalian' => $tanggalKembaliAktual,
                'jam_pengembalian' => $now->format('H:i:s'),
                'denda' => $denda,
                'returned_by' => 'mahasiswa',
            ]);

            foreach ($loan->Details as $detail) {
                if ($detail->book) {
                    $detail->book->increment('jumlah_eksemplar', $detail->jumlah);
                }
            }
        });

        return back()->with('success', 'Pengembalian buku berhasil diproses. Denda: Rp ' . number_format($denda, 0, ',', '.'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['mahasiswa_id', 'mahasiswa_nama', 'mahasiswa_scan_ktm', 'mahasiswa_login_identifier']);
        return redirect()->route('mahasiswa.home')->with('success', 'Anda berhasil keluar dari dashboard mahasiswa.');
    }

    private function createMahasiswaLoan(Anggota $mahasiswa, int $bookId, int $jumlah = 1, ?string $tanggalPinjam = null, ?string $tanggalKembali = null): string
    {
        if (($mahasiswa->status_mahasiswa ?? 'aktif') !== 'aktif') {
            throw new \RuntimeException('Mahasiswa nonaktif tidak dapat meminjam buku.');
        }

        $pinjamanAktif = Loan::where('anggota_id', $mahasiswa->id)->where('status', 'dipinjam')->count();
        if ($pinjamanAktif >= 3) {
            throw new \RuntimeException('Mahasiswa masih memiliki 3 transaksi peminjaman aktif.');
        }

        $now = now();
        $tanggalPinjamDate = Carbon::parse($tanggalPinjam ?: $now->toDateString())->startOfDay();
        $tanggalKembaliDate = Carbon::parse($tanggalKembali ?: $tanggalPinjamDate->copy()->addDays(7))->startOfDay();

        if ($tanggalPinjamDate->lt(today())) {
            throw new \RuntimeException('Tanggal pinjam tidak boleh sebelum hari ini.');
        }

        if ($tanggalKembaliDate->lt($tanggalPinjamDate)) {
            throw new \RuntimeException('Tanggal kembali tidak boleh sebelum tanggal pinjam.');
        }

        $loan = null;
        $bookTitle = null;

        DB::transaction(function () use ($mahasiswa, $bookId, $jumlah, $tanggalPinjamDate, $tanggalKembaliDate, $now, &$loan, &$bookTitle) {
            $book = Book::lockForUpdate()->findOrFail($bookId);
            $bookTitle = $book->judul;

            if ($book->jumlah_eksemplar < $jumlah) {
                throw new \RuntimeException('Stok buku tidak mencukupi.');
            }

            $loan = Loan::create([
                'anggota_id' => $mahasiswa->id,
                'tanggal_pinjam' => $tanggalPinjamDate,
                'jam_pinjam' => $now->format('H:i:s'),
                'tanggal_kembali' => $tanggalKembaliDate,
                'status' => 'dipinjam',
                'denda' => 0,
            ]);

            LoanDetail::create([
                'loan_id' => $loan->id,
                'book_id' => $book->id,
                'jumlah' => $jumlah,
            ]);

            $book->decrement('jumlah_eksemplar', $jumlah);
        });

        return 'Peminjaman buku "' . $bookTitle . '" berhasil tercatat otomatis di admin atas nama ' . $mahasiswa->nama . '. Tanggal pinjam ' . optional($loan?->tanggal_pinjam)->format('d/m/Y') . ', jam ' . ($loan?->jam_pinjam ? substr($loan->jam_pinjam, 0, 5) : now()->format('H:i')) . ' WIB, batas kembali ' . optional($loan?->tanggal_kembali)->format('d/m/Y') . '.';
    }

    private function currentMahasiswa(Request $request): ?Anggota
    {
        if (!$request->session()->has('mahasiswa_id')) {
            return null;
        }

        return Anggota::find($request->session()->get('mahasiswa_id'));
    }

    private function recordLoginAttendance(Anggota $mahasiswa, string $loginIdentifier): string
    {
        $existingAttendance = VisitorAttendance::where('anggota_id', $mahasiswa->id)
            ->whereDate('waktu_absen', today())
            ->first();

        if ($existingAttendance) {
            return 'exists';
        }

        $validData = filled($mahasiswa->nim) && filled($mahasiswa->nama) && filled($mahasiswa->program_studi);

        VisitorAttendance::create([
            'anggota_id' => $mahasiswa->id,
            'nim' => $mahasiswa->nim,
            'nama' => $mahasiswa->nama,
            'program_studi' => $mahasiswa->program_studi,
            'foto_verifikasi' => null,
            'metode_verifikasi' => 'data_mahasiswa',
            'status_verifikasi' => $validData ? 'valid' : 'tidak_valid',
            'waktu_absen' => now(),
            'keterangan' => $validData
                ? 'Kunjungan otomatis tercatat saat mahasiswa berhasil login. Identitas login: ' . $loginIdentifier
                : 'Kunjungan otomatis tercatat, tetapi status tidak valid karena data NIM, nama, atau program studi belum lengkap. Identitas login: ' . $loginIdentifier,
        ]);

        return 'created';
    }

    private function parseKtmPayload(string $payload): array
    {
        $payload = trim($payload);
        $nim = null;
        $nama = null;
        $kode = $payload;

        $decoded = json_decode($payload, true);
        if (is_array($decoded)) {
            $nim = $decoded['nim'] ?? $decoded['NIM'] ?? $decoded['nomor_ktm'] ?? $decoded['kode_ktm'] ?? null;
            $nama = $decoded['nama'] ?? $decoded['name'] ?? $decoded['Nama'] ?? null;
            $kode = $decoded['kode_ktm'] ?? $decoded['nomor_ktm'] ?? $decoded['nim'] ?? $payload;

            $ocrText = $decoded['ocr_text'] ?? $decoded['text'] ?? $payload;
            $ocrParsed = $this->extractFromKtmOcrText((string) $ocrText);

            return [
                'nim' => $nim ? trim((string) $nim) : ($ocrParsed['nim'] ?? null),
                'nama' => $nama ? trim((string) $nama) : ($ocrParsed['nama'] ?? null),
                'kode' => trim((string) $kode),
            ];
        }

        if (filter_var($payload, FILTER_VALIDATE_URL)) {
            $query = parse_url($payload, PHP_URL_QUERY);
            $params = [];
            if ($query) {
                parse_str($query, $params);
            }
            $nim = $params['nim'] ?? $params['NIM'] ?? $params['nomor_ktm'] ?? $params['kode_ktm'] ?? null;
            $nama = $params['nama'] ?? $params['Nama'] ?? $params['name'] ?? null;
            if (!$nim && preg_match('/\d{6,20}/', $payload, $matches)) {
                $nim = $matches[0];
            }
            return [
                'nim' => $nim ? trim((string) $nim) : null,
                'nama' => $nama ? trim((string) $nama) : null,
                'kode' => $payload,
            ];
        }

        if (str_contains($payload, '|')) {
            $parts = array_map('trim', explode('|', $payload));
            return [
                'nim' => $parts[0] ?? null,
                'nama' => $parts[1] ?? null,
                'kode' => $payload,
            ];
        }

        if (str_contains($payload, ';')) {
            $parts = array_map('trim', explode(';', $payload));
            return [
                'nim' => $parts[0] ?? null,
                'nama' => $parts[1] ?? null,
                'kode' => $payload,
            ];
        }

        $ocrParsed = $this->extractFromKtmOcrText($payload);
        return [
            'nim' => $ocrParsed['nim'],
            'nama' => $ocrParsed['nama'],
            'kode' => $payload,
        ];
    }

    private function extractFromKtmOcrText(string $text): array
    {
        $normalized = trim(str_replace("\r", "\n", $text));
        $nim = null;
        $nama = null;

        if (preg_match('/\b\d{6,20}\b/', $normalized, $matches)) {
            $nim = $matches[0];
        }

        $lines = preg_split('/\n+/', $normalized) ?: [];
        $lines = array_values(array_filter(array_map(function ($line) {
            $line = preg_replace('/[^A-Za-zÀ-ÿ0-9\s\.\'\-]/u', ' ', (string) $line);
            return trim(preg_replace('/\s+/', ' ', $line));
        }, $lines)));

        if ($nim) {
            $nimIndex = null;
            foreach ($lines as $index => $line) {
                if (str_contains($line, $nim)) {
                    $nimIndex = $index;
                    break;
                }
            }

            if ($nimIndex !== null) {
                for ($i = $nimIndex - 1; $i >= 0; $i--) {
                    if ($this->looksLikeStudentName($lines[$i])) {
                        $nama = $this->normalizeDetectedName($lines[$i]);
                        break;
                    }
                }
            }
        }

        if (!$nama) {
            foreach ($lines as $line) {
                if ($this->looksLikeStudentName($line)) {
                    $nama = $this->normalizeDetectedName($line);
                    break;
                }
            }
        }

        return [
            'nim' => $nim,
            'nama' => $nama,
        ];
    }

    private function looksLikeStudentName(string $line): bool
    {
        $line = trim(preg_replace('/\s+/', ' ', $line));
        if ($line === '' || preg_match('/\d/', $line)) {
            return false;
        }

        $letters = trim(preg_replace('/[^A-Za-zÀ-ÿ\s\.\'\-]/u', ' ', $line));
        $letters = trim(preg_replace('/\s+/', ' ', $letters));
        if (mb_strlen($letters) < 4) {
            return false;
        }

        $upper = mb_strtoupper($letters);
        $blockedWords = [
            'STMIK', 'MARDIRA', 'INDONESIA', 'KARTU', 'TANDA', 'MAHASISWA',
            'TEKNIK', 'INFORMATIKA', 'SISTEM', 'INFORMASI', 'KOMPUTER',
            'FAKULTAS', 'PROGRAM', 'STUDI', 'PERPUSTAKAAN', 'WELCOME', 'S1', 'D3'
        ];

        foreach ($blockedWords as $word) {
            if (str_contains($upper, $word)) {
                return false;
            }
        }

        return preg_match('/[A-Za-zÀ-ÿ]/u', $letters) === 1;
    }

    private function normalizeDetectedName(string $name): string
    {
        $name = preg_replace('/[^A-Za-zÀ-ÿ\s\.\'\-]/u', ' ', $name);
        $name = trim(preg_replace('/\s+/', ' ', (string) $name));
        return mb_convert_case(mb_strtolower($name), MB_CASE_TITLE, 'UTF-8');
    }

    private function nameMatches(string $detected, string $databaseName): bool
    {
        $a = $this->normalizeForNameComparison($detected);
        $b = $this->normalizeForNameComparison($databaseName);

        if ($a === '' || $b === '') {
            return false;
        }

        if ($a === $b || str_contains($a, $b) || str_contains($b, $a)) {
            return true;
        }

        similar_text($a, $b, $percent);
        return $percent >= 70;
    }

    private function normalizeForNameComparison(string $value): string
    {
        $value = mb_strtolower($value);
        $value = preg_replace('/[^a-zà-ÿ\s]/u', ' ', $value);
        return trim(preg_replace('/\s+/', ' ', (string) $value));
    }

}
