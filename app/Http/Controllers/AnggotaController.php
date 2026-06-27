<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\AnggotaRequest;
use App\Imports\MahasiswaImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $anggota = Anggota::when($search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                ->orWhere('no_telp', 'like', "%{$search}%")
                ->orWhere('nim', 'like', "%{$search}%")
                ->orWhere('nomor_ktm', 'like', "%{$search}%")
                ->orWhere('kode_ktm', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('page.anggota.index', compact('anggota'));
    }


    public function import(Request $request)
    {
        $request->validate([
            'file_mahasiswa' => ['required', 'file', 'mimes:csv,txt,xlsx,xls', 'max:4096'],
        ], [
            'file_mahasiswa.required' => 'File data mahasiswa wajib dipilih.',
            'file_mahasiswa.mimes' => 'Format file harus CSV, XLS, atau XLSX.',
        ]);

        try {
            $import = new MahasiswaImport();
            Excel::import($import, $request->file('file_mahasiswa'));

            return redirect()->route('anggota.index')
                ->with('success', "Import mahasiswa selesai. Data baru: {$import->created}, diperbarui: {$import->updated}, dilewati: {$import->skipped}.")
                ->with('import_errors', $import->errors);
        } catch (\Throwable $e) {
            Log::error('Gagal import mahasiswa: ' . $e->getMessage());
            return back()->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $path = database_path('import_templates/mahasiswa_import_template.csv');

        if (!file_exists($path)) {
            abort(404, 'Template import mahasiswa tidak ditemukan.');
        }

        return Response::download($path, 'template_import_mahasiswa.csv');
    }

    public function create()
    {
        return view('page.anggota.create');
    }

    public function store(AnggotaRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated = $this->normalizeMahasiswaData($validated);
            Anggota::create($validated);
            return redirect()->route('anggota.index')->with('success', 'Data mahasiswa berhasil disimpan.');
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan mahasiswa: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan mahasiswa: ' . $e->getMessage());
        }
    }

    public function show($id) {}

    public function edit(string $id)
    {
        $data = Anggota::findOrFail($id);
        return view('page.anggota.edit', compact('data'));
    }

    public function update(AnggotaRequest $request, $id)
    {
        $anggota = Anggota::findOrFail($id);
        $validated = $request->validated();
        $validated = $this->normalizeMahasiswaData($validated);
        $anggota->update($validated);
        return redirect()->route('anggota.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }


    private function normalizeMahasiswaData(array $validated): array
    {
        $nim = $validated['nim'] ?? null;

        $validated['nomor_ktm'] = $validated['nomor_ktm'] ?? $nim;
        $validated['kode_ktm'] = $validated['kode_ktm'] ?? $nim;
        $validated['fakultas'] = $validated['fakultas'] ?? '-';
        $validated['alamat'] = $validated['alamat'] ?? '-';
        $validated['no_telp'] = $validated['no_telp'] ?? '-';
        $validated['status_mahasiswa'] = $validated['status_mahasiswa'] ?? 'aktif';

        return $validated;
    }

    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();
        return redirect()->route('anggota.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
