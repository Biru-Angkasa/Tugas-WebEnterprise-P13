<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Biarkan factory menentukan kategori sendiri
        Product::factory(100)->create();
    }
}
