<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PenjualanController extends Controller
{
    // tampilkan halaman kasir / POS
    public function index(): View
    {
        $products = Product::with(['category', 'unit'])
            ->where('aktif', true)
            ->orderBy('nama')
            ->get();

        $categories = Category::orderBy('nama')->get();
        $customers = Customer::where('aktif', true)->orderBy('nama')->get();

        $printTransaction = null;
        if (session('print_transaction_id')) {
            $printTransaction = Transaction::with(['user', 'customer', 'items.product.unit'])
                ->find(session('print_transaction_id'));
        }

        return view('dashboards.Kasir.Pos', compact('products', 'categories', 'customers', 'printTransaction'));
    }

    // proses checkout dan kurangi stok
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['nullable', 'exists:pelanggan,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:barang,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['sometimes', 'in:cash'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'items.required' => 'Keranjang belanja tidak boleh kosong.',
            'items.min' => 'Pilih minimal 1 produk untuk diproses.',
            'items.*.product_id.required' => 'Produk tidak valid.',
            'items.*.product_id.exists' => 'Produk tidak ditemukan.',
            'items.*.quantity.required' => 'Jumlah produk wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah produk harus berupa angka bulat.',
            'items.*.quantity.min' => 'Jumlah minimal setiap produk adalah 1.',
            'payment_method.in' => 'Metode pembayaran hanya mendukung Tunai (Cash).',
            'paid_amount.required' => 'Jumlah bayar wajib diisi.',
            'paid_amount.numeric' => 'Jumlah bayar harus berupa angka.',
            'paid_amount.min' => 'Jumlah bayar tidak boleh negatif.',
        ]);

        $requestedQuantities = [];
        foreach ($validated['items'] as $item) {
            $productId = $item['product_id'];
            $requestedQuantities[$productId] = ($requestedQuantities[$productId] ?? 0) + (int) $item['quantity'];
        }

        $transaction = DB::transaction(function () use ($validated, $requestedQuantities) {
            $totalAmount = 0;
            $lineItems = [];

            foreach ($requestedQuantities as $productId => $qty) {
                $product = Product::lockForUpdate()->findOrFail($productId);

                if (!$product->aktif) {
                    throw ValidationException::withMessages([
                        'items' => "Produk {$product->nama} sedang nonaktif dan tidak dapat dijual.",
                    ]);
                }

                if ($product->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->nama} tidak mencukupi (tersedia: {$product->stok}).",
                    ]);
                }

                $price = (float) $product->harga_jual;
                $subtotal = $price * $qty;
                $totalAmount += $subtotal;

                $lineItems[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ];
            }

            $paidAmount = (float) $validated['paid_amount'];

            if ($paidAmount < $totalAmount) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Jumlah bayar kurang dari total belanja (Rp ' . number_format($totalAmount, 0, ',', '.') . ').',
                ]);
            }

            $changeAmount = $paidAmount - $totalAmount;

            $customer = ! empty($validated['customer_id']) ? Customer::find($validated['customer_id']) : null;

            $transaction = Transaction::create([
                'no_faktur' => 'INV-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'pengguna_id' => Auth::id(),
                'pelanggan_id' => $customer?->id,
                'nama_pelanggan' => $customer?->nama ?? 'Walk-in Customer',
                'total' => $totalAmount,
                'jumlah_bayar' => $paidAmount,
                'kembalian' => $changeAmount,
                'metode_pembayaran' => 'cash',
                'catatan' => $validated['notes'] ?? null,
            ]);

            foreach ($lineItems as $line) {
                TransactionItem::create([
                    'penjualan_id' => $transaction->id,
                    'barang_id' => $line['product']->id,
                    'jumlah' => $line['quantity'],
                    'harga' => $line['price'],
                    'subtotal' => $line['subtotal'],
                ]);

                $line['product']->decrement('stok', $line['quantity']);
            }

            return $transaction;
        });

        if ($request->input('action') === 'save') {
            return redirect()
                ->route('cashier.index')
                ->with('success', "Transaksi {$transaction->no_faktur} berhasil disimpan.");
        }

        if ($request->input('action') === 'save_print') {
            return redirect()
                ->route('cashier.index')
                ->with('success', "Transaksi {$transaction->no_faktur} berhasil diproses.")
                ->with('print_transaction_id', $transaction->id);
        }

        return redirect()
            ->route('cashier.show', $transaction)
            ->with('success', "Transaksi {$transaction->no_faktur} berhasil diproses.");
    }

    // tampilkan riwayat transaksi penjualan
    public function history(Request $request): View
    {
        $query = Transaction::with(['user', 'customer', 'items.product']);

        if ($request->user()?->isCashier()) {
            $query->where('pengguna_id', $request->user()->id);
        } elseif ($request->filled('user_id')) {
            $query->where('pengguna_id', $request->string('user_id')->toString());
        }

        if ($request->filled('customer_id')) {
            $customerFilter = $request->string('customer_id')->toString();
            if ($customerFilter === 'walk-in') {
                $query->whereNull('pelanggan_id');
            } else {
                $query->where('pelanggan_id', $customerFilter);
            }
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->string('start_date')->toString());
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->string('end_date')->toString());
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();
        $customers = Customer::orderBy('nama')->get(['id', 'nama']);
        $users = User::whereIn('peran', ['super_admin', 'cashier'])->orderBy('nama')->get(['id', 'nama']);
        $todaySalesQuery = Transaction::whereDate('created_at', today());
        if ($request->user()?->isCashier()) {
            $todaySalesQuery->where('pengguna_id', $request->user()->id);
        }
        $todaySales = $todaySalesQuery->sum('total');

        return view('dashboards.Kasir.Riwayat', compact('transactions', 'customers', 'users', 'todaySales'));
    }

    // tampilkan struk transaksi
    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'customer', 'items.product.unit']);

        return view('dashboards.Kasir.Struk', compact('transaction'));
    }

    // hapus transaksi penjualan dan kembalikan stok barang
    public function destroy(Transaction $transaction): RedirectResponse
    {
        $invoice = $transaction->no_faktur;

        DB::transaction(function () use ($transaction): void {
            $transaction->load('items');
            foreach ($transaction->items as $item) {
                Product::where('id', $item->barang_id)->increment('stok', $item->jumlah);
            }
            $transaction->delete();
        });

        return redirect()->route('cashier.history')->with('success', "Transaksi {$invoice} berhasil dihapus.");
    }

    // hapus banyak transaksi penjualan sekaligus dan kembalikan stok
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'string'],
        ])['ids'];

        $count = DB::transaction(function () use ($ids): int {
            $transactions = Transaction::with('items')->whereIn('id', $ids)->get();
            foreach ($transactions as $transaction) {
                foreach ($transaction->items as $item) {
                    Product::where('id', $item->barang_id)->increment('stok', $item->jumlah);
                }
                $transaction->delete();
            }

            return $transactions->count();
        });

        return redirect()->route('cashier.history')->with('success', "{$count} transaksi penjualan berhasil dihapus.");
    }
}
