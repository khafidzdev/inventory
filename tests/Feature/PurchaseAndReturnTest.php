<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseAndReturnTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private Supplier $supplier;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['peran' => 'super_admin']);
        $this->staff = User::factory()->create(['peran' => 'warehouse_staff']);
        $this->supplier = Supplier::create([
            'kode' => 'SP0001',
            'nama' => 'PT Sumber Barang',
            'aktif' => true,
        ]);

        $category = Category::create(['kode' => 'ELC', 'nama' => 'Elektronik']);
        $unit = Unit::create(['kode' => 'PCS', 'nama' => 'Pieces']);

        $this->product = Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'SKU-PB-01',
            'nama' => 'Mouse Gaming',
            'harga_beli' => 80000,
            'harga_jual' => 120000,
            'stok' => 10,
            'aktif' => true,
        ]);
    }

    public function test_guest_cannot_access_purchases(): void
    {
        $this->get(route('purchases.index'))->assertRedirect(route('login'));
    }

    public function test_staff_can_create_view_and_delete_purchase(): void
    {
        $this->actingAs($this->staff)
            ->get(route('purchases.create'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Pembelian.PembelianTambah');

        $response = $this->actingAs($this->staff)->post(route('purchases.store'), [
            'supplier_id' => $this->supplier->id,
            'purchase_date' => now()->toDateString(),
            'notes' => 'Restok mingguan',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 5,
                    'price' => 80000,
                ],
            ],
        ]);

        $response->assertRedirect(route('purchases.index'));
        $response->assertSessionHas('success');

        $purchase = Purchase::first();
        $this->assertNotNull($purchase);
        $this->assertEquals(400000, (float) $purchase->total);

        $this->product->refresh();
        $this->assertEquals(15, $this->product->stok);

        $this->actingAs($this->staff)
            ->get(route('purchases.show', $purchase))
            ->assertStatus(200)
            ->assertSee($purchase->no_pembelian)
            ->assertSee('Mouse Gaming');

        $this->actingAs($this->staff)
            ->delete(route('purchases.destroy', $purchase))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($this->admin)
            ->delete(route('purchases.destroy', $purchase))
            ->assertRedirect(route('purchases.index'));

        $this->product->refresh();
        $this->assertEquals(10, $this->product->stok);
        $this->assertDatabaseMissing('pembelian', ['id' => $purchase->id]);
    }

    public function test_purchase_updates_product_purchase_and_selling_prices(): void
    {
        $this->actingAs($this->staff)->post(route('purchases.store'), [
            'supplier_id' => $this->supplier->id,
            'purchase_date' => now()->toDateString(),
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 2,
                    'price' => 95000,
                    'selling_price' => 135000,
                ],
            ],
        ])->assertRedirect(route('purchases.index'));

        $this->product->refresh();
        $this->assertEquals(12, $this->product->stok);
        $this->assertEquals(95000, (float) $this->product->harga_beli);
        $this->assertEquals(135000, (float) $this->product->harga_jual);
    }
}

