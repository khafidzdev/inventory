<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CategoryAndUnitCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Cat Test',
            'username' => 'admin_cat',
            'email' => 'admincat@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'super_admin',
            'aktif' => true,
        ]);

        $this->staff = User::create([
            'nama' => 'Staff Cat Test',
            'username' => 'staff_cat',
            'email' => 'staffcat@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'warehouse_staff',
            'aktif' => true,
        ]);

        $this->cashier = User::create([
            'nama' => 'Cashier Cat Test',
            'username' => 'cashier_cat',
            'email' => 'cashiercat@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'cashier',
            'aktif' => true,
        ]);
    }

    // --- CATEGORY TESTS ---

    public function test_cashier_cannot_access_categories(): void
    {
        $response = $this->actingAs($this->cashier)->get(route('categories.index'));
        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_staff_and_admin_can_view_categories(): void
    {
        $cat = Category::create(['kode' => 'TEST', 'nama' => 'Test Category']);

        $responseAdmin = $this->actingAs($this->admin)->get(route('categories.index'));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertViewIs('dashboards.Kategori.Kategori');
        $responseAdmin->assertSee('Test Category');

        $responseStaff = $this->actingAs($this->staff)->get(route('categories.index'));
        $responseStaff->assertStatus(200);
        $responseStaff->assertSee('Test Category');
    }

    public function test_staff_can_create_category(): void
    {
        $response = $this->actingAs($this->staff)->post(route('categories.store'), [
            'code' => 'otm',
            'name' => 'Otomotif',
        ]);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kategori', [
            'kode' => 'OTM',
            'nama' => 'Otomotif',
        ]);
    }

    public function test_admin_can_update_category(): void
    {
        $cat = Category::create(['kode' => 'FSH', 'nama' => 'Fashion']);

        $response = $this->actingAs($this->admin)->put(route('categories.update', $cat), [
            'code' => 'FSH-MOD',
            'name' => 'Fashion & Pakaian',
        ]);

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');

        $cat->refresh();
        $this->assertSame('FSH-MOD', $cat->kode);
        $this->assertSame('Fashion & Pakaian', $cat->nama);
    }

    public function test_cannot_delete_category_in_use_by_products(): void
    {
        $cat = Category::create(['kode' => 'IN_USE', 'nama' => 'Category In Use']);
        $unit = Unit::create(['kode' => 'PC1', 'nama' => 'Pieces']);

        Product::create([
            'kategori_id' => $cat->id,
            'satuan_id' => $unit->id,
            'sku' => 'SKU-IN-USE',
            'nama' => 'Product Connected',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('categories.destroy', $cat));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('kategori', ['id' => $cat->id]);
    }

    public function test_can_delete_unused_category(): void
    {
        $cat = Category::create(['kode' => 'UNUSED', 'nama' => 'Unused Category']);

        $response = $this->actingAs($this->admin)->delete(route('categories.destroy', $cat));

        $response->assertRedirect(route('categories.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('kategori', ['id' => $cat->id]);
    }

    // --- UNIT TESTS ---

    public function test_cashier_cannot_access_units(): void
    {
        $response = $this->actingAs($this->cashier)->get(route('units.index'));
        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_staff_and_admin_can_view_units(): void
    {
        $unit = Unit::create(['kode' => 'ROLL', 'nama' => 'Roll']);

        $responseAdmin = $this->actingAs($this->admin)->get(route('units.index'));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertViewIs('dashboards.Satuan.Satuan');
        $responseAdmin->assertSee('Roll');

        $responseStaff = $this->actingAs($this->staff)->get(route('units.index'));
        $responseStaff->assertStatus(200);
        $responseStaff->assertSee('Roll');
    }

    public function test_staff_can_create_unit(): void
    {
        $response = $this->actingAs($this->staff)->post(route('units.store'), [
            'code' => 'btl',
            'name' => 'Botol',
        ]);

        $response->assertRedirect(route('units.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('satuan', [
            'kode' => 'BTL',
            'nama' => 'Botol',
        ]);
    }

    public function test_admin_can_update_unit(): void
    {
        $unit = Unit::create(['kode' => 'CAN', 'nama' => 'Can']);

        $response = $this->actingAs($this->admin)->put(route('units.update', $unit), [
            'code' => 'KLG',
            'name' => 'Kaleng',
        ]);

        $response->assertRedirect(route('units.index'));
        $response->assertSessionHas('success');

        $unit->refresh();
        $this->assertSame('KLG', $unit->kode);
        $this->assertSame('Kaleng', $unit->nama);
    }

    public function test_cannot_delete_unit_in_use_by_products(): void
    {
        $cat = Category::create(['kode' => 'CAT1', 'nama' => 'Cat 1']);
        $unit = Unit::create(['kode' => 'IN_USE_U', 'nama' => 'Unit In Use']);

        Product::create([
            'kategori_id' => $cat->id,
            'satuan_id' => $unit->id,
            'sku' => 'SKU-UNIT-IN-USE',
            'nama' => 'Product With Unit',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('units.destroy', $unit));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('satuan', ['id' => $unit->id]);
    }

    public function test_can_delete_unused_unit(): void
    {
        $unit = Unit::create(['kode' => 'UNUSED_U', 'nama' => 'Unused Unit']);

        $response = $this->actingAs($this->admin)->delete(route('units.destroy', $unit));

        $response->assertRedirect(route('units.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('satuan', ['id' => $unit->id]);
    }
}
