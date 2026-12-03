<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Laptop, ponsel, charger, flashdisk, dan perangkat elektronik lainnya.'],
            ['name' => 'Kartu Identitas', 'description' => 'KTM, KTP, SIM, kartu akses, dan kartu ATM.'],
            ['name' => 'Dompet', 'description' => 'Dompet kulit, dompet kartu, dan tempat uang.'],
            ['name' => 'Kunci', 'description' => 'Kunci motor, kunci mobil, kunci kos, beserta gantungan.'],
            ['name' => 'Tas', 'description' => 'Ransel, tote bag, tas laptop, dan pouch.'],
            ['name' => 'Dokumen', 'description' => 'Map berkas, buku catatan, KTM cadangan, dan sertifikat.'],
            ['name' => 'Aksesori', 'description' => 'Jam tangan, kacamata, botol minum, dan payung.'],
            ['name' => 'Lainnya', 'description' => 'Barang lainnya yang tidak termasuk kategori di atas.'],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        }
    }
}
