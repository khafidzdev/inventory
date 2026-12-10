<?php

namespace Database\Seeders;

use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        $bahanPokok = Category::firstOrCreate(
            ['kode' => 'KT0001'],
            ['nama' => 'Bahan Pokok']
        );

        $minuman = Category::firstOrCreate(
            ['kode' => 'KT0002'],
            ['nama' => 'Minuman & Susu']
        );

        $makananBumbu = Category::firstOrCreate(
            ['kode' => 'KT0003'],
            ['nama' => 'Makanan & Bumbu']
        );

        $pcs = Unit::firstOrCreate(['kode' => 'PCS'], ['nama' => 'Pieces']);
        $kg = Unit::firstOrCreate(['kode' => 'KG'], ['nama' => 'Kilogram']);
        $dus = Unit::firstOrCreate(['kode' => 'DUS'], ['nama' => 'Dus']);
        $pck = Unit::firstOrCreate(['kode' => 'PCK'], ['nama' => 'Pack']);
        $btl = Unit::firstOrCreate(['kode' => 'BTL'], ['nama' => 'Botol']);

        $images = [
            'products/272fc3de-a64a-49e6-9bd3-a83cfe55b927.webp',
            'products/B2okFvnwG0lPC5jteZ8nW4Ai18bQl7DfHMBueKxe.png',
            'products/lU5vQ004OHKizDfWMjsCIANTFgF4aBISk0aRZXe4.webp',
            'products/wwTp0bMIe0FskLG6ms786FncGZyUVdyInlJIMqix.png',
        ];

        $items = [
            [
                'kode' => 'BR0001',
                'sku' => 'SMB-001',
                'nama' => 'Beras Premium Pandan Wangi 5kg',
                'kategori_id' => $bahanPokok->id,
                'satuan_id' => $pck->id,
                'gambar' => $images[0],
                'harga_beli' => 68000,
                'harga_jual' => 75000,
                'stok' => 30,
                'kadaluarsa' => now()->addMonths(6)->toDateString(),
            ],
            [
                'kode' => 'BR0002',
                'sku' => 'SMB-002',
                'nama' => 'Minyak Goreng Bimoli 2L',
                'kategori_id' => $bahanPokok->id,
                'satuan_id' => $pck->id,
                'gambar' => $images[1],
                'harga_beli' => 32000,
                'harga_jual' => 37000,
                'stok' => 40,
                'kadaluarsa' => now()->addMonths(8)->toDateString(),
            ],
            [
                'kode' => 'BR0003',
                'sku' => 'SMB-003',
                'nama' => 'Gula Pasir Gulaku 1kg',
                'kategori_id' => $bahanPokok->id,
                'satuan_id' => $kg->id,
                'gambar' => $images[2],
                'harga_beli' => 15500,
                'harga_jual' => 18000,
                'stok' => 50,
                'kadaluarsa' => now()->addMonths(10)->toDateString(),
            ],
            [
                'kode' => 'BR0004',
                'sku' => 'SMB-004',
                'nama' => 'Telur Ayam Negeri 1kg',
                'kategori_id' => $bahanPokok->id,
                'satuan_id' => $kg->id,
                'gambar' => $images[3],
                'harga_beli' => 25000,
                'harga_jual' => 29000,
                'stok' => 20,
                'kadaluarsa' => now()->addDays(12)->toDateString(),
            ],
            [
                'kode' => 'BR0005',
                'sku' => 'SMB-005',
                'nama' => 'Tepung Terigu Segitiga Biru 1kg',
                'kategori_id' => $bahanPokok->id,
                'satuan_id' => $kg->id,
                'gambar' => $images[0],
                'harga_beli' => 11500,
                'harga_jual' => 14000,
                'stok' => 35,
                'kadaluarsa' => now()->addMonths(5)->toDateString(),
            ],
            [
                'kode' => 'BR0006',
                'sku' => 'SMB-006',
                'nama' => 'Indomie Goreng 1 Dus (40 Pcs)',
                'kategori_id' => $makananBumbu->id,
                'satuan_id' => $dus->id,
                'gambar' => $images[1],
                'harga_beli' => 112000,
                'harga_jual' => 122000,
                'stok' => 18,
                'kadaluarsa' => now()->addMonths(7)->toDateString(),
            ],
            [
                'kode' => 'BR0007',
                'sku' => 'SMB-007',
                'nama' => 'Kecap Manis Bango 520ml',
                'kategori_id' => $makananBumbu->id,
                'satuan_id' => $btl->id,
                'gambar' => $images[2],
                'harga_beli' => 21000,
                'harga_jual' => 25000,
                'stok' => 24,
                'kadaluarsa' => now()->addMonths(9)->toDateString(),
            ],
            [
                'kode' => 'BR0008',
                'sku' => 'SMB-008',
                'nama' => 'Kopi Kapal Api Special 165gr',
                'kategori_id' => $minuman->id,
                'satuan_id' => $pck->id,
                'gambar' => $images[3],
                'harga_beli' => 13500,
                'harga_jual' => 17000,
                'stok' => 28,
                'kadaluarsa' => now()->addDays(20)->toDateString(),
            ],
            [
                'kode' => 'BR0009',
                'sku' => 'SMB-009',
                'nama' => 'Teh Celup Sariwangi Isi 25',
                'kategori_id' => $minuman->id,
                'satuan_id' => $pcs->id,
                'gambar' => $images[0],
                'harga_beli' => 6500,
                'harga_jual' => 8500,
                'stok' => 45,
                'kadaluarsa' => now()->addMonths(12)->toDateString(),
            ],
            [
                'kode' => 'BR0010',
                'sku' => 'SMB-010',
                'nama' => 'Susu UHT Full Cream 1L',
                'kategori_id' => $minuman->id,
                'satuan_id' => $pcs->id,
                'gambar' => $images[1],
                'harga_beli' => 16000,
                'harga_jual' => 21000,
                'stok' => 10,
                'kadaluarsa' => now()->subDays(5)->toDateString(),
            ],
        ];

        $products = [];
        foreach ($items as $item) {
            $products[] = Product::firstOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, ['aktif' => true])
            );
        }

        $s1 = Supplier::firstOrCreate(
            ['kode' => 'SP0001'],
            [
                'nama' => 'PT Pangan Nusantara',
                'no_telepon' => '081234560001',
                'email' => 'sales@pangannusantara.test',
                'alamat' => 'Jl. Raya Pasar Induk No. 10, Jakarta',
                'aktif' => true,
            ]
        );

        $s2 = Supplier::firstOrCreate(
            ['kode' => 'SP0002'],
            [
                'nama' => 'CV Sembako Sejahtera',
                'no_telepon' => '081234560002',
                'email' => 'order@sembakosejahtera.test',
                'alamat' => 'Jl. Gudang Raya No. 25, Bekasi',
                'aktif' => true,
            ]
        );

        $c1 = Customer::firstOrCreate(
            ['kode' => 'PL0001'],
            [
                'nama' => 'Budi Santoso',
                'no_telepon' => '081311112222',
                'email' => 'budi@pelanggan.test',
                'alamat' => 'Jl. Melati No. 5',
                'aktif' => true,
            ]
        );

        Customer::firstOrCreate(
            ['kode' => 'PL0002'],
            [
                'nama' => 'Siti Rahma',
                'no_telepon' => '081333334444',
                'email' => 'siti@pelanggan.test',
                'alamat' => 'Jl. Kenanga No. 12',
                'aktif' => true,
            ]
        );

        $admin = User::where('username', 'admin')->first();
        $kasir = User::where('username', 'kasir')->first() ?? $admin;
        $staff = User::where('username', 'staff')->first() ?? $admin;

        if ($staff && Purchase::count() === 0) {
            $pb1 = Purchase::create([
                'no_pembelian' => 'PB-20261210-001',
                'supplier_id' => $s1->id,
                'pengguna_id' => $staff->id,
                'tanggal_pembelian' => now()->subDays(2)->toDateString(),
                'total' => 680000,
                'catatan' => 'Restock beras premium',
            ]);
            PurchaseItem::create([
                'pembelian_id' => $pb1->id,
                'barang_id' => $products[0]->id,
                'jumlah' => 10,
                'harga' => 68000,
                'subtotal' => 680000,
            ]);

            $pb2 = Purchase::create([
                'no_pembelian' => 'PB-20261210-002',
                'supplier_id' => $s2->id,
                'pengguna_id' => $staff->id,
                'tanggal_pembelian' => now()->toDateString(),
                'total' => 640000,
                'catatan' => 'Restock minyak goreng',
            ]);
            PurchaseItem::create([
                'pembelian_id' => $pb2->id,
                'barang_id' => $products[1]->id,
                'jumlah' => 20,
                'harga' => 32000,
                'subtotal' => 640000,
            ]);
        }

        if ($kasir && CashierShift::count() === 0) {
            CashierShift::create([
                'pengguna_id' => $kasir->id,
                'kas_awal' => 100000,
                'kas_akhir' => 256000,
                'waktu_mulai' => now()->subHours(6),
                'waktu_selesai' => now()->subHours(1),
                'status' => 'closed',
            ]);
        }

        if ($kasir && Transaction::count() === 0) {
            $trx1 = Transaction::create([
                'no_faktur' => 'INV-20261210-001',
                'pengguna_id' => $kasir->id,
                'pelanggan_id' => $c1->id,
                'nama_pelanggan' => $c1->nama,
                'total' => 112000,
                'jumlah_bayar' => 120000,
                'kembalian' => 8000,
                'metode_pembayaran' => 'cash',
                'catatan' => 'Belanja sembako tunai',
            ]);
            TransactionItem::create([
                'penjualan_id' => $trx1->id,
                'barang_id' => $products[0]->id,
                'jumlah' => 1,
                'harga' => 75000,
                'subtotal' => 75000,
            ]);
            TransactionItem::create([
                'penjualan_id' => $trx1->id,
                'barang_id' => $products[1]->id,
                'jumlah' => 1,
                'harga' => 37000,
                'subtotal' => 37000,
            ]);

            $trx2 = Transaction::create([
                'no_faktur' => 'INV-20261210-002',
                'pengguna_id' => $kasir->id,
                'pelanggan_id' => null,
                'nama_pelanggan' => null,
                'total' => 40500,
                'jumlah_bayar' => 50000,
                'kembalian' => 9500,
                'metode_pembayaran' => 'qris',
            ]);
            TransactionItem::create([
                'penjualan_id' => $trx2->id,
                'barang_id' => $products[2]->id,
                'jumlah' => 1,
                'harga' => 18000,
                'subtotal' => 18000,
            ]);
            TransactionItem::create([
                'penjualan_id' => $trx2->id,
                'barang_id' => $products[4]->id,
                'jumlah' => 1,
                'harga' => 14000,
                'subtotal' => 14000,
            ]);
            TransactionItem::create([
                'penjualan_id' => $trx2->id,
                'barang_id' => $products[8]->id,
                'jumlah' => 1,
                'harga' => 8500,
                'subtotal' => 8500,
            ]);
        }

        $catOp = ExpenseCategory::firstOrCreate(
            ['nama' => 'Operasional'],
            ['deskripsi' => 'Pengeluaran Operasional Toko', 'aktif' => true]
        );
        ExpenseCategory::firstOrCreate(
            ['nama' => 'Gaji'],
            ['deskripsi' => 'Pengeluaran Gaji Karyawan', 'aktif' => true]
        );

        if ($admin && Expense::count() === 0) {
            Expense::create([
                'tanggal' => now()->toDateString(),
                'kategori_biaya_id' => $catOp->id,
                'nomor_referensi' => 'EXP-001',
                'biaya_untuk' => 'Tagihan Listrik Toko',
                'jumlah' => 50000,
                'catatan' => 'Pembayaran bulan ini',
                'pengguna_id' => $admin->id,
            ]);
            Expense::create([
                'tanggal' => now()->toDateString(),
                'kategori_biaya_id' => $catOp->id,
                'nomor_referensi' => 'EXP-002',
                'biaya_untuk' => 'Plastik & Kantong Belanja',
                'jumlah' => 25000,
                'catatan' => 'Stok plastik kemasan',
                'pengguna_id' => $admin->id,
            ]);
        }
    }
}
