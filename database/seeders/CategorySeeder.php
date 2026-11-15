<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Elektronik']);
        Category::create(['name' => 'Dompet']);
        Category::create(['name' => 'Kunci']);
        Category::create(['name' => 'Dokumen']);
        Category::create(['name' => 'Lainnya']);
    }
}
