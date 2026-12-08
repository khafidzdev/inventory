<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KategoriController extends Controller
{
    // tampilkan daftar kategori
    public function index(): View
    {
        $categories = Category::withCount('products')->orderBy('nama')->get();

        return view('dashboards.Kategori.Kategori', compact('categories'));
    }

    // form tambah kategori
    public function create(): View
    {
        $nextCode = $this->generateNextCode();

        return view('dashboards.Kategori.KategoriTambah', compact('nextCode'));
    }

    // simpan kategori baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);

        Category::create([
            'kode' => ! empty($validated['code']) ? strtoupper($validated['code']) : $this->generateNextCode(),
            'nama' => $validated['name'],
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // form edit kategori
    public function edit(Category $category): View
    {
        return view('dashboards.Kategori.KategoriEdit', compact('category'));
    }

    // perbarui data kategori
    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $this->validateCategory($request, $category);

        $category->update([
            'kode' => strtoupper($validated['code']),
            'nama' => $validated['name'],
        ]);

        return redirect()->route('categories.index')->with('success', 'Data kategori berhasil diperbarui.');
    }

    // hapus kategori
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh beberapa produk.');
        }

        $categoryName = $category->nama;
        $category->delete();

        return redirect()->route('categories.index')->with('success', "Kategori {$categoryName} berhasil dihapus.");
    }

    // hapus banyak kategori sekaligus
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        $deleted = 0;
        $skipped = 0;
        foreach (Category::withCount('products')->whereIn('id', $ids)->get() as $category) {
            if ($category->products_count > 0) {
                $skipped++;
                continue;
            }
            $category->delete();
            $deleted++;
        }

        if ($deleted === 0) {
            return back()->with('error', 'Kategori yang dipilih masih digunakan oleh produk sehingga tidak dapat dihapus.');
        }

        $msg = "{$deleted} kategori berhasil dihapus.";
        if ($skipped > 0) {
            $msg .= " ({$skipped} dilewati karena masih digunakan produk.)";
        }

        return redirect()->route('categories.index')->with('success', $msg);
    }

    // validasi input kategori
    private function validateCategory(Request $request, ?Category $category = null): array
    {
        $codeRule = $category
            ? ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('kategori', 'kode')->ignore($category->id)]
            : ['nullable', 'string', 'max:50', 'alpha_dash', 'unique:kategori,kode'];

        return $request->validate([
            'code' => $codeRule,
            'name' => ['required', 'string', 'max:100'],
        ], [
            'code.required' => 'Kode kategori wajib diisi.',
            'code.alpha_dash' => 'Kode kategori hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'code.unique' => 'Kode kategori sudah digunakan.',
            'name.required' => 'Nama kategori wajib diisi.',
        ]);
    }

    // generate kode kategori otomatis (KT0001, dst)
    private function generateNextCode(): string
    {
        $latest = Category::where('kode', 'like', 'KT%')
            ->orderByRaw('LENGTH(kode) DESC')
            ->orderBy('kode', 'desc')
            ->value('kode');

        $nextNumber = 1;
        if ($latest && preg_match('/^KT(\d+)$/i', $latest, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        do {
            $candidate = 'KT' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Category::where('kode', $candidate)->exists());

        return $candidate;
    }
}
