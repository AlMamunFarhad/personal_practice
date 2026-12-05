<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $subCategories = [
            'electronics' => [
                ['name' => 'Mobile Phones', 'slug' => 'mobile-phones'],
                ['name' => 'Computers & Laptops', 'slug' => 'computers-laptops'],
                ['name' => 'Audio & Headphones', 'slug' => 'audio-headphones'],
                ['name' => 'Cameras & Photography', 'slug' => 'cameras-photography'],
                ['name' => 'TVs & Accessories', 'slug' => 'tvs-accessories'],
            ],
            'fashion' => [
                ['name' => "Men's Clothing", 'slug' => 'mens-clothing'],
                ['name' => "Women's Clothing", 'slug' => 'womens-clothing'],
                ['name' => "Kids' Clothing", 'slug' => 'kids-clothing'],
                ['name' => 'Shoes', 'slug' => 'shoes'],
                ['name' => 'Bags & Accessories', 'slug' => 'bags-accessories'],
            ],
            'home-kitchen' => [
                ['name' => 'Furniture', 'slug' => 'furniture'],
                ['name' => 'Kitchen & Dining', 'slug' => 'kitchen-dining'],
                ['name' => 'Home Decor', 'slug' => 'home-decor'],
                ['name' => 'Bedding & Bath', 'slug' => 'bedding-bath'],
                ['name' => 'Storage & Organization', 'slug' => 'storage-organization'],
            ],
            'beauty-personal-care' => [
                ['name' => 'Skincare', 'slug' => 'skincare'],
                ['name' => 'Makeup', 'slug' => 'makeup'],
                ['name' => 'Hair Care', 'slug' => 'hair-care'],
                ['name' => 'Fragrance', 'slug' => 'fragrance'],
                ['name' => 'Personal Care', 'slug' => 'personal-care'],
            ],
            'sports-outdoors' => [
                ['name' => 'Exercise & Fitness', 'slug' => 'exercise-fitness'],
                ['name' => 'Outdoor Recreation', 'slug' => 'outdoor-recreation'],
                ['name' => 'Team Sports', 'slug' => 'team-sports'],
                ['name' => 'Sportswear', 'slug' => 'sportswear'],
                ['name' => 'Cycling', 'slug' => 'cycling'],
            ],
            'books' => [
                ['name' => 'Fiction', 'slug' => 'fiction'],
                ['name' => 'Nonfiction', 'slug' => 'nonfiction'],
                ['name' => "Children's Books", 'slug' => 'childrens-books'],
                ['name' => 'Education & Reference', 'slug' => 'education-reference'],
                ['name' => 'Comics & Graphic Novels', 'slug' => 'comics-graphic-novels'],
            ],
        ];

        foreach ($subCategories as $parentSlug => $items) {
            $parent = DB::table('categories')
                ->where('slug', $parentSlug)
                ->where('position', 0)
                ->first();

            if ($parent === null) {
                throw new RuntimeException("Parent category '{$parentSlug}' was not found.");
            }

            foreach ($items as $index => $item) {
                DB::table('categories')->updateOrInsert(
                    ['parent_id' => $parent->id, 'slug' => $item['slug']],
                    [
                        'name' => $item['name'],
                        'icon' => 'demo-category.webp',
                        'position' => 1,
                        'home_status' => 0,
                        'priority' => $index + 1,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
