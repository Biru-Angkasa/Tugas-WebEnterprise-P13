<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik'],
            ['name' => 'Pakaian'],
            ['name' => 'Makanan'],
            ['name' => 'Alat Tulis'],
            ['name' => 'Olahraga'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}