<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::firstOrCreate(
            ['kode' => 'ELC'],
            ['nama' => 'Elektronik']
        );

        $stationery = Category::firstOrCreate(
            ['kode' => 'ATK'],
            ['nama' => 'Alat Tulis Kantor']
        );

        $food = Category::firstOrCreate(
            ['kode' => 'FNB'],
            ['nama' => 'Makanan & Minuman']
        );

        $pcs = Unit::firstOrCreate(
            ['kode' => 'PCS'],
            ['nama' => 'Pieces']
        );

        $box = Unit::firstOrCreate(
            ['kode' => 'BOX'],
            ['nama' => 'Box']
        );

        $pack = Unit::firstOrCreate(
            ['kode' => 'PCK'],
            ['nama' => 'Pack']
        );

        Product::firstOrCreate(
            ['sku' => 'PRD-001'],
            [
                'kategori_id' => $electronics->id,
                'satuan_id' => $pcs->id,
                'kode' => 'BR0001',
                'nama' => 'Mouse Wireless Logitech M170',
                'harga_beli' => 120000,
                'harga_jual' => 165000,
                'stok' => 25,
                'aktif' => true,
            ]
        );

        Product::firstOrCreate(
            ['sku' => 'PRD-002'],
            [
                'kategori_id' => $stationery->id,
                'satuan_id' => $box->id,
                'kode' => 'BR0002',
                'nama' => 'Kertas HVS A4 75gsm PaperOne',
                'harga_beli' => 45000,
                'harga_jual' => 55000,
                'stok' => 50,
                'aktif' => true,
            ]
        );

        Product::firstOrCreate(
            ['sku' => 'PRD-003'],
            [
                'kategori_id' => $food->id,
                'satuan_id' => $pack->id,
                'kode' => 'BR0003',
                'nama' => 'Kopi Arabika Gayo 250gr',
                'harga_beli' => 60000,
                'harga_jual' => 85000,
                'stok' => 15,
                'aktif' => true,
            ]
        );
    }
}
