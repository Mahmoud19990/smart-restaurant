<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuCategory;

class MenuCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Pizza',
            'Burgers',
            'Pasta',
            'Drinks',
            'Desserts',
        ];

        foreach ($categories as $category) {
            MenuCategory::create([
                'name' => $category
            ]);
        }
    }
}
