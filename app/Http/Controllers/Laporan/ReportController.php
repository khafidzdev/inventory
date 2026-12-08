<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\CashierShift;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    // tampilkan laporan penjualan
    public function sales(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $query = Transaction::with(['user', 'items'])
            ->whereBetween('created_at', [
                $startDate->copy()->startOfDay(),
                $endDate->copy()->endOfDay(),
            ]);

        if ($request->user()?->isCashier()) {
            $query->where('pengguna_id', $request->user()->id);
        }

        $transactions = $query->orderBy('created_at', 'desc')->get();

        $totalTransactions = $transactions->count();
        $totalRevenue = $transactions->sum('total');
        $totalItemsSold = $transactions->sum(fn (Transaction $trx) => $trx->items->sum('jumlah'));

        return view('dashboards.Laporan.Penjualan', [
            'transactions' => $transactions,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'totalTransactions' => $totalTransactions,
            'totalRevenue' => $totalRevenue,
            'totalItemsSold' => $totalItemsSold,
        ]);
    }

    // tampilkan laporan stok barang
    public function stock(Request $request): View
    {
        $filter = $request->string('filter')->toString();
        if (!in_array($filter, ['all', 'out'], true)) {
            $filter = 'all';
        }

        $query = Product::with(['category', 'unit'])->orderBy('nama');

        if ($filter === 'out') {
            $query->where('stok', '<=', 0);
        }

        $products = $query->get();

        $allProducts = Product::query()->get(['stok']);
        $totalProducts = $allProducts->count();
        $totalStockUnits = $allProducts->sum('stok');
        $outOfStockCount = $allProducts->filter(fn ($p) => $p->stok <= 0)->count();

        return view('dashboards.Laporan.Stok', compact(
            'products',
            'filter',
            'totalProducts',
            'totalStockUnits',
            'outOfStockCount'
        ));
    }

    // tampilkan laporan pembelian
    public function purchases(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $query = Purchase::with(['supplier', 'user', 'items'])
            ->whereBetween('tanggal_pembelian', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]);

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->string('supplier_id')->toString());
        }

        $purchases = $query->orderBy('tanggal_pembelian', 'desc')->get();
        $suppliers = Supplier::orderBy('nama')->get(['id', 'nama']);

        $totalTransactions = $purchases->count();
        $totalAmount = $purchases->sum('total');
        $totalItemsPurchased = $purchases->sum(fn (Purchase $p) => $p->items->sum('jumlah'));

        return view('dashboards.Laporan.Pembelian', [
            'purchases' => $purchases,
            'suppliers' => $suppliers,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'totalTransactions' => $totalTransactions,
            'totalAmount' => $totalAmount,
            'totalItemsPurchased' => $totalItemsPurchased,
        ]);
    }

    // tampilkan laporan untung dan rugi
    public function profitLoss(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $transactions = Transaction::with(['user', 'customer', 'items.product'])
            ->whereBetween('created_at', [
                $startDate->copy()->startOfDay(),
                $endDate->copy()->endOfDay(),
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $totalRevenue = (float) $transactions->sum('total');
        $totalPaidSales = (float) $transactions->sum(function (Transaction $trx) {
            return min((float) $trx->jumlah_bayar, (float) $trx->total);
        });
        $totalDueSales = max(0.0, $totalRevenue - $totalPaidSales);

        $totalCostOfGoods = (float) $transactions->sum(function (Transaction $trx) {
            return $trx->items->sum(fn ($item) => (float) ($item->product->harga_beli ?? 0) * $item->jumlah);
        });
        $grossProfit = $totalRevenue - $totalCostOfGoods;

        $totalPurchases = (float) Purchase::whereBetween('tanggal_pembelian', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])->sum('total');

        $totalExpenses = (float) Expense::whereBetween('tanggal', [
            $startDate->toDateString(),
            $endDate->toDateString(),
        ])->sum('jumlah');

        $netProfit = $grossProfit - $totalExpenses;

        $openingStockValue = (float) Product::query()
            ->get(['stok', 'harga_beli'])
            ->sum(fn ($product) => max(0, (int) $product->stok) * (float) $product->harga_beli);

        $itemProfits = $transactions
            ->flatMap(fn (Transaction $trx) => $trx->items)
            ->groupBy('barang_id')
            ->map(function ($items) {
                $first = $items->first();
                $qty = (int) $items->sum('jumlah');
                $sellTotal = (float) $items->sum('subtotal');
                $buyTotal = (float) $items->sum(fn ($item) => (float) ($item->product->harga_beli ?? 0) * $item->jumlah);

                return [
                    'nama' => $first->product->nama ?? '-',
                    'qty' => $qty,
                    'harga_jual' => $sellTotal,
                    'harga_beli' => $buyTotal,
                    'laba_kotor' => $sellTotal - $buyTotal,
                ];
            })
            ->sortByDesc('laba_kotor')
            ->values();

        return view('dashboards.Laporan.LabaRugi', [
            'transactions' => $transactions,
            'itemProfits' => $itemProfits,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'openingStockValue' => $openingStockValue,
            'totalRevenue' => $totalRevenue,
            'totalPaidSales' => $totalPaidSales,
            'totalDueSales' => $totalDueSales,
            'totalCostOfGoods' => $totalCostOfGoods,
            'grossProfit' => $grossProfit,
            'totalExpenses' => $totalExpenses,
            'netProfit' => $netProfit,
            'totalPurchases' => $totalPurchases,
        ]);
    }

    // tampilkan laporan shift kasir
    public function shifts(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $query = CashierShift::with('user')
            ->whereBetween('waktu_mulai', [
                $startDate->copy()->startOfDay(),
                $endDate->copy()->endOfDay(),
            ]);

        if ($request->user()?->isCashier()) {
            $query->where('pengguna_id', $request->user()->id);
        } elseif ($request->filled('user_id')) {
            $query->where('pengguna_id', $request->string('user_id')->toString());
        }

        $shifts = $query->orderBy('waktu_mulai', 'desc')->get();
        $cashiers = User::whereIn('peran', ['cashier', 'super_admin'])->orderBy('nama')->get(['id', 'nama']);

        return view('dashboards.Laporan.Shift', [
            'shifts' => $shifts,
            'cashiers' => $cashiers,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
        ]);
    }

    // tampilkan laporan barang kadaluarsa
    public function expired(Request $request): View
    {
        $filter = $request->string('filter')->toString();
        if (! in_array($filter, ['all', 'expired', 'soon'], true)) {
            $filter = 'all';
        }

        $query = Product::with(['category', 'unit'])
            ->whereNotNull('kadaluarsa')
            ->orderBy('kadaluarsa');

        if ($filter === 'expired') {
            $query->whereDate('kadaluarsa', '<', today());
        } elseif ($filter === 'soon') {
            $query->whereDate('kadaluarsa', '>=', today())
                ->whereDate('kadaluarsa', '<=', today()->addDays(30));
        }

        $products = $query->get();

        $allExpiry = Product::whereNotNull('kadaluarsa')->get(['kadaluarsa']);
        $totalWithExpiry = $allExpiry->count();
        $expiredCount = $allExpiry->filter(fn ($p) => $p->kadaluarsa->lt(today()))->count();
        $expiringSoonCount = $allExpiry->filter(fn ($p) => $p->kadaluarsa->gte(today()) && $p->kadaluarsa->lte(today()->addDays(30)))->count();

        return view('dashboards.Laporan.Kadaluarsa', compact(
            'products',
            'filter',
            'totalWithExpiry',
            'expiredCount',
            'expiringSoonCount'
        ));
    }

    // tampilkan laporan pengeluaran biaya operasional
    public function expenses(Request $request): View
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $query = Expense::with(['category', 'user'])
            ->whereBetween('tanggal', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]);

        if ($request->filled('category_id')) {
            $query->where('kategori_biaya_id', $request->string('category_id')->toString());
        }

        $expenses = $query->orderBy('tanggal', 'desc')->orderBy('created_at', 'desc')->get();
        $categories = ExpenseCategory::orderBy('nama')->get(['id', 'nama']);

        $totalTransactions = $expenses->count();
        $totalAmount = (float) $expenses->sum('jumlah');
        $avgAmount = $totalTransactions > 0 ? $totalAmount / $totalTransactions : 0.0;
        $categoriesUsed = $expenses->pluck('kategori_biaya_id')->filter()->unique()->count();

        return view('dashboards.Laporan.Pengeluaran', [
            'expenses' => $expenses,
            'categories' => $categories,
            'startDate' => $startDate->toDateString(),
            'endDate' => $endDate->toDateString(),
            'totalTransactions' => $totalTransactions,
            'totalAmount' => $totalAmount,
            'avgAmount' => $avgAmount,
            'categoriesUsed' => $categoriesUsed,
        ]);
    }

    // tentukan rentang tanggal filter laporan
    private function resolveDateRange(Request $request): array
    {
        $start = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))
            : now()->startOfMonth();

        $end = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))
            : now();

        if ($start->greaterThan($end)) {
            [$start, $end] = [$end, $start];
        }

        return [$start, $end];
    }
}
