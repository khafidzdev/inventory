<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CustomerImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_warehouse_staff_cannot_access_customer_import(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);

        $this->actingAs($staff)->get(route('customers.import'))->assertRedirect(route('dashboard'));
    }

    public function test_cashier_can_view_import_page_and_download_template(): void
    {
        $cashier = User::factory()->create(['peran' => 'cashier']);

        $this->actingAs($cashier)
            ->get(route('customers.import'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Pelanggan.PelangganImpor')
            ->assertSee('Petunjuk Impor');

        $templateResponse = $this->actingAs($cashier)->get(route('customers.import.template'));
        $templateResponse->assertStatus(200);
        $this->assertStringContainsString('nama,kode,no_telepon,email,alamat,aktif', $templateResponse->streamedContent());
    }

    public function test_cashier_can_import_customers_from_csv(): void
    {
        $cashier = User::factory()->create(['peran' => 'cashier']);

        $csv = "nama,kode,no_telepon,email,alamat,aktif\n"
            . "Budi Santoso,,08111111111,budi@test.com,Tegal,1\n"
            . "Siti Aminah,PL8888,08222222222,siti@test.com,Slawi,0\n";

        $file = UploadedFile::fake()->createWithContent('customers.csv', $csv);

        $response = $this->actingAs($cashier)->post(route('customers.import.store'), [
            'file' => $file,
        ]);

        $response->assertRedirect(route('customers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('pelanggan', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@test.com',
            'aktif' => true,
        ]);

        $this->assertDatabaseHas('pelanggan', [
            'kode' => 'PL8888',
            'nama' => 'Siti Aminah',
            'aktif' => false,
        ]);
        $this->assertEquals(2, Customer::count());
    }

    public function test_importing_customers_does_not_delete_existing_data(): void
    {
        $cashier = User::factory()->create(['peran' => 'cashier']);

        Customer::create([
            'kode' => 'PL0001',
            'nama' => 'Pelanggan Lama',
            'aktif' => true,
        ]);

        $csv = "nama,kode,no_telepon,email,alamat,aktif\n"
            . "Duplikat Harus Dilewati,PL0001,08111111111,dup@test.com,Tegal,1\n"
            . "Pelanggan Baru Impor,PL0002,08222222222,baru@test.com,Slawi,1\n";

        $file = UploadedFile::fake()->createWithContent('customers.csv', $csv);

        $this->actingAs($cashier)->post(route('customers.import.store'), [
            'file' => $file,
        ])->assertRedirect(route('customers.index'));

        $this->assertEquals(2, Customer::count());
        $this->assertDatabaseHas('pelanggan', ['kode' => 'PL0001', 'nama' => 'Pelanggan Lama']);
        $this->assertDatabaseHas('pelanggan', ['kode' => 'PL0002', 'nama' => 'Pelanggan Baru Impor']);
    }
}

