<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Anggota;
use App\Models\LoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $baseQuery = Loan::with(['anggota', 'Details.book']);

        $loans = (clone $baseQuery)
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('anggota', function ($m) use ($search) {
                        $m->where('nama', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%")
                            ->orWhere('program_studi', 'like', "%{$search}%");
                    })->orWhereHas('Details.book', function ($b) use ($search) {
                        $b->where('judul', 'like', "%{$search}%")
                            ->orWhere('penulis', 'like', "%{$search}%")
                            ->orWhere('induk', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $allLoans = (clone $baseQuery)->get();
        $today = now()->startOfDay();
        $rekap = [
            'total_transaksi' => $allLoans->count(),
            'sedang_dipinjam' => $allLoans->where('status', 'dipinjam')->count(),
            'dikembalikan' => $allLoans->where('status', 'dikembalikan')->count(),
            'terlambat_aktif' => $allLoans->filter(function ($loan) use ($today) {
                return $loan->status === 'dipinjam'
                    && $loan->tanggal_kembali
                    && \Carbon\Carbon::parse($loan->tanggal_kembali)->startOfDay()->lt($today);
            })->count(),
            'total_denda' => $allLoans->sum(fn ($loan) => $loan->denda_berjalan),
            'total_buku_dipinjam' => $allLoans->sum(function ($loan) {
                return $loan->Details->sum('jumlah');
            }),
            'mahasiswa_terlibat' => $allLoans->pluck('anggota_id')->filter()->unique()->count(),
        ];

        return view('page.loans.index', compact('loans', 'rekap', 'status', 'search'));
    }

    public function create(Request $request)
    {
        $anggota = Anggota::orderBy('nama')->get();
        $books = Book::orderBy('judul')->get();
        return view('page.loans.create', compact('anggota', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'book_id' => 'required|array|min:1',
            'book_id.*' => 'required|exists:books,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'integer|min:1',
        ]);

        $anggota = Anggota::findOrFail($validated['anggota_id']);
        if (($anggota->status_mahasiswa ?? 'aktif') !== 'aktif') {
            return back()->withInput()->with('error', 'Mahasiswa nonaktif tidak dapat melakukan peminjaman.');
        }

        try {
            DB::beginTransaction();

            $loan = Loan::create([
                'anggota_id' => $validated['anggota_id'],
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'jam_pinjam' => now()->format('H:i:s'),
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'status' => 'dipinjam',
            ]);

            foreach ($validated['book_id'] as $index => $bookId) {
                $jumlah = $validated['jumlah'][$index];
                $book = Book::findOrFail($bookId);

                if ($book->jumlah_eksemplar < $jumlah) {
                    DB::rollBack();
                    return back()->withInput()->with('error', "Stok buku '{$book->judul}' tidak mencukupi.");
                }

                $book->decrement('jumlah_eksemplar', $jumlah);

                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'book_id' => $bookId,
                    'jumlah' => $jumlah,
                ]);
            }

            DB::commit();
            return redirect()->route('loans.show', $loan->id)->with('success', 'Peminjaman berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $loan = Loan::with(['anggota', 'Details.book'])->findOrFail($id);
        return view('page.loans.show', compact('loan'));
    }

    public function edit($id)
    {
        $loan = Loan::with('Details.book')->findOrFail($id);
        $anggotas = Anggota::all();
        $books = Book::all();
        return view('page.loans.edit', compact('loan', 'anggotas', 'books'));
    }

    public function update(Request $request, $id)
    {
        $loan = Loan::with('Details.book')->findOrFail($id);

        if (strtolower($loan->status) === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $tanggalKembaliAktual = now();
        $batasWaktu = \Carbon\Carbon::parse($loan->tanggal_kembali);
        $terlambat = $tanggalKembaliAktual->gt($batasWaktu) ? $tanggalKembaliAktual->diffInDays($batasWaktu) : 0;
        $denda = min($terlambat * Loan::DENDA_PER_HARI, Loan::DENDA_MAKSIMAL);

        DB::transaction(function () use ($loan, $tanggalKembaliAktual, $denda) {
            $loan->update([
                'status' => 'dikembalikan',
                'tanggal_pengembalian' => $tanggalKembaliAktual,
                'jam_pengembalian' => $tanggalKembaliAktual->format('H:i:s'),
                'denda' => $denda,
                'returned_by' => 'admin',
            ]);

            foreach ($loan->Details as $detail) {
                $detail->book->increment('jumlah_eksemplar', $detail->jumlah);
            }
        });

        return redirect()->route('loans.index')->with('success', 'Buku berhasil dikembalikan. Denda: Rp ' . number_format($denda, 0, ',', '.'));
    }

    public function destroy($id)
    {
        $loan = Loan::with('Details.book')->findOrFail($id);

        DB::transaction(function () use ($loan) {
            if ($loan->status === 'dipinjam') {
                foreach ($loan->Details as $detail) {
                    $detail->book->increment('jumlah_eksemplar', $detail->jumlah);
                }
            }
            $loan->delete();
        });

        return redirect()->route('loans.index')->with('success', 'Transaksi peminjaman berhasil dihapus.');
    }

}