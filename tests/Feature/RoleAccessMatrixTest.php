<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessMatrixTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private User $cashierA;
    private User $cashierB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['peran' => 'super_admin']);
        $this->staff = User::factory()->create(['peran' => 'warehouse_staff']);
        $this->cashierA = User::factory()->create(['peran' => 'cashier']);
        $this->cashierB = User::factory()->create(['peran' => 'cashier']);
    }

    public function test_cashier_access_matches_matrix(): void
    {
        $category = Category::create(['kode' => 'ELC', 'nama' => 'Elektronik']);
        $unit = Unit::create(['kode' => 'PCS', 'nama' => 'Pieces']);
        Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'SKU-MX-1',
            'nama' => 'Barang Kasir View',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 10,
            'aktif' => true,
        ]);

        // Allowed for Cashier
        $this->actingAs($this->cashierA)->get(route('cashier.index'))->assertStatus(200);
        $this->actingAs($this->cashierA)->get(route('cashier.history'))->assertStatus(200);
        $this->actingAs($this->cashierA)->get(route('products.index'))
            ->assertStatus(200)
            ->assertSee('Barang Kasir View')
            ->assertDontSee(route('products.create'));
        $this->actingAs($this->cashierA)->get(route('reports.sales'))->assertStatus(200);
        $this->actingAs($this->cashierA)->get(route('reports.stock'))->assertStatus(200);

        // Blocked for Cashier
        $this->actingAs($this->cashierA)->get(route('products.create'))->assertRedirect(route('dashboard'));
        $this->actingAs($this->cashierA)->get(route('categories.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($this->cashierA)->get(route('units.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($this->cashierA)->get(route('suppliers.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($this->cashierA)->get(route('purchases.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($this->cashierA)->get(route('admin.users'))->assertRedirect(route('dashboard'));
    }

    public function test_warehouse_staff_access_matches_matrix(): void
    {
        // Allowed for Warehouse Staff
        $this->actingAs($this->staff)->get(route('cashier.history'))->assertStatus(200);
        $this->actingAs($this->staff)->get(route('purchases.index'))->assertStatus(200);
        $this->actingAs($this->staff)->get(route('products.index'))->assertStatus(200);
        $this->actingAs($this->staff)->get(route('categories.index'))->assertStatus(200);
        $this->actingAs($this->staff)->get(route('units.index'))->assertStatus(200);
        $this->actingAs($this->staff)->get(route('suppliers.index'))->assertStatus(200);
        $this->actingAs($this->staff)->get(route('reports.stock'))->assertStatus(200);

        // Blocked for Warehouse Staff
        $this->actingAs($this->staff)->get(route('cashier.index'))->assertRedirect(route('dashboard'));
        $this->actingAs($this->staff)->get(route('reports.sales'))->assertRedirect(route('dashboard'));
        $this->actingAs($this->staff)->get(route('admin.users'))->assertRedirect(route('dashboard'));
    }

    public function test_cashier_sales_report_only_shows_own_transactions(): void
    {
        Transaction::create([
            'no_faktur' => 'INV-OWN-001',
            'pengguna_id' => $this->cashierA->id,
            'total' => 50000,
            'jumlah_bayar' => 50000,
            'kembalian' => 0,
            'metode_pembayaran' => 'cash',
        ]);

        Transaction::create([
            'no_faktur' => 'INV-OTHER-002',
            'pengguna_id' => $this->cashierB->id,
            'total' => 75000,
            'jumlah_bayar' => 75000,
            'kembalian' => 0,
            'metode_pembayaran' => 'cash',
        ]);

        $this->actingAs($this->cashierA)
            ->get(route('reports.sales', [
                'start_date' => now()->toDateString(),
                'end_date' => now()->toDateString(),
            ]))
            ->assertStatus(200)
            ->assertSee('INV-OWN-001')
            ->assertDontSee('INV-OTHER-002');

        $this->actingAs($this->admin)
            ->get(route('reports.sales', [
                'start_date' => now()->toDateString(),
                'end_date' => now()->toDateString(),
            ]))
            ->assertStatus(200)
            ->assertSee('INV-OWN-001')
            ->assertSee('INV-OTHER-002');
    }
}

