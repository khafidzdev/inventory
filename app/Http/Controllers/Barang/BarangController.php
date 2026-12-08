<?php

namespace App\Http\Controllers\Barang;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BarangController extends Controller
{
    // tampilkan daftar barang
    public function index(): View
    {
        $products = Product::with(['category', 'unit'])->orderBy('created_at', 'desc')->get();
        $categories = Category::orderBy('nama')->get();
        $units = Unit::orderBy('nama')->get();

        return view('dashboards.Barang.Barang', compact('products', 'categories', 'units'));
    }

    // form tambah barang
    public function create(): View
    {
        $categories = Category::orderBy('nama')->get();
        $units = Unit::orderBy('nama')->get();
        $nextCode = $this->generateNextCode();

        return view('dashboards.Barang.BarangTambah', compact('categories', 'units', 'nextCode'));
    }

    // simpan barang baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $imagePath = $request->hasFile('image') ? $this->storeResizedImage($request->file('image')) : null;

        Product::create([
            'kategori_id' => $validated['category_id'],
            'satuan_id' => $validated['unit_id'],
            'kode' => ! empty($validated['code']) ? strtoupper($validated['code']) : $this->generateNextCode(),
            'sku' => $validated['sku'],
            'nama' => $validated['name'],
            'gambar' => $imagePath,
            'harga_beli' => $validated['purchase_price'],
            'harga_jual' => $validated['selling_price'],
            'stok' => $validated['stock'],
            'kadaluarsa' => $validated['expiry_date'] ?? null,
            'aktif' => $request->boolean('is_active'),
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    // form edit barang
    public function edit(Product $product): View
    {
        $categories = Category::orderBy('nama')->get();
        $units = Unit::orderBy('nama')->get();

        return view('dashboards.Barang.BarangEdit', compact('product', 'categories', 'units'));
    }

    // perbarui data barang
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);

        if ($request->hasFile('image')) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
            $product->gambar = $this->storeResizedImage($request->file('image'));
        }

        $product->update([
            'kategori_id' => $validated['category_id'],
            'satuan_id' => $validated['unit_id'],
            'kode' => ! empty($validated['code']) ? strtoupper($validated['code']) : ($product->kode ?: $this->generateNextCode()),
            'sku' => $validated['sku'],
            'nama' => $validated['name'],
            'harga_beli' => $validated['purchase_price'],
            'harga_jual' => $validated['selling_price'],
            'stok' => $validated['stock'],
            'kadaluarsa' => $validated['expiry_date'] ?? null,
            'aktif' => $request->boolean('is_active'),
        ]);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    // hapus barang
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $productName = $product->nama;
        $product->delete();

