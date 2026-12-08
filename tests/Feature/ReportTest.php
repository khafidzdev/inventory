<?php

namespace Tests\Feature;

use App\Models\CashierShift;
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

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private Category $category;
    private Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['peran' => 'super_admin']);
        $this->category = Category::create(['kode' => 'ELC', 'nama' => 'Elektronik']);
        $this->unit = Unit::create(['kode' => 'PCS', 'nama' => 'Pieces']);
    }

    public function test_guest_cannot_access_reports(): void
    {
        $this->get(route('reports.sales'))->assertRedirect(route('login'));
        $this->get(route('reports.stock'))->assertRedirect(route('login'));
    }

    public function test_sales_report_displays_transactions(): void
    {
        $product = Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'SKU-RPT-1',
            'nama' => 'Monitor LED',
            'harga_beli' => 1000000,
            'harga_jual' => 1500000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $transaction = Transaction::create([
            'no_faktur' => 'INV-RPT-001',
            'pengguna_id' => $this->admin->id,
            'total' => 3000000,
            'jumlah_bayar' => 3000000,
            'kembalian' => 0,
            'metode_pembayaran' => 'cash',
        ]);

        TransactionItem::create([
            'penjualan_id' => $transaction->id,
            'barang_id' => $product->id,
            'jumlah' => 2,
            'harga' => 1500000,
            'subtotal' => 3000000,
        ]);

        $this->actingAs($this->admin)
            ->get(route('reports.sales', [
                'start_date' => now()->toDateString(),
                'end_date' => now()->toDateString(),
            ]))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Laporan.Penjualan')
            ->assertSee('INV-RPT-001')
            ->assertSee('3.000.000');
    }

    public function test_stock_report_supports_filters(): void
    {
        Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'SKU-SAFE',
            'nama' => 'Barang Aman',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 20,
            'aktif' => true,
        ]);

        Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'SKU-OUT',
            'nama' => 'Barang Habis',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 0,
            'aktif' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('reports.stock'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Laporan.Stok')
            ->assertSee('Barang Aman')
            ->assertSee('Barang Habis');

        $this->actingAs($this->admin)
            ->get(route('reports.stock', ['filter' => 'out']))
            ->assertStatus(200)
            ->assertSee('Barang Habis')
            ->assertDontSee('Barang Aman');
    }

    public function test_purchase_profit_loss_shift_and_expired_reports_render_correctly(): void
    {
        $supplier = Supplier::create(['kode' => 'SP-RPT', 'nama' => 'PT Laporan', 'aktif' => true]);

        $expiredProduct = Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'kode' => 'BR0001',
            'sku' => 'SKU-EXP-1',
            'nama' => 'Susu Kadaluarsa',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 5,
            'kadaluarsa' => now()->subDays(2)->toDateString(),
            'aktif' => true,
        ]);

        $soonProduct = Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'kode' => 'BR0002',
            'sku' => 'SKU-EXP-2',
            'nama' => 'Roti Segera Kadaluarsa',
            'harga_beli' => 5000,
            'harga_jual' => 8000,
            'stok' => 10,
            'kadaluarsa' => now()->addDays(10)->toDateString(),
            'aktif' => true,
        ]);

        $purchase = Purchase::create([
            'no_pembelian' => 'PB-RPT-001',
            'supplier_id' => $supplier->id,
            'pengguna_id' => $this->admin->id,
            'tanggal_pembelian' => now()->toDateString(),
            'total' => 50000,
        ]);
        PurchaseItem::create([
            'pembelian_id' => $purchase->id,
            'barang_id' => $expiredProduct->id,
            'jumlah' => 5,
            'harga' => 10000,
            'subtotal' => 50000,
        ]);

        $trx = Transaction::create([
            'no_faktur' => 'INV-LR-001',
            'pengguna_id' => $this->admin->id,
            'total' => 30000,
            'jumlah_bayar' => 30000,
            'kembalian' => 0,
            'metode_pembayaran' => 'cash',
        ]);
        TransactionItem::create([
            'penjualan_id' => $trx->id,
            'barang_id' => $expiredProduct->id,
            'jumlah' => 2,
            'harga' => 15000,
            'subtotal' => 30000,
        ]);

        CashierShift::create([
            'pengguna_id' => $this->admin->id,
            'waktu_mulai' => now(),
            'kas_awal' => 100000,
            'status' => 'open',
        ]);

        $this->actingAs($this->admin)
            ->get(route('reports.purchases'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Laporan.Pembelian')
            ->assertSee('PB-RPT-001');

        $this->actingAs($this->admin)
            ->get(route('reports.profit-loss'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Laporan.LabaRugi')
            ->assertSee('INV-LR-001')
            ->assertSee('10.000');

        $this->actingAs($this->admin)
            ->get(route('reports.shifts'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Laporan.Shift')
            ->assertSee('100.000');

        $this->actingAs($this->admin)
            ->get(route('reports.expired', ['filter' => 'expired']))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Laporan.Kadaluarsa')
            ->assertSee('Susu Kadaluarsa')
            ->assertDontSee('Roti Segera Kadaluarsa');

        $this->actingAs($this->admin)
            ->get(route('reports.expired', ['filter' => 'soon']))
            ->assertStatus(200)
            ->assertSee('Roti Segera Kadaluarsa')
            ->assertDontSee('Susu Kadaluarsa');
    }
}

