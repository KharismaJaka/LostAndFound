<?php

namespace Database\Seeders;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Database\Seeder;

class ClaimSeeder extends Seeder
{
    public function run(): void
    {
        Claim::create([
            'item_id' => 2,
            'user_id' => 1,
            'description' => 'Dompet tersebut milik saya. Di dalamnya terdapat kartu mahasiswa dan beberapa kartu lainnya.',
            'status' => 'menunggu',
        ]);

        Claim::create([
            'item_id' => 3,
            'user_id' => 1,
            'description' => 'Kunci tersebut memiliki gantungan berwarna biru yang sesuai dengan kunci motor saya.',
            'status' => 'diterima',
        ]);

        // Mark item 3 as selesai since its claim was accepted
        Item::where('id', 3)->update(['status' => 'selesai']);
    }
}
