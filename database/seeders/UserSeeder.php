<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Administrator',
                'email' => 'admin@inventory.com',
                'password' => Hash::make('Admin@123'),
                'peran' => 'super_admin',
                'no_telepon' => '081234567890',
                'aktif' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'staff'],
            [
                'nama' => 'Staff Gudang',
                'email' => 'staff@inventory.com',
                'password' => Hash::make('Staff@123'),
                'peran' => 'warehouse_staff',
                'no_telepon' => '081234567891',
                'aktif' => true,
            ]
        );

        User::firstOrCreate(
            ['username' => 'kasir'],
            [
                'nama' => 'Kasir',
                'email' => 'kasir@inventory.com',
                'password' => Hash::make('Kasir@123'),
                'peran' => 'cashier',
                'no_telepon' => '081234567892',
                'aktif' => true,
            ]
        );
    }
}
