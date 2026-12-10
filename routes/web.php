<?php

use App\Http\Controllers\Admin\BackupDatabaseController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Barang\BarangController;
use App\Http\Controllers\Barang\KategoriController;
use App\Http\Controllers\Barang\SatuanController;
use App\Http\Controllers\Biaya\BiayaController;
use App\Http\Controllers\Biaya\KategoriBiayaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Kasir\PelangganController;
use App\Http\Controllers\Kasir\PenjualanController;
use App\Http\Controllers\Kasir\ShiftKasirController;
use App\Http\Controllers\Laporan\ReportController;
use App\Http\Controllers\Pembelian\PembelianController;
use App\Http\Controllers\Pembelian\SupplierController;
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'login'])->name('login');
    Route::get('/login', [AuthController::class, 'login']);
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});

// Authenticated Routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // General Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // View-only routes accessible by Admin, Warehouse Staff, and Cashier
    Route::get('/products', [BarangController::class, 'index'])->name('products.index');
    Route::get('/cashier/transactions', [PenjualanController::class, 'history'])->name('cashier.history');
    Route::get('/cashier/transactions/{transaction}', [PenjualanController::class, 'show'])->name('cashier.show');

    // Inventory Management Routes (Staff Gudang & Admin)
    Route::middleware('staff_or_admin')->group(function () {
        // Products (Create, Edit, Import)
        Route::get('/products/create', [BarangController::class, 'create'])->name('products.create');
        Route::post('/products', [BarangController::class, 'store'])->name('products.store');
        Route::get('/products/import', [BarangController::class, 'importForm'])->name('products.import');
        Route::get('/products/import/template', [BarangController::class, 'importTemplate'])->name('products.import.template');
        Route::post('/products/import', [BarangController::class, 'importStore'])->name('products.import.store');
        Route::get('/products/{product}/edit', [BarangController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [BarangController::class, 'update'])->name('products.update');

        // Categories (Create & Edit)
        Route::get('/categories', [KategoriController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [KategoriController::class, 'create'])->name('categories.create');
        Route::post('/categories', [KategoriController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [KategoriController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [KategoriController::class, 'update'])->name('categories.update');

        // Units (Create & Edit)
        Route::get('/units', [SatuanController::class, 'index'])->name('units.index');
        Route::get('/units/create', [SatuanController::class, 'create'])->name('units.create');
        Route::post('/units', [SatuanController::class, 'store'])->name('units.store');
        Route::get('/units/{unit}/edit', [SatuanController::class, 'edit'])->name('units.edit');
        Route::put('/units/{unit}', [SatuanController::class, 'update'])->name('units.update');

        // Suppliers (Create, Edit, Import)
        Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::get('/suppliers/import', [SupplierController::class, 'importForm'])->name('suppliers.import');
        Route::get('/suppliers/import/template', [SupplierController::class, 'importTemplate'])->name('suppliers.import.template');
        Route::post('/suppliers/import', [SupplierController::class, 'importStore'])->name('suppliers.import.store');
        Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');

        // Purchases (Pembelian: Lihat, Tambah)
        Route::get('/purchases', [PembelianController::class, 'index'])->name('purchases.index');
        Route::get('/purchases/create', [PembelianController::class, 'create'])->name('purchases.create');
        Route::post('/purchases', [PembelianController::class, 'store'])->name('purchases.store');
        Route::get('/purchases/{purchase}', [PembelianController::class, 'show'])->name('purchases.show');

        // Expenses (Biaya Operasional: Lihat, Tambah, Edit)
        Route::get('/expenses', [BiayaController::class, 'index'])->name('expenses.index');
        Route::get('/expenses/create', [BiayaController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [BiayaController::class, 'store'])->name('expenses.store');
        Route::get('/expenses/{expense}/edit', [BiayaController::class, 'edit'])->name('expenses.edit');
        Route::put('/expenses/{expense}', [BiayaController::class, 'update'])->name('expenses.update');

        Route::get('/expense-categories', [KategoriBiayaController::class, 'index'])->name('expense-categories.index');
        Route::get('/expense-categories/create', [KategoriBiayaController::class, 'create'])->name('expense-categories.create');
        Route::post('/expense-categories', [KategoriBiayaController::class, 'store'])->name('expense-categories.store');
        Route::get('/expense-categories/{expenseCategory}/edit', [KategoriBiayaController::class, 'edit'])->name('expense-categories.edit');
        Route::put('/expense-categories/{expenseCategory}', [KategoriBiayaController::class, 'update'])->name('expense-categories.update');
    });

    // Cashier / POS Routes (Kasir & Admin)
    Route::middleware('cashier_or_admin')->group(function () {
        Route::prefix('cashier')->name('cashier.')->group(function () {
            Route::get('/', [PenjualanController::class, 'index'])->name('index');
            Route::post('/checkout', [PenjualanController::class, 'store'])->name('store');
            Route::post('/shift/start', [ShiftKasirController::class, 'start'])->name('shift.start');
            Route::post('/shift/end', [ShiftKasirController::class, 'end'])->name('shift.end');
        });

        Route::get('/customers', [PelangganController::class, 'index'])->name('customers.index');
        Route::get('/customers/create', [PelangganController::class, 'create'])->name('customers.create');
        Route::post('/customers', [PelangganController::class, 'store'])->name('customers.store');
        Route::get('/customers/import', [PelangganController::class, 'importForm'])->name('customers.import');
        Route::get('/customers/import/template', [PelangganController::class, 'importTemplate'])->name('customers.import.template');
        Route::post('/customers/import', [PelangganController::class, 'importStore'])->name('customers.import.store');
        Route::get('/customers/{customer}/edit', [PelangganController::class, 'edit'])->name('customers.edit');
        Route::put('/customers/{customer}', [PelangganController::class, 'update'])->name('customers.update');
    });

    // Reports Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/sales', [ReportController::class, 'sales'])->middleware('cashier_or_admin')->name('sales');
        Route::get('/shifts', [ReportController::class, 'shifts'])->middleware('cashier_or_admin')->name('shifts');
        Route::get('/purchases', [ReportController::class, 'purchases'])->middleware('staff_or_admin')->name('purchases');
        Route::get('/expenses', [ReportController::class, 'expenses'])->middleware('staff_or_admin')->name('expenses');
        Route::get('/expired', [ReportController::class, 'expired'])->middleware('staff_or_admin')->name('expired');
        Route::get('/profit-loss', [ReportController::class, 'profitLoss'])->middleware('admin')->name('profit-loss');
        Route::get('/stock', [ReportController::class, 'stock'])->name('stock');
    });

    // Admin Routes
    Route::middleware('admin')->group(function () {
        Route::delete('/products/bulk-destroy', [BarangController::class, 'bulkDestroy'])->name('products.bulk-destroy');
        Route::delete('/products/{product}', [BarangController::class, 'destroy'])->name('products.destroy');
        Route::delete('/categories/bulk-destroy', [KategoriController::class, 'bulkDestroy'])->name('categories.bulk-destroy');
        Route::delete('/categories/{category}', [KategoriController::class, 'destroy'])->name('categories.destroy');
        Route::delete('/units/bulk-destroy', [SatuanController::class, 'bulkDestroy'])->name('units.bulk-destroy');
        Route::delete('/units/{unit}', [SatuanController::class, 'destroy'])->name('units.destroy');
        Route::delete('/suppliers/bulk-destroy', [SupplierController::class, 'bulkDestroy'])->name('suppliers.bulk-destroy');
        Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
        Route::delete('/purchases/bulk-destroy', [PembelianController::class, 'bulkDestroy'])->name('purchases.bulk-destroy');
        Route::delete('/purchases/{purchase}', [PembelianController::class, 'destroy'])->name('purchases.destroy');
        Route::delete('/cashier/transactions/bulk-destroy', [PenjualanController::class, 'bulkDestroy'])->name('cashier.bulk-destroy');
        Route::delete('/cashier/transactions/{transaction}', [PenjualanController::class, 'destroy'])->name('cashier.destroy');
        Route::delete('/customers/bulk-destroy', [PelangganController::class, 'bulkDestroy'])->name('customers.bulk-destroy');
        Route::delete('/customers/{customer}', [PelangganController::class, 'destroy'])->name('customers.destroy');
        Route::delete('/expenses/bulk-destroy', [BiayaController::class, 'bulkDestroy'])->name('expenses.bulk-destroy');
        Route::delete('/expenses/{expense}', [BiayaController::class, 'destroy'])->name('expenses.destroy');
        Route::delete('/expense-categories/bulk-destroy', [KategoriBiayaController::class, 'bulkDestroy'])->name('expense-categories.bulk-destroy');
        Route::delete('/expense-categories/{expenseCategory}', [KategoriBiayaController::class, 'destroy'])->name('expense-categories.destroy');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
            Route::get('/users', [PenggunaController::class, 'index'])->name('users');
            Route::get('/users/create', [PenggunaController::class, 'create'])->name('users.create');
            Route::post('/users', [PenggunaController::class, 'store'])->name('users.store');
            Route::get('/users/{user}/edit', [PenggunaController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [PenggunaController::class, 'update'])->name('users.update');
            Route::delete('/users/bulk-destroy', [PenggunaController::class, 'bulkDestroy'])->name('users.bulk-destroy');
            Route::delete('/users/{user}', [PenggunaController::class, 'destroy'])->name('users.destroy');
            Route::get('/backup-database', [BackupDatabaseController::class, 'download'])->name('backup-database');
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
        });
    });
});