        return redirect()->route('products.index')->with('success', "Produk {$productName} berhasil dihapus.");
    }

    // hapus banyak barang sekaligus
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        $products = Product::whereIn('id', $ids)->get();
        foreach ($products as $product) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
            $product->delete();
        }

        return redirect()->route('products.index')->with('success', $products->count() . ' produk berhasil dihapus.');
    }

    // form impor barang csv
    public function importForm(): View
    {
        return view('dashboards.Barang.BarangImpor');
    }

    // unduh contoh template csv barang
    public function importTemplate(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['nama', 'kategori', 'satuan', 'sku', 'harga_beli', 'harga_jual', 'stok', 'kadaluarsa', 'aktif']);
            fputcsv($out, ['Mouse Wireless M170', 'Elektronik', 'PCS', '', '120000', '165000', '25', '', '1']);
            fputcsv($out, ['Kertas HVS A4', 'Alat Tulis', 'BOX', 'PRD-HVS-01', '40000', '55000', '50', '2027-12-31', '1']);
            fclose($out);
        }, 'contoh-impor-barang.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // proses impor barang dari file csv
    public function importStore(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ], [
            'file.required' => 'File CSV wajib dipilih.',
            'file.mimes' => 'Format file harus CSV (.csv).',
            'file.max' => 'Ukuran file maksimal 5MB.',
        ]);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        if ($handle === false) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = ($firstLine !== false && substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        $header = fgetcsv($handle, 0, $delimiter);
        if (! $header) {
            fclose($handle);

            return back()->with('error', 'File CSV kosong.');
        }

        $normalizedHeader = array_map(fn ($h) => strtolower(trim((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) $h))), $header);
        $imported = 0;

        DB::transaction(function () use ($handle, $delimiter, $normalizedHeader, &$imported): void {
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (count(array_filter($row, fn ($v) => trim((string) $v) !== '')) === 0) {
                    continue;
                }

                $mapped = [];
                foreach ($normalizedHeader as $idx => $col) {
                    $mapped[$col] = isset($row[$idx]) ? trim((string) $row[$idx]) : '';
                }

                $name = $mapped['nama'] ?? '';
                $categoryName = $mapped['kategori'] ?? '';
                $unitName = $mapped['satuan'] ?? '';

                if ($name === '' || $categoryName === '' || $unitName === '') {
                    continue;
                }

                $sku = $mapped['sku'] ?? '';
                if ($sku !== '' && Product::where('sku', $sku)->exists()) {
                    continue;
                }

                $category = Category::whereRaw('LOWER(nama) = ?', [strtolower($categoryName)])
                    ->orWhereRaw('LOWER(kode) = ?', [strtolower($categoryName)])
                    ->first();

                if (! $category) {
                    $catCode = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $categoryName), 0, 8) ?: 'CAT');
                    while (Category::where('kode', $catCode)->exists()) {
                        $catCode = substr($catCode, 0, 5) . random_int(100, 999);
                    }
                    $category = Category::create(['kode' => $catCode, 'nama' => mb_substr($categoryName, 0, 100)]);
                }

                $unit = Unit::whereRaw('LOWER(nama) = ?', [strtolower($unitName)])
                    ->orWhereRaw('LOWER(kode) = ?', [strtolower($unitName)])
                    ->first();

                if (! $unit) {
                    $unitCode = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $unitName), 0, 10) ?: 'PCS');
                    while (Unit::where('kode', $unitCode)->exists()) {
                        $unitCode = substr($unitCode, 0, 7) . random_int(10, 99);
                    }
                    $unit = Unit::create(['kode' => $unitCode, 'nama' => mb_substr($unitName, 0, 50)]);
                }

                $buyPrice = is_numeric($mapped['harga_beli'] ?? '') ? max(0, (float) $mapped['harga_beli']) : 0;
                $sellPrice = is_numeric($mapped['harga_jual'] ?? '') ? max(0, (float) $mapped['harga_jual']) : 0;
                $stock = is_numeric($mapped['stok'] ?? '') ? max(0, (int) $mapped['stok']) : 0;
                $expiryRaw = $mapped['kadaluarsa'] ?? '';
                $expiryDate = ($expiryRaw !== '' && strtotime($expiryRaw) !== false) ? date('Y-m-d', strtotime($expiryRaw)) : null;
                $activeRaw = $mapped['aktif'] ?? '1';
                $isActive = ! in_array(strtolower($activeRaw), ['0', 'false', 'nonaktif', 'tidak'], true);

                Product::create([
                    'kategori_id' => $category->id,
                    'satuan_id' => $unit->id,
                    'kode' => $this->generateNextCode(),
                    'sku' => $sku !== '' ? mb_substr($sku, 0, 64) : $this->generateNextSku(),
                    'nama' => mb_substr($name, 0, 255),
                    'harga_beli' => $buyPrice,
                    'harga_jual' => $sellPrice,
                    'stok' => $stock,
                    'kadaluarsa' => $expiryDate,
                    'aktif' => $isActive,
                ]);

                $imported++;
            }
        });

        fclose($handle);

        if ($imported === 0) {
            return back()->with('error', 'Tidak ada data barang valid yang berhasil diimpor. Pastikan kolom "nama", "kategori", dan "satuan" terisi serta SKU belum duplikat.');
        }

        return redirect()->route('products.index')->with('success', "{$imported} data barang berhasil diimpor.");
    }

    // generate sku otomatis (PRD-0001, dst)
    private function generateNextSku(): string
    {
        $next = Product::count() + 1;
        do {
            $candidate = 'PRD-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Product::where('sku', $candidate)->exists());

        return $candidate;
    }

    // generate kode barang otomatis (BR0001, dst)
    private function generateNextCode(): string
    {
        $latest = Product::where('kode', 'like', 'BR%')
            ->orderByRaw('LENGTH(kode) DESC')
            ->orderBy('kode', 'desc')
            ->value('kode');

        $nextNumber = 1;
        if ($latest && preg_match('/^BR(\d+)$/i', $latest, $matches)) {
            $nextNumber = (int) $matches[1] + 1;
        }

        do {
            $candidate = 'BR' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $nextNumber++;
        } while (Product::where('kode', $candidate)->exists());

        return $candidate;
    }

    // validasi input barang
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:kategori,id'],
            'unit_id' => ['required', 'exists:satuan,id'],
            'code' => ['nullable', 'string', 'max:50', 'alpha_dash', Rule::unique('barang', 'kode')->ignore($product?->id)],
            'sku' => ['required', 'string', 'max:64', Rule::unique('barang', 'sku')->ignore($product?->id)],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['nullable', 'date'],
            'is_active' => ['required', 'in:0,1'],
        ], [
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'unit_id.required' => 'Satuan produk wajib dipilih.',
            'unit_id.exists' => 'Satuan yang dipilih tidak valid.',
            'code.alpha_dash' => 'Kode barang hanya boleh berisi huruf, angka, strip, dan garis bawah.',
            'code.unique' => 'Kode barang sudah digunakan oleh produk lain.',
            'sku.required' => 'SKU produk wajib diisi.',
            'sku.unique' => 'SKU produk sudah digunakan oleh produk lain.',
            'name.required' => 'Nama produk wajib diisi.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
            'purchase_price.numeric' => 'Harga beli harus berupa angka.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.numeric' => 'Harga jual harus berupa angka.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok produk harus berupa angka bulat.',
            'is_active.required' => 'Status produk wajib dipilih.',
        ]);
    }

    // resize & crop gambar produk jadi persegi 400x400
    private function storeResizedImage(UploadedFile $file, int $targetSize = 400): string
    {
        $raw = file_get_contents($file->getRealPath());
        $source = $raw !== false ? @imagecreatefromstring($raw) : false;

        if ($source === false) {
            return $file->store('products', 'public');
        }

        $srcWidth = imagesx($source);
        $srcHeight = imagesy($source);
        $cropSize = min($srcWidth, $srcHeight);
        $srcX = (int) floor(($srcWidth - $cropSize) / 2);
        $srcY = (int) floor(($srcHeight - $cropSize) / 2);

        $canvas = imagecreatetruecolor($targetSize, $targetSize);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        imagefilledrectangle($canvas, 0, 0, $targetSize, $targetSize, imagecolorallocatealpha($canvas, 0, 0, 0, 127));
        imagecopyresampled($canvas, $source, 0, 0, $srcX, $srcY, $targetSize, $targetSize, $cropSize, $cropSize);

        ob_start();
        $extension = 'jpg';
        if (function_exists('imagewebp')) {
            imagewebp($canvas, null, 85);
            $extension = 'webp';
        } else {
            imagejpeg($canvas, null, 85);
        }
        $encoded = ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        if ($encoded === false || $encoded === '') {
            return $file->store('products', 'public');
        }

        $path = 'products/' . Str::uuid() . '.' . $extension;
        Storage::disk('public')->put($path, $encoded);

        return $path;
    }
}
