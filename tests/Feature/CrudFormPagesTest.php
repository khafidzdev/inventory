<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CrudFormPagesTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Form Test',
            'username' => 'admin_form',
            'email' => 'adminform@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'super_admin',
            'aktif' => true,
        ]);
    }

    public function test_product_create_and_edit_pages_render(): void
    {
        $category = Category::create(['kode' => 'ELC', 'nama' => 'Elektronik']);
        $unit = Unit::create(['kode' => 'PCS', 'nama' => 'Pieces']);
        $product = Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'SKU-PAGE-1',
            'nama' => 'Keyboard',
            'harga_beli' => 50000,
            'harga_jual' => 75000,
            'stok' => 5,
            'aktif' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('products.create'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Barang.BarangTambah')
            ->assertSee('Tambah Data Produk');

        $this->actingAs($this->admin)
            ->get(route('products.edit', $product))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Barang.BarangEdit')
            ->assertSee('Edit Data Produk')
            ->assertSee('Keyboard');
    }

    public function test_category_create_and_edit_pages_render(): void
    {
        $category = Category::create(['kode' => 'ATK', 'nama' => 'Alat Tulis']);

        $this->actingAs($this->admin)
            ->get(route('categories.create'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Kategori.KategoriTambah')
            ->assertSee('Tambah Data Kategori');

        $this->actingAs($this->admin)
            ->get(route('categories.edit', $category))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Kategori.KategoriEdit')
            ->assertSee('Edit Data Kategori')
            ->assertSee('Alat Tulis');
    }

    public function test_unit_create_and_edit_pages_render(): void
    {
        $unit = Unit::create(['kode' => 'BOX', 'nama' => 'Box']);

        $this->actingAs($this->admin)
            ->get(route('units.create'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Satuan.SatuanTambah')
            ->assertSee('Tambah Data Satuan');

        $this->actingAs($this->admin)
            ->get(route('units.edit', $unit))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Satuan.SatuanEdit')
            ->assertSee('Edit Data Satuan')
            ->assertSee('Box');
    }

    public function test_supplier_create_and_edit_pages_render(): void
    {
        $supplier = Supplier::create([
            'kode' => 'SP0001',
            'nama' => 'PT Maju Jaya',
            'aktif' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('suppliers.create'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Supplier.SupplierTambah')
            ->assertSee('Tambah Data Supplier');

        $this->actingAs($this->admin)
            ->get(route('suppliers.edit', $supplier))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Supplier.SupplierEdit')
            ->assertSee('Edit Data Supplier')
            ->assertSee('PT Maju Jaya');
    }

    public function test_user_create_and_edit_pages_render(): void
    {
        $cashier = User::create([
            'nama' => 'Kasir Satu',
            'username' => 'kasir_satu',
            'email' => 'kasirsatu@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'cashier',
            'aktif' => true,
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.users.create'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Pengguna.PenggunaTambah')
            ->assertSee('Tambah Data User');

        $this->actingAs($this->admin)
            ->get(route('admin.users.edit', $cashier))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Pengguna.PenggunaEdit')
            ->assertSee('Edit Data User')
            ->assertSee('Kasir Satu');
    }
}

