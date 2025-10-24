<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1️⃣ Insert Roles
        $roles = [
            ['id_role' => Str::uuid(), 'role' => 'Admin', 'created_at' => now(), 'updated_at' => now()],
            ['id_role' => Str::uuid(), 'role' => 'Customer', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('role')->insert($roles);

        $adminRoleId = $roles[0]['id_role'];
        $customerRoleId = $roles[1]['id_role'];

        // 2️⃣ Insert Users
        $users = [
            [
                'id_user' => Str::uuid(),
                'id_role' => $adminRoleId,
                'foto' => 'admin.jpg',
                'nama_lengkap' => 'Admin Utama',
                'email' => 'admin@example.com',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'telephone' => '08123456789',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => Str::uuid(),
                'id_role' => $customerRoleId,
                'foto' => 'user.jpg',
                'nama_lengkap' => 'User Biasa',
                'email' => 'user@example.com',
                'username' => 'user',
                'password' => Hash::make('password'),
                'telephone' => '08129876543',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('user')->insert($users);

        // 3️⃣ Insert Kategori
        $kategori = [
            ['id_kategori' => Str::uuid(), 'nama_kategori' => 'Elektronik', 'created_at' => now(), 'updated_at' => now()],
            ['id_kategori' => Str::uuid(), 'nama_kategori' => 'Fashion', 'created_at' => now(), 'updated_at' => now()],
        ];
        DB::table('data_kategori')->insert($kategori);

        // 4️⃣ Insert Barang
        $barang = [
            [
                'id_barang' => Str::uuid(),
                'id_kategori' => $kategori[0]['id_kategori'],
                'nama_barang' => 'Smartphone Galaxy X',
                'harga' => 3500000,
                'stok' => 20,
                'gambar' => 'smartphone.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_barang' => Str::uuid(),
                'id_kategori' => $kategori[1]['id_kategori'],
                'nama_barang' => 'Kemeja Pria Premium',
                'harga' => 250000,
                'stok' => 50,
                'gambar' => 'kemeja.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('data_barang')->insert($barang);

        // 5️⃣ Insert Diskon
        $diskon = [
            [
                'id_diskon' => Str::uuid(),
                'id_barang' => $barang[0]['id_barang'],
                'diskon' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('diskon')->insert($diskon);

        // 6️⃣ Insert Pembayaran
        $pembayaran = [
            [
                'id_pembayaran' => Str::uuid(),
                'id_barang' => $barang[0]['id_barang'],
                'id_user' => $users[1]['id_user'],
                'jumlah_barang' => 2,
                'total_harga' => 6300000, // harga 3.5jt * 2 - diskon
                'id_diskon' => $diskon[0]['id_diskon'],
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('data_pembayaran')->insert($pembayaran);
    }
}
