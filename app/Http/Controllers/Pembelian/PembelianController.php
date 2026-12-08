<?php

namespace App\Http\Controllers\Pembelian;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PembelianController extends Controller
{
    // tampilkan daftar pembelian
    public function index(): View
    {
        $purchases = Purchase::with(['supplier', 'user', 'items'])
            ->orderBy('tanggal_pembelian', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboards.Pembelian.Pembelian', compact('purchases'));
    }

    // form tambah pembelian
    public function create(): View
    {
        $suppliers = Supplier::where('aktif', true)->orderBy('nama')->get();
        $products = Product::with('unit')->where('aktif', true)->orderBy('nama')->get();

        return view('dashboards.Pembelian.PembelianTambah', compact('suppliers', 'products'));
    }

    // simpan pembelian dan tambah stok barang
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'supplier_id' => ['required', 'exists:supplier,id'],
            'purchase_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:barang,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
            'items.*.selling_price' => ['nullable', 'numeric', 'min:0'],
        ], [
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'purchase_date.required' => 'Tanggal pembelian wajib diisi.',
            'items.required' => 'Minimal harus ada 1 barang dalam pembelian.',
            'items.min' => 'Minimal harus ada 1 barang dalam pembelian.',
            'items.*.product_id.required' => 'Barang wajib dipilih.',
            'items.*.quantity.required' => 'Qty wajib diisi.',
            'items.*.quantity.min' => 'Qty minimal 1.',
            'items.*.price.required' => 'Harga beli wajib diisi.',
        ]);

        $purchase = DB::transaction(function () use ($validated, $request) {
            $totalAmount = 0;
            $lineItems = [];

            foreach ($validated['items'] as $item) {
                $qty = (int) $item['quantity'];
                $price = (float) $item['price'];
                $subtotal = $qty * $price;
                $totalAmount += $subtotal;

                $lineItems[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $qty,
                    'price' => $price,
                    'selling_price' => isset($item['selling_price']) && $item['selling_price'] !== '' ? (float) $item['selling_price'] : null,
                    'subtotal' => $subtotal,
                ];
            }

            $purchase = Purchase::create([
                'no_pembelian' => $this->generatePurchaseNumber(),
                'supplier_id' => $validated['supplier_id'],
                'pengguna_id' => $request->user()->id,
                'tanggal_pembelian' => $validated['purchase_date'],
                'total' => $totalAmount,
                'catatan' => $validated['notes'] ?? null,
            ]);

            foreach ($lineItems as $line) {
                PurchaseItem::create([
                    'pembelian_id' => $purchase->id,
                    'barang_id' => $line['product_id'],
                    'jumlah' => $line['quantity'],
                    'harga' => $line['price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $product = Product::find($line['product_id']);
                if ($product) {
                    $product->stok += $line['quantity'];
                    $product->harga_beli = $line['price'];
                    if ($line['selling_price'] !== null) {
                        $product->harga_jual = $line['selling_price'];
                    }
                    $product->save();
                }
            }

            return $purchase;
        });

        return redirect()
            ->route('purchases.index')
            ->with('success', "Pembelian {$purchase->no_pembelian} berhasil disimpan dan stok bertambah.");
    }

    // tampilkan detail pembelian
    public function show(Purchase $purchase): View
    {
        $purchase->load(['supplier', 'user', 'items.product.unit']);

        return view('dashboards.Pembelian.PembelianDetail', compact('purchase'));
    }

    // hapus pembelian dan kurangi stok barang
    public function destroy(Purchase $purchase): RedirectResponse
    {
        try {
            DB::transaction(function () use ($purchase) {
                $purchase->load('items');

                foreach ($purchase->items as $item) {
                    $product = Product::lockForUpdate()->find($item->barang_id);
                    if ($product && $product->stok < $item->jumlah) {
                        throw ValidationException::withMessages([
                            'stock' => "Stok {$product->nama} tidak cukup untuk membatalkan pembelian ini.",
                        ]);
                    }
                }

                foreach ($purchase->items as $item) {
                    Product::where('id', $item->barang_id)->decrement('stok', $item->jumlah);
                }

                $purchase->delete();
            });
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()
            ->route('purchases.index')
            ->with('success', "Data pembelian {$purchase->no_pembelian} berhasil dihapus.");
    }

    // hapus banyak pembelian sekaligus dan kurangi stok
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        try {
            $count = DB::transaction(function () use ($ids): int {
                $purchases = Purchase::with('items')->whereIn('id', $ids)->get();
                foreach ($purchases as $purchase) {
                    foreach ($purchase->items as $item) {
                        $product = Product::lockForUpdate()->find($item->barang_id);
                        if ($product && $product->stok < $item->jumlah) {
                            throw ValidationException::withMessages([
                                'stock' => "Stok {$product->nama} tidak cukup untuk membatalkan pembelian {$purchase->no_pembelian}.",
                            ]);
                        }
                    }

                    foreach ($purchase->items as $item) {
                        Product::where('id', $item->barang_id)->decrement('stok', $item->jumlah);
                    }

                    $purchase->delete();
                }

                return $purchases->count();
            });
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()->route('purchases.index')->with('success', "{$count} data pembelian berhasil dihapus.");
    }

    // generate nomor pembelian otomatis
    private function generatePurchaseNumber(): string
    {
        $prefix = 'PB-' . now()->format('Ymd') . '-';
        $latest = Purchase::where('no_pembelian', 'like', $prefix . '%')
            ->orderBy('no_pembelian', 'desc')
            ->value('no_pembelian');

        $next = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
            $next = (int) $matches[1] + 1;
        }

        do {
            $candidate = $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
            $next++;
        } while (Purchase::where('no_pembelian', $candidate)->exists());

        return $candidate;
    }
}
