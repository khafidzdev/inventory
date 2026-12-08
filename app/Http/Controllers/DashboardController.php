<?php

namespace App\Http\Controllers;

use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // tampilkan dashboard sesuai role (kasir / gudang)
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user?->isSuperAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $totalProducts = Product::count();
        $totalUsers = User::where('peran', '!=', 'super_admin')->count();

        if ($user?->isCashier()) {
            $todayQuery = Transaction::where('pengguna_id', $user->id)
                ->whereDate('created_at', today());

            $myTodayTransactions = (clone $todayQuery)->count();
            $myTodayRevenue = (clone $todayQuery)->sum('total');

            $activeShift = CashierShift::where('pengguna_id', $user->id)
                ->where('status', 'open')
                ->latest('waktu_mulai')
                ->first();

            $shiftSummary = $this->buildShiftSummary($user->id, $activeShift);

            $recentMyTransactions = (clone $todayQuery)
                ->latest('created_at')
                ->limit(5)
                ->get();

            $myTotalTransactions = Transaction::where('pengguna_id', $user->id)->count();
            $myMonthTransactions = Transaction::where('pengguna_id', $user->id)
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            $myMonthlySales = [];
            $year = now()->year;
            for ($m = 1; $m <= 12; $m++) {
                $myMonthlySales[] = (float) Transaction::where('pengguna_id', $user->id)
                    ->whereYear('created_at', $year)
                    ->whereMonth('created_at', $m)
                    ->sum('total');
            }

            return view('dashboards.Kasir.Dashboard', compact(
                'totalProducts',
                'totalUsers',
                'myTodayTransactions',
                'myTodayRevenue',
                'myTotalTransactions',
                'myMonthTransactions',
                'myMonthlySales',
                'activeShift',
                'shiftSummary',
                'recentMyTransactions'
            ));
        }

        $totalStockUnits = Product::sum('stok');
        $outOfStockCount = Product::where('stok', '<=', 0)->count();

        $monthPurchasesCount = Purchase::whereMonth('tanggal_pembelian', now()->month)
            ->whereYear('tanggal_pembelian', now()->year)
            ->count();

        $totalSuppliers = Supplier::count();
        $totalCategories = Category::count();
        $totalPurchaseInvoices = Purchase::count();

        $monthlyPurchases = [];
        $year = now()->year;
        for ($m = 1; $m <= 12; $m++) {
            $monthlyPurchases[] = (float) Purchase::whereYear('tanggal_pembelian', $year)
                ->whereMonth('tanggal_pembelian', $m)
                ->sum('total');
        }

        $recentPurchases = Purchase::with('supplier')
            ->latest('tanggal_pembelian')
            ->latest('created_at')
            ->limit(5)
            ->get();

        return view('dashboards.Gudang.Dashboard', compact(
            'totalProducts',
            'totalUsers',
            'totalStockUnits',
            'outOfStockCount',
            'monthPurchasesCount',
            'totalSuppliers',
            'totalCategories',
            'totalPurchaseInvoices',
            'monthlyPurchases',
            'recentPurchases'
        ));
    }

    // tampilkan dashboard super admin
    public function admin(): View
    {
        $totalProducts = Product::count();
        $totalStockUnits = Product::sum('stok');
        $totalUsers = User::where('peran', '!=', 'super_admin')->count();
        $totalSuppliers = Supplier::count();
        $totalCustomers = Customer::count();

        $totalPurchases = Purchase::sum('total');
        $totalSales = Transaction::sum('total');
        $totalExpenses = Expense::sum('jumlah');
        $totalPurchaseInvoices = Purchase::count();
        $totalSalesInvoices = Transaction::count();

        $todayPurchases = Purchase::whereDate('tanggal_pembelian', today())->sum('total');
        $todayTransactions = Transaction::whereDate('created_at', today())->count();
        $todayRevenue = Transaction::whereDate('created_at', today())->sum('total');
        $todayExpenses = Expense::whereDate('tanggal', today())->sum('jumlah');

        $outOfStockCount = Product::where('stok', '<=', 0)->count();
        $expiringCount = Product::whereNotNull('kadaluarsa')
            ->whereDate('kadaluarsa', '<=', today()->addDays(30))
            ->count();
        $activeShiftsCount = CashierShift::where('status', 'open')->count();
        $activeShift = CashierShift::where('pengguna_id', Auth::id())
            ->where('status', 'open')
            ->latest('waktu_mulai')
            ->first();
        $shiftSummary = $this->buildShiftSummary(Auth::id(), $activeShift);

        $recentTransactions = Transaction::with(['user'])
            ->latest('created_at')
            ->limit(5)
            ->get();

        $recentPurchases = Purchase::with(['supplier'])
            ->latest('tanggal_pembelian')
            ->latest('created_at')
            ->limit(5)
            ->get();

        $recentProducts = Product::with('unit')->latest('created_at')->limit(5)->get();

        $topSellingItems = TransactionItem::query()
            ->join('barang', 'detail_penjualan.barang_id', '=', 'barang.id')
            ->groupBy('barang.id', 'barang.nama')
            ->select([
                'barang.nama as name',
                DB::raw('SUM(detail_penjualan.jumlah) as total_qty'),
            ])
            ->orderByDesc('total_qty')
            ->limit(10)
            ->get();

        $monthlySales = [];
        $monthlyPurchases = [];
        $year = now()->year;
        for ($m = 1; $m <= 12; $m++) {
            $monthlySales[] = (float) Transaction::whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->sum('total');
            $monthlyPurchases[] = (float) Purchase::whereYear('tanggal_pembelian', $year)
                ->whereMonth('tanggal_pembelian', $m)
                ->sum('total');
        }

        return view('dashboards.Admin.Dashboard', compact(
            'totalProducts',
            'totalStockUnits',
            'totalUsers',
            'totalSuppliers',
            'totalCustomers',
            'totalPurchases',
            'totalSales',
            'totalExpenses',
            'totalPurchaseInvoices',
            'totalSalesInvoices',
            'todayPurchases',
            'todayTransactions',
            'todayRevenue',
            'todayExpenses',
            'outOfStockCount',
            'expiringCount',
            'activeShiftsCount',
            'activeShift',
            'shiftSummary',
            'recentTransactions',
            'recentPurchases',
            'recentProducts',
            'topSellingItems',
            'monthlySales',
            'monthlyPurchases'
        ));
    }

    /**
     * @return array{transactions: int, paid_sales: float, expected_cash: float}
     */
    private function buildShiftSummary(?string $userId, ?CashierShift $activeShift): array
    {
        if (!$activeShift || !$userId) {
            return [
                'transactions' => 0,
                'paid_sales' => 0.0,
                'expected_cash' => 0.0,
            ];
        }

        $shiftQuery = Transaction::where('pengguna_id', $userId)
            ->where('created_at', '>=', $activeShift->waktu_mulai);

        $transactions = (clone $shiftQuery)->count();
        $paidSales = (float) (clone $shiftQuery)->sum('total');
        $expectedCash = (float) $activeShift->kas_awal + $paidSales;

        return [
            'transactions' => $transactions,
            'paid_sales' => $paidSales,
            'expected_cash' => $expectedCash,
        ];
    }
}
