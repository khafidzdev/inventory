<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private User $cashier;
    private Category $category;
    private Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Product Test',
            'username' => 'admin_product',
            'email' => 'adminprod@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'super_admin',
            'aktif' => true,
        ]);

        $this->staff = User::create([
            'nama' => 'Staff Product Test',
            'username' => 'staff_product',
            'email' => 'staffprod@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'warehouse_staff',
            'aktif' => true,
        ]);

        $this->cashier = User::create([
            'nama' => 'Cashier Test',
            'username' => 'cashier_product',
            'email' => 'cashierprod@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'cashier',
            'aktif' => true,
        ]);

        $this->category = Category::create([
            'kode' => 'ELC',
            'nama' => 'Electronics',
        ]);

        $this->unit = Unit::create([
            'kode' => 'PCS',
            'nama' => 'Pieces',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('products.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_cashier_can_access_products(): void
    {
        $response = $this->actingAs($this->cashier)->get(route('products.index'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboards.Barang.Barang');
    }

    public function test_admin_can_view_products(): void
    {
        Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'SKU-001',
            'nama' => 'Wireless Keyboard',
            'harga_beli' => 100000,
            'harga_jual' => 150000,
            'stok' => 20,
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->admin)->get(route('products.index'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboards.Barang.Barang');
        $response->assertSee('Wireless Keyboard');
        $response->assertSee('SKU-001');
    }

    public function test_petugas_staff_can_view_products(): void
    {
        $response = $this->actingAs($this->staff)->get(route('products.index'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboards.Barang.Barang');
    }

    public function test_petugas_staff_can_create_product_with_image_and_stock(): void
    {
        Storage::fake('public');
        $file = UploadedFile::fake()->image('product.jpg');

        $response = $this->actingAs($this->staff)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'unit_id' => $this->unit->id,
            'sku' => 'PRD-NEW-01',
            'name' => 'Gaming Mouse',
            'image' => $file,
            'purchase_price' => 200000,
            'selling_price' => 275000,
            'stock' => 15,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('barang', [
            'sku' => 'PRD-NEW-01',
            'nama' => 'Gaming Mouse',
            'harga_beli' => 200000,
            'harga_jual' => 275000,
            'stok' => 15,
            'aktif' => true,
        ]);

        $product = Product::where('sku', 'PRD-NEW-01')->first();
        $this->assertNotNull($product->gambar);
        Storage::disk('public')->assertExists($product->gambar);
    }

    public function test_admin_can_update_product_stock_and_image(): void
    {
        Storage::fake('public');

        $product = Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'PRD-UPDATE',
            'nama' => 'Old Product Name',
            'harga_beli' => 50000,
            'harga_jual' => 70000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $newImage = UploadedFile::fake()->image('new-image.png');

        $response = $this->actingAs($this->admin)->put(route('products.update', $product), [
            'category_id' => $this->category->id,
            'unit_id' => $this->unit->id,
            'sku' => 'PRD-UPDATE',
            'name' => 'Updated Product Name',
            'image' => $newImage,
            'purchase_price' => 55000,
            'selling_price' => 80000,
            'stock' => 30,
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $product->refresh();
        $this->assertSame('Updated Product Name', $product->nama);
        $this->assertSame('55000.00', (string) $product->harga_beli);
        $this->assertSame('80000.00', (string) $product->harga_jual);
        $this->assertSame(30, $product->stok);
        $this->assertFalse($product->aktif);
        $this->assertNotNull($product->gambar);
        Storage::disk('public')->assertExists($product->gambar);
    }

    public function test_admin_can_delete_product_and_staff_cannot(): void
    {
        $product = Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'PRD-DELETE',
            'nama' => 'Product to Delete',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 5,
            'aktif' => true,
        ]);

        $this->actingAs($this->staff)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('dashboard'));

        $response = $this->actingAs($this->admin)->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('barang', [
            'id' => $product->id,
        ]);
    }

    public function test_product_validation_prevents_duplicate_sku(): void
    {
        Product::create([
            'kategori_id' => $this->category->id,
            'satuan_id' => $this->unit->id,
            'sku' => 'SKU-DUPLICATE',
            'nama' => 'Existing Product',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->staff)->post(route('products.store'), [
            'category_id' => $this->category->id,
            'unit_id' => $this->unit->id,
            'sku' => 'SKU-DUPLICATE',
            'name' => 'New Product Same SKU',
            'purchase_price' => 20000,
            'selling_price' => 30000,
            'stock' => 5,
            'is_active' => '1',
        ]);

        $response->assertSessionHasErrors(['sku']);
    }
}
