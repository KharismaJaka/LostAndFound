<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'user_id' => 1,
            'category_id' => 1,
            'name' => 'Laptop ASUS',
            'description' => 'Laptop ASUS warna hitam hilang setelah digunakan di perpustakaan.',
            'location' => 'Perpustakaan Kampus',
            'type' => 'hilang',
            'status' => 'aktif',
        ]);

        Item::create([
            'user_id' => 2,
            'category_id' => 2,
            'name' => 'Dompet Hitam',
            'description' => 'Dompet warna hitam ditemukan di sekitar kantin kampus.',
            'location' => 'Kantin Kampus',
            'type' => 'ditemukan',
            'status' => 'aktif',
        ]);

        Item::create([
            'user_id' => 2,
            'category_id' => 3,
            'name' => 'Kunci Motor',
            'description' => 'Satu buah kunci motor ditemukan di area parkir.',
            'location' => 'Parkiran FMIPA',
            'type' => 'ditemukan',
            'status' => 'aktif',
        ]);

        Item::create([
            'user_id' => 1,
            'category_id' => 4,
            'name' => 'Kartu Mahasiswa',
            'description' => 'Kartu mahasiswa hilang dengan nama pemilik yang masih terlihat.',
            'location' => 'Gedung Perkuliahan',
            'type' => 'hilang',
            'status' => 'aktif',
        ]);
    }
}
