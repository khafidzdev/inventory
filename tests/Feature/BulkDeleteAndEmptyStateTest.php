<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BulkDeleteAndEmptyStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_bulk_delete_all_data_and_all_pages_render_when_empty(): void
    {
        $admin = User::factory()->create(['peran' => 'super_admin', 'aktif' => true]);

        $category = Category::create(['kode' => 'KT0001', 'nama' => 'Minuman']);
        $unit = Unit::create(['kode' => 'PCS', 'nama' => 'Pieces']);
        $supplier = Supplier::create(['kode' => 'SP0001', 'nama' => 'PT Sumber', 'aktif' => true]);
        $customer = Customer::create(['kode' => 'PL0001', 'nama' => 'Budi', 'aktif' => true]);

        $product = Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'kode' => 'BR0001',
            'sku' => 'SKU-001',
            'nama' => 'Air Mineral',
            'harga_beli' => 2000,
            'harga_jual' => 3500,
            'stok' => 10,
            'kadaluarsa' => now()->addDays(15)->toDateString(),
            'aktif' => true,
        ]);

        $purchase = Purchase::create([
            'no_pembelian' => 'PB0001',
            'supplier_id' => $supplier->id,
            'pengguna_id' => $admin->id,
            'tanggal_pembelian' => now()->toDateString(),
            'total' => 20000,
        ]);
        PurchaseItem::create([
            'pembelian_id' => $purchase->id,
            'barang_id' => $product->id,
            'jumlah' => 10,
            'harga' => 2000,
            'subtotal' => 20000,
        ]);

        $transaction = Transaction::create([
            'no_faktur' => 'INV0001',
            'pengguna_id' => $admin->id,
            'pelanggan_id' => $customer->id,
            'nama_pelanggan' => $customer->nama,
            'total' => 7000,
            'jumlah_bayar' => 10000,
            'kembalian' => 3000,
            'metode_pembayaran' => 'cash',
        ]);
        TransactionItem::create([
            'penjualan_id' => $transaction->id,
            'barang_id' => $product->id,
            'jumlah' => 2,
            'harga' => 3500,
            'subtotal' => 7000,
        ]);

        $expenseCategory = ExpenseCategory::create(['nama' => 'Listrik', 'aktif' => true]);
        $expense = Expense::create([
            'tanggal' => now()->toDateString(),
            'kategori_biaya_id' => $expenseCategory->id,
            'biaya_untuk' => 'Tagihan Listrik',
            'jumlah' => 150000,
            'pengguna_id' => $admin->id,
        ]);

        // Bulk delete in dependency order
        $this->actingAs($admin)->delete(route('cashier.bulk-destroy'), ['ids' => [$transaction->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('purchases.bulk-destroy'), ['ids' => [$purchase->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('products.bulk-destroy'), ['ids' => [$product->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('categories.bulk-destroy'), ['ids' => [$category->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('units.bulk-destroy'), ['ids' => [$unit->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('suppliers.bulk-destroy'), ['ids' => [$supplier->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('customers.bulk-destroy'), ['ids' => [$customer->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('expenses.bulk-destroy'), ['ids' => [$expense->id]])->assertRedirect();
        $this->actingAs($admin)->delete(route('expense-categories.bulk-destroy'), ['ids' => [$expenseCategory->id]])->assertRedirect();

        $this->assertDatabaseCount('penjualan', 0);
        $this->assertDatabaseCount('pembelian', 0);
        $this->assertDatabaseCount('barang', 0);
        $this->assertDatabaseCount('kategori', 0);
        $this->assertDatabaseCount('satuan', 0);
        $this->assertDatabaseCount('supplier', 0);
        $this->assertDatabaseCount('pelanggan', 0);
        $this->assertDatabaseCount('biaya_operasional', 0);
        $this->assertDatabaseCount('kategori_biaya', 0);

        // Verify all index and report pages render cleanly when all tables are empty
        $routes = [
            'admin.dashboard',
            'products.index',
            'categories.index',
            'units.index',
            'suppliers.index',
            'purchases.index',
            'customers.index',
            'cashier.index',
            'expenses.index',
            'expense-categories.index',
            'reports.sales',
            'reports.stock',
            'reports.purchases',
            'reports.profit-loss',
            'reports.shifts',
            'reports.expired',
            'reports.expenses',
        ];

        foreach ($routes as $routeName) {
            $this->actingAs($admin)->get(route($routeName))->assertStatus(200);
        }
    }
}
