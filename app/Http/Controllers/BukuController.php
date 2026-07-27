<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Http\Requests\BukuRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('nama')->get();
        $search = $request->search;
        $categoryId = $request->category_id;

        $buku = Book::with('category')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('program_studi', 'like', "%{$search}%")
                        ->orWhere('induk', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($cat) => $cat->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($categoryId, fn ($query) => $query->where('category_id', $categoryId))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('page.buku.index', compact('buku', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('status', 'aktif')->orderBy('nama')->get();
        return view('page.buku.create', compact('categories'));
    }

    public function store(BukuRequest $request)
    {
        try {
            $data = $request->validated();
            $data['kategori'] = 'lainnya';
            $data['cover_image'] = $this->uploadCover($request) ?: null;

            Book::create($data);
            return redirect()->route('buku.index')->with('success', 'Buku berhasil disimpan.');
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan buku: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan buku.');
        }
    }

    public function show($id) {}

    public function edit($id)
    {
        $data = Book::with('category')->findOrFail($id);
        $categories = Category::where('status', 'aktif')->orderBy('nama')->get();
        return view('page.buku.edit', compact('data', 'categories'));
    }

    public function update(BukuRequest $request, $id)
    {
        $buku = Book::findOrFail($id);
        $data = $request->validated();
        $data['kategori'] = 'lainnya';

        $newCover = $this->uploadCover($request);
        if ($newCover) {
            $this->deleteCover($buku->cover_image);
            $data['cover_image'] = $newCover;
        }

        $buku->update($data);
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $buku = Book::findOrFail($id);
        $this->deleteCover($buku->cover_image);
        $buku->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus.');
    }

    private function uploadCover(Request $request): ?string
    {
        if (!$request->hasFile('cover_image')) {
            return null;
        }

        $file = $request->file('cover_image');
        $filename = now()->format('YmdHis') . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $folder = public_path('uploads/books');

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $file->move($folder, $filename);
        return 'uploads/books/' . $filename;
    }

    private function deleteCover(?string $path): void
    {
        if (!$path) {
            return;
        }

        if (str_starts_with($path, 'uploads/')) {
            $fullPath = public_path($path);
            if (is_file($fullPath)) {
                unlink($fullPath);
            }
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
