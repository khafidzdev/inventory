<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardMetricsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_correct_metrics(): void
    {
        $admin = User::factory()->create([
            'peran' => 'super_admin',
        ]);

        User::factory()->create([
            'peran' => 'warehouse_staff',
        ]);

        $category = Category::create([
            'kode' => 'CAT1',
            'nama' => 'Elektronik',
        ]);

        $unit = Unit::create([
            'kode' => 'PCS',
            'nama' => 'Pieces',
        ]);

        Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'PRD-001',
            'nama' => 'Laptop ROG',
            'harga_beli' => 15000000,
            'harga_jual' => 18000000,
            'stok' => 10,
            'aktif' => true,
        ]);

        Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'PRD-002',
            'nama' => 'Mouse Wireless',
            'harga_beli' => 150000,
            'harga_jual' => 200000,
            'stok' => 1,
            'aktif' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Total Pembelian');
        $response->assertSee('Total Penjualan');
        $response->assertViewHas('totalProducts', 2);
        $response->assertViewHas('totalUsers', 1);
    }

    public function test_warehouse_dashboard_displays_correct_metrics(): void
    {
        $warehouse = User::factory()->create([
            'peran' => 'warehouse_staff',
        ]);

        $category = Category::create([
            'kode' => 'CAT1',
            'nama' => 'Elektronik',
        ]);

        $unit = Unit::create([
            'kode' => 'PCS',
            'nama' => 'Pieces',
        ]);

        Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'PRD-001',
            'nama' => 'Keyboard Gaming',
            'harga_beli' => 500000,
            'harga_jual' => 700000,
            'stok' => 25,
            'aktif' => true,
        ]);

        $response = $this->actingAs($warehouse)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Total Barang');
        $response->assertSee('Total Unit Stok');
        $response->assertSee('Stok Habis');
        $response->assertSee('Barang Masuk (Bulan Ini)');
        $response->assertViewHas('totalProducts', 1);
        $response->assertViewHas('totalStockUnits', 25);
    }

    public function test_cashier_dashboard_displays_correct_metrics(): void
    {
        $cashier = User::factory()->create([
            'peran' => 'cashier',
        ]);

        $category = Category::create([
            'kode' => 'CAT_KASIR',
            'nama' => 'Kategori Kasir',
        ]);

        $unit = Unit::create([
            'kode' => 'PCS',
            'nama' => 'Pieces',
        ]);

        Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'PRD-KASIR-01',
            'nama' => 'Barang Kasir',
            'harga_beli' => 20000,
            'harga_jual' => 30000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $response = $this->actingAs($cashier)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertViewIs('dashboards.Kasir.Dashboard');
        $response->assertSee('Transaksi Hari Ini');
        $response->assertSee('Omzet Hari Ini');
        $response->assertSee('Total Barang');
        $response->assertSee('Status Shift');
        $response->assertSee('Mulai Shift');
        $response->assertViewHas('totalProducts', 1);
    }

    public function test_cashier_can_start_and_end_shift(): void
    {
        $cashier = User::factory()->create([
            'peran' => 'cashier',
        ]);

        $this->actingAs($cashier)
            ->post(route('cashier.shift.start'), [
                'starting_cash' => 250000,
            ])
            ->assertRedirect(route('cashier.index'));

        $this->assertDatabaseHas('shift_kasir', [
            'pengguna_id' => $cashier->id,
            'kas_awal' => 250000,
            'status' => 'open',
        ]);

        $this->actingAs($cashier)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Akhiri Shift')
            ->assertSee('Selesai Shift')
            ->assertSee('250.000');

        $this->actingAs($cashier)
            ->post(route('cashier.shift.end'), [
                'closing_cash' => 250000,
            ])
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('shift_kasir', [
            'pengguna_id' => $cashier->id,
            'kas_akhir' => 250000,
            'status' => 'closed',
        ]);
    }
}
