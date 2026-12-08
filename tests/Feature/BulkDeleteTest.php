<?php

namespace Tests\Feature;

use App\Models\Category;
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

class BulkDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_cannot_bulk_delete(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);

        $this->actingAs($staff)
            ->delete(route('products.bulk-destroy'), ['ids' => ['fake-id']])
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_can_bulk_delete_products_categories_units_suppliers_purchases_and_users(): void
    {
        $admin = User::factory()->create(['peran' => 'super_admin']);
        $u1 = User::factory()->create(['peran' => 'cashier']);
        $u2 = User::factory()->create(['peran' => 'warehouse_staff']);

        $cat1 = Category::create(['kode' => 'C1', 'nama' => 'Cat 1']);
        $cat2 = Category::create(['kode' => 'C2', 'nama' => 'Cat 2']);
        $unit1 = Unit::create(['kode' => 'U1', 'nama' => 'Unit 1']);
        $unit2 = Unit::create(['kode' => 'U2', 'nama' => 'Unit 2']);
        $sup1 = Supplier::create(['kode' => 'SP1', 'nama' => 'Sup 1', 'aktif' => true]);
        $sup2 = Supplier::create(['kode' => 'SP2', 'nama' => 'Sup 2', 'aktif' => true]);

        $p1 = Product::create([
            'kategori_id' => $cat1->id,
            'satuan_id' => $unit1->id,
            'sku' => 'SKU-B1',
            'nama' => 'Barang 1',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $purchase = Purchase::create([
            'no_pembelian' => 'PB-BULK-01',
            'supplier_id' => $sup1->id,
            'pengguna_id' => $admin->id,
            'tanggal_pembelian' => now()->toDateString(),
            'total' => 5000,
        ]);
        PurchaseItem::create([
            'pembelian_id' => $purchase->id,
            'barang_id' => $p1->id,
            'jumlah' => 5,
            'harga' => 1000,
            'subtotal' => 5000,
        ]);

        $this->actingAs($admin)
            ->delete(route('purchases.bulk-destroy'), ['ids' => [$purchase->id]])
            ->assertRedirect(route('purchases.index'));
        $this->assertEquals(5, $p1->fresh()->stok);
        $this->assertDatabaseMissing('pembelian', ['id' => $purchase->id]);

        $this->actingAs($admin)
            ->delete(route('products.bulk-destroy'), ['ids' => [$p1->id]])
            ->assertRedirect(route('products.index'));
        $this->assertDatabaseMissing('barang', ['id' => $p1->id]);

        $this->actingAs($admin)
            ->delete(route('categories.bulk-destroy'), ['ids' => [$cat1->id, $cat2->id]])
            ->assertRedirect(route('categories.index'));
        $this->assertEquals(0, Category::count());

        $this->actingAs($admin)
            ->delete(route('units.bulk-destroy'), ['ids' => [$unit1->id, $unit2->id]])
            ->assertRedirect(route('units.index'));
        $this->assertEquals(0, Unit::count());

        $this->actingAs($admin)
            ->delete(route('suppliers.bulk-destroy'), ['ids' => [$sup1->id, $sup2->id]])
            ->assertRedirect(route('suppliers.index'));
        $this->assertEquals(0, Supplier::count());

        $this->actingAs($admin)
            ->delete(route('admin.users.bulk-destroy'), ['ids' => [$u1->id, $u2->id, $admin->id]])
            ->assertRedirect(route('admin.users'));
        $this->assertDatabaseMissing('pengguna', ['id' => $u1->id]);
        $this->assertDatabaseMissing('pengguna', ['id' => $u2->id]);
        $this->assertDatabaseHas('pengguna', ['id' => $admin->id]);
    }

    public function test_admin_can_delete_and_bulk_delete_sales_transactions(): void
    {
        $admin = User::factory()->create(['peran' => 'super_admin']);
        $cat = Category::create(['kode' => 'C-POS', 'nama' => 'Cat POS']);
        $unit = Unit::create(['kode' => 'U-POS', 'nama' => 'Unit POS']);
        $product = Product::create([
            'kategori_id' => $cat->id,
            'satuan_id' => $unit->id,
            'sku' => 'SKU-DEL-POS',
            'nama' => 'Barang POS',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $trx = Transaction::create([
            'no_faktur' => 'INV-DEL-01',
            'pengguna_id' => $admin->id,
            'total' => 4000,
            'jumlah_bayar' => 4000,
            'kembalian' => 0,
            'metode_pembayaran' => 'cash',
        ]);
        TransactionItem::create([
            'penjualan_id' => $trx->id,
            'barang_id' => $product->id,
            'jumlah' => 2,
            'harga' => 2000,
            'subtotal' => 4000,
        ]);

        $this->actingAs($admin)
            ->delete(route('cashier.bulk-destroy'), ['ids' => [$trx->id]])
            ->assertRedirect(route('cashier.history'));

        $this->assertDatabaseMissing('penjualan', ['id' => $trx->id]);
        $this->assertEquals(12, $product->fresh()->stok);
    }
}
