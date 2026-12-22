<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::create([
            'name' => 'Laptop',
            'price' => 750.00,
            'stock' => 10,
        ]);

        Item::create([
            'name' => 'Keyboard',
            'price' => 35.00,
            'stock' => 25,
        ]);

        Item::create([
            'name' => 'Mouse',
            'price' => 15.00,
            'stock' => 40,
        ]);

        Item::create([
            'name' => 'Monitor',
            'price' => 220.00,
            'stock' => 12,
        ]);

        Item::create([
            'name' => 'Headphones',
            'price' => 55.00,
            'stock' => 18,
        ]);
    }
}
