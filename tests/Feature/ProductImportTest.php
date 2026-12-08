<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashier_cannot_access_product_import(): void
    {
        $cashier = User::factory()->create(['peran' => 'cashier']);

        $this->actingAs($cashier)->get(route('products.import'))->assertRedirect(route('dashboard'));
    }

    public function test_staff_can_view_import_page_and_download_template(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);

        $this->actingAs($staff)
            ->get(route('products.import'))
            ->assertStatus(200)
            ->assertViewIs('dashboards.Barang.BarangImpor')
            ->assertSee('Petunjuk Impor');

        $templateResponse = $this->actingAs($staff)->get(route('products.import.template'));
        $templateResponse->assertStatus(200);
        $this->assertStringContainsString('nama,kategori,satuan,sku,harga_beli,harga_jual,stok,kadaluarsa,aktif', $templateResponse->streamedContent());
    }

    public function test_staff_can_import_products_from_csv(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);

        $csv = "nama,kategori,satuan,sku,harga_beli,harga_jual,stok,aktif\n"
            . "Mouse Wireless M170,Elektronik,PCS,,120000,165000,25,1\n"
            . "Kertas HVS A4,Alat Tulis,BOX,PRD-HVS-01,40000,55000,50,0\n";

        $file = UploadedFile::fake()->createWithContent('products.csv', $csv);

        $response = $this->actingAs($staff)->post(route('products.import.store'), [
            'file' => $file,
        ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('barang', [
            'nama' => 'Mouse Wireless M170',
            'harga_beli' => 120000,
            'harga_jual' => 165000,
            'stok' => 25,
            'aktif' => true,
        ]);

        $this->assertDatabaseHas('barang', [
            'sku' => 'PRD-HVS-01',
            'nama' => 'Kertas HVS A4',
            'stok' => 50,
            'aktif' => false,
        ]);
        $this->assertEquals(2, Product::count());
    }

    public function test_importing_products_does_not_delete_existing_data(): void
    {
        $staff = User::factory()->create(['peran' => 'warehouse_staff']);
        $category = \App\Models\Category::create(['kode' => 'ELC', 'nama' => 'Elektronik']);
        $unit = \App\Models\Unit::create(['kode' => 'PCS', 'nama' => 'Pieces']);

        Product::create([
            'kategori_id' => $category->id,
            'satuan_id' => $unit->id,
            'sku' => 'PRD-0001',
            'nama' => 'Barang Lama',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 10,
            'aktif' => true,
        ]);

        $csv = "nama,kategori,satuan,sku,harga_beli,harga_jual,stok,aktif\n"
            . "Duplikat Harus Dilewati,Elektronik,PCS,PRD-0001,20000,30000,5,1\n"
            . "Barang Baru Impor,Elektronik,PCS,,50000,75000,20,1\n";

        $file = UploadedFile::fake()->createWithContent('products.csv', $csv);

        $this->actingAs($staff)->post(route('products.import.store'), [
            'file' => $file,
        ])->assertRedirect(route('products.index'));

        $this->assertEquals(2, Product::count());
        $this->assertDatabaseHas('barang', ['sku' => 'PRD-0001', 'nama' => 'Barang Lama', 'stok' => 10]);
        $this->assertDatabaseHas('barang', ['nama' => 'Barang Baru Impor', 'stok' => 20]);
    }
}

