<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama' => 'Admin Supplier Test',
            'username' => 'admin_sup',
            'email' => 'adminsup@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'super_admin',
            'aktif' => true,
        ]);

        $this->staff = User::create([
            'nama' => 'Staff Supplier Test',
            'username' => 'staff_sup',
            'email' => 'staffsup@inventory.com',
            'password' => Hash::make('password123'),
            'peran' => 'warehouse_staff',
            'aktif' => true,
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get(route('suppliers.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_staff_and_admin_can_view_suppliers(): void
    {
        Supplier::create([
            'kode' => 'SP0001',
            'nama' => 'PT Sumber Makmur',
            'no_telepon' => '081234567890',
            'email' => 'cs@sumbermakmur.co.id',
            'alamat' => 'Jl. Merdeka No. 10',
            'aktif' => true,
        ]);

        $responseAdmin = $this->actingAs($this->admin)->get(route('suppliers.index'));
        $responseAdmin->assertStatus(200);
        $responseAdmin->assertViewIs('dashboards.Supplier.Supplier');
        $responseAdmin->assertSee('PT Sumber Makmur');
        $responseAdmin->assertSee('SP0001');

        $responseStaff = $this->actingAs($this->staff)->get(route('suppliers.index'));
        $responseStaff->assertStatus(200);
        $responseStaff->assertSee('PT Sumber Makmur');
    }

    public function test_staff_can_create_supplier_with_auto_generated_code(): void
    {
        $response1 = $this->actingAs($this->staff)->post(route('suppliers.store'), [
            'code' => '',
            'name' => 'Supplier Pertama',
            'phone' => '085526222907',
            'email' => 'satu@supplier.test',
            'address' => 'Bandung',
            'is_active' => '1',
        ]);

        $response1->assertRedirect(route('suppliers.index'));
        $response1->assertSessionHas('success');

        $this->assertDatabaseHas('supplier', [
            'kode' => 'SP0001',
            'nama' => 'Supplier Pertama',
            'no_telepon' => '085526222907',
            'email' => 'satu@supplier.test',
            'alamat' => 'Bandung',
            'aktif' => true,
        ]);

        $response2 = $this->actingAs($this->staff)->post(route('suppliers.store'), [
            'name' => 'Supplier Kedua',
            'is_active' => '0',
        ]);

        $response2->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseHas('supplier', [
            'kode' => 'SP0002',
            'nama' => 'Supplier Kedua',
            'aktif' => false,
        ]);
    }

    public function test_admin_can_create_supplier_with_custom_code(): void
    {
        $response = $this->actingAs($this->admin)->post(route('suppliers.store'), [
            'code' => 'sup-bri',
            'name' => 'EDC BRI',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('suppliers.index'));

        $this->assertDatabaseHas('supplier', [
            'kode' => 'SUP-BRI',
            'nama' => 'EDC BRI',
        ]);
    }

    public function test_store_validates_required_and_unique_fields(): void
    {
        Supplier::create([
            'kode' => 'SP0001',
            'nama' => 'Existing Supplier',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->staff)->post(route('suppliers.store'), [
            'code' => 'SP0001',
            'name' => '',
            'email' => 'not-an-email',
            'is_active' => '1',
        ]);

        $response->assertSessionHasErrors(['code', 'name', 'email']);
    }

    public function test_admin_can_update_supplier(): void
    {
        $supplier = Supplier::create([
            'kode' => 'SP0001',
            'nama' => 'Old Supplier',
            'no_telepon' => '081111111',
            'aktif' => true,
        ]);

        $response = $this->actingAs($this->admin)->put(route('suppliers.update', $supplier), [
            'code' => 'sp0001-rev',
            'name' => 'Updated Supplier',
            'phone' => '082222222',
            'email' => 'updated@supplier.test',
            'address' => 'Jakarta',
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('suppliers.index'));
        $response->assertSessionHas('success');

        $supplier->refresh();
        $this->assertSame('SP0001-REV', $supplier->kode);
        $this->assertSame('Updated Supplier', $supplier->nama);
        $this->assertSame('082222222', $supplier->no_telepon);
        $this->assertSame('updated@supplier.test', $supplier->email);
        $this->assertSame('Jakarta', $supplier->alamat);
        $this->assertFalse($supplier->aktif);
    }

    public function test_admin_can_delete_supplier_and_staff_cannot(): void
    {
        $supplier = Supplier::create([
            'kode' => 'SP0099',
            'nama' => 'Delete Me',
            'aktif' => true,
        ]);

        $this->actingAs($this->staff)
            ->delete(route('suppliers.destroy', $supplier))
            ->assertRedirect(route('dashboard'));

        $response = $this->actingAs($this->admin)->delete(route('suppliers.destroy', $supplier));

        $response->assertRedirect(route('suppliers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('supplier', ['id' => $supplier->id]);
    }
}

