<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'icon' => 'demo-category.webp',
                'parent_id' => 0,
                'position' => 0,
                'home_status' => 1,
                'priority' => 1,
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'icon' => 'demo-category.webp',
                'parent_id' => 0,
                'position' => 0,
                'home_status' => 1,
                'priority' => 2,
            ],
            [
                'name' => 'Home & Kitchen',
                'slug' => 'home-kitchen',
                'icon' => 'demo-category.webp',
                'parent_id' => 0,
                'position' => 0,
                'home_status' => 1,
                'priority' => 3,
            ],
            [
                'name' => 'Beauty & Personal Care',
                'slug' => 'beauty-personal-care',
                'icon' => 'demo-category.webp',
                'parent_id' => 0,
                'position' => 0,
                'home_status' => 0,
                'priority' => 4,
            ],
            [
                'name' => 'Sports & Outdoors',
                'slug' => 'sports-outdoors',
                'icon' => 'demo-category.webp',
                'parent_id' => 0,
                'position' => 0,
                'home_status' => 0,
                'priority' => 5,
            ],
            [
                'name' => 'Books',
                'slug' => 'books',
                'icon' => 'demo-category.webp',
                'parent_id' => 0,
                'position' => 0,
                'home_status' => 0,
                'priority' => 6,
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [...$category, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}
