<?php

namespace Tests\Feature;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SupplierImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_cannot_access_supplier_import(): void
    {
        $cashier = User::factory()->create(['peran' => 'cashier']);

        $this->actingAs($cashier)->get(route('suppliers.import'))->assertRedirect(route('dashboard'));
    }

    public function test_staff_can_view_import_page_and_download_template(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);

        $this->actingAs($staff)
            ->get(route('suppliers.import'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Supplier.SupplierImpor')
            ->assertSee('Petunjuk Impor');

        $templateResponse = $this->actingAs($staff)->get(route('suppliers.import.template'));
        $templateResponse->assertStatus(200);
        $this->assertStringContainsString('nama,kode,no_telepon,email,alamat,aktif', $templateResponse->streamedContent());
    }

    public function test_staff_can_import_suppliers_from_csv(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);

        $csv = "nama,kode,no_telepon,email,alamat,aktif\n"
            . "PT Nusantara Jaya,,08111111111,nusantara@test.com,Jakarta,1\n"
            . "CV Berkah Abadi,SP8888,08222222222,berkah@test.com,Surabaya,0\n";

        $file = UploadedFile::fake()->createWithContent('suppliers.csv', $csv);

        $response = $this->actingAs($staff)->post(route('suppliers.import.store'), [
            'file' => $file,
        ]);

        $response->assertRedirect(route('suppliers.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('supplier', [
            'nama' => 'PT Nusantara Jaya',
            'email' => 'nusantara@test.com',
            'aktif' => true,
        ]);

        $this->assertDatabaseHas('supplier', [
            'kode' => 'SP8888',
            'nama' => 'CV Berkah Abadi',
            'aktif' => false,
        ]);
        $this->assertEquals(2, Supplier::count());
    }

    public function test_importing_suppliers_does_not_delete_existing_data(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);

        Supplier::create([
            'kode' => 'SP0001',
            'nama' => 'Supplier Lama',
            'aktif' => true,
        ]);

        $csv = "nama,kode,no_telepon,email,alamat,aktif\n"
            . "Duplikat Harus Dilewati,SP0001,08111111111,dup@test.com,Jakarta,1\n"
            . "Supplier Baru Impor,SP0002,08222222222,baru@test.com,Bandung,1\n";

        $file = UploadedFile::fake()->createWithContent('suppliers.csv', $csv);

        $this->actingAs($staff)->post(route('suppliers.import.store'), [
            'file' => $file,
        ])->assertRedirect(route('suppliers.index'));

        $this->assertEquals(2, Supplier::count());
        $this->assertDatabaseHas('supplier', ['kode' => 'SP0001', 'nama' => 'Supplier Lama']);
        $this->assertDatabaseHas('supplier', ['kode' => 'SP0002', 'nama' => 'Supplier Baru Impor']);
    }
}

