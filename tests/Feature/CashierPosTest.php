<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierPosTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private User $cashier;
    private Category $category;
    private Unit $unit;
    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['peran' => 'super_admin']);
        $this->staff = User::factory()->create(['peran' => 'warehouse_staff']);
        $this->cashier = User::factory()->create(['peran' => 'cashier']);

        $this->category = Category::create([
            'kode' => 'ELC',
            'nama' => 'Elektronik',
        ]);

        $this->unit = Unit::create([
            'kode' => 'PCS',
            'nama' => 'Pieces',
        ]);

        $this->product = Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'SKU-POS-001',
            'nama' => 'Mouse Wireless',
            'harga_beli' => 100000,
            'harga_jual' => 150000,
            'stok' => 10,
            'aktif' => true,
        ]);
    }

    public function test_cashier_and_admin_can_access_pos_page(): void
    {
        $this->actingAs($this->cashier)
            ->get(route('cashier.index'))
            ->assertStatus(200)
            ->assertSee('Kasir / Point of Sale')
            ->assertSee('Mouse Wireless');

        $this->actingAs($this->admin)
            ->get(route('cashier.index'))
            ->assertStatus(200)
            ->assertSee('Mouse Wireless');
    }

    public function test_warehouse_staff_cannot_access_pos_page(): void
    {
        $response = $this->actingAs($this->staff)->get(route('cashier.index'));

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_cashier_can_checkout_and_reduce_product_stock(): void
    {
        $response = $this->actingAs($this->cashier)->post(route('cashier.store'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 3,
                ],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 500000,
            'notes' => 'Pembelian tunai',
        ]);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction);

        $response->assertRedirect(route('cashier.show', $transaction));
        $response->assertSessionHas('success');

        $this->assertEquals(450000, (float) $transaction->total);
        $this->assertEquals(500000, (float) $transaction->jumlah_bayar);
        $this->assertEquals(50000, (float) $transaction->kembalian);
        $this->assertEquals('cash', $transaction->metode_pembayaran);

        $this->assertDatabaseHas('detail_penjualan', [
            'penjualan_id' => $transaction->id,
            'barang_id' => $this->product->id,
            'jumlah' => 3,
            'harga' => 150000,
            'subtotal' => 450000,
        ]);

        $this->product->refresh();
        $this->assertEquals(7, $this->product->stok);
    }

    public function test_checkout_fails_when_stock_is_insufficient(): void
    {
        $response = $this->actingAs($this->cashier)->post(route('cashier.store'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 25,
                ],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 5000000,
        ]);

        $response->assertSessionHasErrors('items');
        $this->assertEquals(0, Transaction::count());
        $this->product->refresh();
        $this->assertEquals(10, $this->product->stok);
    }

    public function test_checkout_fails_when_paid_amount_is_less_than_total(): void
    {
        $response = $this->actingAs($this->cashier)->post(route('cashier.store'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 2,
                ],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 100000,
        ]);

        $response->assertSessionHasErrors('paid_amount');
        $this->assertEquals(0, Transaction::count());
        $this->product->refresh();
        $this->assertEquals(10, $this->product->stok);
    }

    public function test_checkout_rejects_non_cash_payment_method(): void
    {
        $response = $this->actingAs($this->cashier)->post(route('cashier.store'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 1,
                ],
            ],
            'payment_method' => 'qris',
            'paid_amount' => 150000,
        ]);

        $response->assertSessionHasErrors('payment_method');
        $this->assertEquals(0, Transaction::count());
    }

    public function test_cashier_can_view_transaction_history_and_receipt(): void
    {
        $this->actingAs($this->cashier)->post(route('cashier.store'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 1,
                ],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 150000,
        ]);

        $transaction = Transaction::firstOrFail();

        $this->actingAs($this->cashier)
            ->get(route('cashier.history'))
            ->assertStatus(200)
            ->assertSee($transaction->no_faktur);

        $this->actingAs($this->cashier)
            ->get(route('cashier.show', $transaction))
            ->assertStatus(200)
            ->assertSee('STRUK PEMBAYARAN')
            ->assertSee($transaction->no_faktur)
            ->assertSee('Mouse Wireless');
    }

    public function test_pos_save_and_save_print_actions_redirect_appropriately(): void
    {
        $this->actingAs($this->cashier)->post(route('cashier.store'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 1,
                ],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 150000,
            'action' => 'save',
        ])->assertRedirect(route('cashier.index'));

        $printResponse = $this->actingAs($this->cashier)->post(route('cashier.store'), [
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'quantity' => 1,
                ],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 150000,
            'action' => 'save_print',
        ]);

        $latest = Transaction::orderByDesc('id')->firstOrFail();
        $printResponse->assertRedirect(route('cashier.index'));
        $printResponse->assertSessionHas('print_transaction_id', $latest->id);

        $this->actingAs($this->cashier)
            ->withSession(['print_transaction_id' => $latest->id])
            ->get(route('cashier.index'))
            ->assertStatus(200)
            ->assertSee('STRUK PEMBAYARAN')
            ->assertSee($latest->no_faktur)
            ->assertSee('window.print()');
    }
}

