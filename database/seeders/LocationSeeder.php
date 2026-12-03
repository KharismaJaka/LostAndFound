<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name' => 'FMIPA', 'description' => 'Area Gedung Dekanat dan Ruang Kuliah FMIPA Universitas Lampung'],
            ['name' => 'MIPA Terpadu', 'description' => 'Gedung Laboratorium dan Kuliah Bersama MIPA Terpadu'],
            ['name' => 'Perpustakaan', 'description' => 'UPT Perpustakaan Pusat Universitas Lampung'],
            ['name' => 'Gedung Perkuliahan', 'description' => 'Gedung Kuliah Umum dan Ruang Seminar'],
            ['name' => 'Area Parkir', 'description' => 'Area Parkir Mahasiswa dan Dosen'],
            ['name' => 'Kantin', 'description' => 'Kantin Kampus dan Area Pujasera'],
            ['name' => 'Pos Satpam', 'description' => 'Pos Keamanan Kampus Universitas Lampung'],
        ];

        foreach ($locations as $location) {
            Location::create([
                'name' => $location['name'],
                'description' => $location['description'],
                'is_active' => true,
            ]);
        }
    }
}
