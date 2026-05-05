<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop Asus',
            'category_id' => 1,
            'code' => 'INV001',
            'quantity' => 10,
            'status' => 'tersedia',
            'description' => 'Laptop kantor'
        ]);

        Item::create([
            'name' => 'Proyektor Epson',
            'category_id' => 1,
            'code' => 'INV002',
            'quantity' => 5,
            'status' => 'tersedia',
            'description' => 'Proyektor ruang meeting'
        ]);

        Item::create([
            'name' => 'Meja Kantor',
            'category_id' => 2,
            'code' => 'INV003',
            'quantity' => 20,
            'status' => 'tersedia',
            'description' => 'Meja kerja staf'
        ]);
    }
}
