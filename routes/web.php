<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaAuthController;
use App\Http\Controllers\VisitorAttendanceController;
use App\Http\Controllers\CategoryController;
use App\Models\Book;
use App\Models\Category;
use App\Models\Anggota;
use App\Models\Loan;
use App\Models\VisitorAttendance;

Route::get('/', function () {
    $books = Book::with('category')->orderByDesc('created_at')->limit(24)->get();
    $featuredBooks = Book::with('category')->orderByDesc('created_at')->limit(12)->get();
    $categories = Category::where('status', 'aktif')->orderBy('nama')->get();

    $mahasiswa = null;
    $loans = collect();
    $absensiBulanIni = collect();
    $absensiSemua = collect();
    $totalKunjungan = 0;
    $kunjunganTerakhir = null;

    if (session()->has('mahasiswa_id')) {
        $mahasiswa = Anggota::find(session('mahasiswa_id'));

        if ($mahasiswa) {
            $loans = Loan::with(['Details.book'])
                ->where('anggota_id', $mahasiswa->id)
                ->latest()
                ->get();

            $absensiSemua = VisitorAttendance::where('anggota_id', $mahasiswa->id)
                ->latest('waktu_absen')
                ->get();

            $absensiBulanIni = $absensiSemua->filter(function ($item) {
                return optional($item->waktu_absen)->format('Y-m') === now()->format('Y-m');
            })->values();

            $totalKunjungan = $absensiSemua->count();
            $kunjunganTerakhir = $absensiSemua->first();
        } else {
            session()->forget(['mahasiswa_id', 'mahasiswa_nama', 'mahasiswa_scan_ktm', 'mahasiswa_login_identifier']);
        }
    }

    return view('mahasiswa.home', compact('books', 'featuredBooks', 'categories', 'mahasiswa', 'loans', 'absensiBulanIni', 'absensiSemua', 'totalKunjungan', 'kunjunganTerakhir'));
})->name('mahasiswa.home');

Route::get('/mahasiswa', function () {
    return redirect()->route('mahasiswa.home');
});

Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/login', [MahasiswaAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [MahasiswaAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [MahasiswaAuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [MahasiswaAuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/katalog', [MahasiswaAuthController::class, 'katalog'])->name('katalog');
    Route::post('/absensi', [MahasiswaAuthController::class, 'storeAttendance'])->name('absensi.store');
    Route::post('/peminjaman', [MahasiswaAuthController::class, 'storeBorrow'])->name('peminjaman.store');
    Route::patch('/pengembalian/{loan}', [MahasiswaAuthController::class, 'returnBook'])->name('pengembalian.store');
});

Route::middleware('guest')->group(function () {
    Route::get('/admin', [AuthController::class, 'index'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('PostLogin');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', CategoryController::class)->parameters(['kategori' => 'id'])->names('kategori');
    Route::resource('buku', BukuController::class)->parameters(['buku' => 'id'])->names('buku');
    Route::get('anggota/template-import', [AnggotaController::class, 'downloadTemplate'])->name('anggota.template');
    Route::post('anggota/import', [AnggotaController::class, 'import'])->name('anggota.import');
    Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'id'])->names('anggota');

    Route::resource('loans', LoanController::class);
    Route::get('absensi-pengunjung', [VisitorAttendanceController::class, 'index'])->name('absensi.index');
    Route::get('absensi-pengunjung/excel', [VisitorAttendanceController::class, 'exportExcel'])->name('absensi.excel');
    Route::get('absensi-pengunjung/pdf', [VisitorAttendanceController::class, 'exportPdf'])->name('absensi.pdf');

    Route::prefix('laporan')->group(function () {
        Route::get('/buku', [LaporanController::class, 'laporanBuku'])->name('laporan.buku');
        Route::get('/buku/excel', [LaporanController::class, 'ExcelBuku'])->name('laporan.buku.excel');
        Route::get('/buku/pdf', [LaporanController::class, 'PdfBuku'])->name('laporan.buku.pdf');

        Route::get('/dipinjam', [LaporanController::class, 'laporanDipinjam'])->name('laporan.dipinjam');
        Route::get('/pinjam/excel', [LaporanController::class, 'ExcelPinjam'])->name('laporan.pinjam.excel');
        Route::get('/pinjam/pdf', [LaporanController::class, 'PdfPinjam'])->name('laporan.pinjam.pdf');

        Route::get('/terlambat', [LaporanController::class, 'laporanTerlambat'])->name('laporan.terlambat');
        Route::get('/terlambat/excel', [LaporanController::class, 'ExcelTerlambat'])->name('laporan.terlambat.excel');
        Route::get('/terlambat/pdf', [LaporanController::class, 'PdfTerlambat'])->name('laporan.terlambat.pdf');

        Route::get('/bulanan', [LaporanController::class, 'laporanBulanan'])->name('laporan.bulanan');
        Route::get('/bulanan/excel', [LaporanController::class, 'ExcelBulanan'])->name('laporan.bulanan.excel');
        Route::get('/bulanan/pdf', [LaporanController::class, 'PdfBulanan'])->name('laporan.bulanan.pdf');

        Route::get('/pengunjung-bulanan', [LaporanController::class, 'laporanPengunjungBulanan'])->name('laporan.pengunjung.bulanan');
    });

    Route::get('/laporan', [LaporanController::class, 'laporan'])->name('laporan.index');
});
