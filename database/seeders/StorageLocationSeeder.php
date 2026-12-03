<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\StorageLocation;
use Illuminate\Database\Seeder;

class StorageLocationSeeder extends Seeder
{
    public function run(): void
    {
        $posSatpam = Location::query()->where('name', 'Pos Satpam')->first();
        $fmipa = Location::query()->where('name', 'FMIPA')->first();
        $perpustakaan = Location::query()->where('name', 'Perpustakaan')->first();

        StorageLocation::create([
            'name' => 'Pos Satpam Utama Gerbang Unila',
            'location_id' => $posSatpam?->id,
            'description' => 'Loker penyimpanan utama lantai 1 (Buka Senin-Sabtu 07.00-17.00 WIB).',
            'is_active' => true,
        ]);

        StorageLocation::create([
            'name' => 'Pos Satpam FMIPA',
            'location_id' => $fmipa?->id,
            'description' => 'Meja jaga Satpam Gedung Dekanat FMIPA.',
            'is_active' => true,
        ]);

        StorageLocation::create([
            'name' => 'Pos Keamanan Perpustakaan',
            'location_id' => $perpustakaan?->id,
            'description' => 'Ruang penitipan dan barang temuan pintu masuk Perpustakaan.',
            'is_active' => true,
        ]);
    }
}
