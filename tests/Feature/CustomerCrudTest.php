<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_and_admin_can_manage_customers_and_pos_checkout(): void
    {
        $admin = User::factory()->create(['peran' => 'super_admin']);
        $cashier = User::factory()->create(['peran' => 'cashier']);

        $this->actingAs($cashier)
            ->get(route('customers.index'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Pelanggan.Pelanggan');

        $this->actingAs($cashier)
            ->get(route('customers.create'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Pelanggan.PelangganTambah')
            ->assertSee('PL0001');

        $this->actingAs($cashier)->post(route('customers.store'), [
            'name' => 'Budi Santoso',
            'phone' => '081234567890',
            'email' => 'budi@test.com',
            'address' => 'Surabaya',
            'is_active' => '1',
        ])->assertRedirect(route('customers.index'));

        $customer = Customer::firstOrFail();
        $this->assertSame('PL0001', $customer->kode);

        $cat = Category::create(['kode' => 'ELC', 'nama' => 'Elektronik']);
        $unit = Unit::create(['kode' => 'PCS', 'nama' => 'Pieces']);
        $product = Product::create([
            'kategori_id' => $cat->id,
            'satuan_id' => $unit->id,
            'sku' => 'SKU-CUST-1',
            'nama' => 'Mouse',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $this->actingAs($cashier)->post(route('cashier.store'), [
            'customer_id' => $customer->id,
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'paid_amount' => 15000,
        ])->assertRedirect();

        $trx = Transaction::firstOrFail();
        $this->assertSame($customer->id, $trx->pelanggan_id);
        $this->assertSame('Budi Santoso', $trx->nama_pelanggan);

        $this->actingAs($cashier)
            ->get(route('cashier.history', ['customer_id' => $customer->id]))
            ->assertStatus(200)
            ->assertSee('Budi Santoso');

        $this->actingAs($admin)
            ->delete(route('customers.destroy', $customer))
            ->assertRedirect(route('customers.index'));
        $this->assertDatabaseMissing('pelanggan', ['id' => $customer->id]);
    }
}

