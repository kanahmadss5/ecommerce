<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $elektronik = Category::create(['name' => 'Elektronik']);
        $fashion    = Category::create(['name' => 'Fashion']);
        $makanan    = Category::create(['name' => 'Makanan & Minuman']);

        Product::create(['category_id' => $elektronik->id, 'name' => 'Mouse Wireless', 'price' => 125000, 'stock' => 30, 'description' => 'Mouse wireless 2.4GHz.']);
        Product::create(['category_id' => $elektronik->id, 'name' => 'Keyboard Mekanikal', 'price' => 450000, 'stock' => 12, 'description' => 'Keyboard mekanikal blue switch.']);
        Product::create(['category_id' => $fashion->id, 'name' => 'Kaos Polos Hitam', 'price' => 75000, 'stock' => 50, 'description' => 'Kaos katun combed 30s.']);
        Product::create(['category_id' => $makanan->id, 'name' => 'Kopi Arabika 250g', 'price' => 85000, 'stock' => 20, 'description' => 'Biji kopi arabika Gayo.']);
    }
}
