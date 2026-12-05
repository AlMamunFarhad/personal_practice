<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SubSubCategorySeeder extends Seeder
{
    public function run(): void
    {
        $subSubCategories = [
            'electronics' => [
                'mobile-phones' => [
                    ['name' => 'Smartphones', 'slug' => 'smartphones'],
                    ['name' => 'Basic Phones', 'slug' => 'basic-phones'],
                    ['name' => 'Phone Accessories', 'slug' => 'phone-accessories'],
                ],
                'computers-laptops' => [
                    ['name' => 'Laptops', 'slug' => 'laptops'],
                    ['name' => 'Desktop Computers', 'slug' => 'desktop-computers'],
                    ['name' => 'Computer Accessories', 'slug' => 'computer-accessories'],
                ],
                'audio-headphones' => [
                    ['name' => 'Headphones', 'slug' => 'headphones'],
                    ['name' => 'Speakers', 'slug' => 'speakers'],
                    ['name' => 'Microphones', 'slug' => 'microphones'],
                ],
                'cameras-photography' => [
                    ['name' => 'Digital Cameras', 'slug' => 'digital-cameras'],
                    ['name' => 'Camera Lenses', 'slug' => 'camera-lenses'],
                    ['name' => 'Camera Accessories', 'slug' => 'camera-accessories'],
                ],
                'tvs-accessories' => [
                    ['name' => 'Televisions', 'slug' => 'televisions'],
                    ['name' => 'Streaming Devices', 'slug' => 'streaming-devices'],
                    ['name' => 'TV Accessories', 'slug' => 'tv-accessories'],
                ],
            ],
            'fashion' => [
                'mens-clothing' => [
                    ['name' => 'Shirts', 'slug' => 'mens-shirts'],
                    ['name' => 'T-Shirts', 'slug' => 'mens-t-shirts'],
                    ['name' => 'Trousers', 'slug' => 'mens-trousers'],
                ],
                'womens-clothing' => [
                    ['name' => 'Dresses', 'slug' => 'womens-dresses'],
                    ['name' => 'Tops & Blouses', 'slug' => 'womens-tops-blouses'],
                    ['name' => 'Trousers & Leggings', 'slug' => 'womens-trousers-leggings'],
                ],
                'kids-clothing' => [
                    ['name' => 'Boys Clothing', 'slug' => 'boys-clothing'],
                    ['name' => 'Girls Clothing', 'slug' => 'girls-clothing'],
                    ['name' => 'Baby Clothing', 'slug' => 'baby-clothing'],
                ],
                'shoes' => [
                    ['name' => 'Men Shoes', 'slug' => 'men-shoes'],
                    ['name' => 'Women Shoes', 'slug' => 'women-shoes'],
                    ['name' => 'Kids Shoes', 'slug' => 'kids-shoes'],
                ],
                'bags-accessories' => [
                    ['name' => 'Handbags', 'slug' => 'handbags'],
                    ['name' => 'Backpacks', 'slug' => 'backpacks'],
                    ['name' => 'Belts & Wallets', 'slug' => 'belts-wallets'],
                ],
            ],
            'home-kitchen' => [
                'furniture' => [
                    ['name' => 'Living Room Furniture', 'slug' => 'living-room-furniture'],
                    ['name' => 'Bedroom Furniture', 'slug' => 'bedroom-furniture'],
                    ['name' => 'Office Furniture', 'slug' => 'office-furniture'],
                ],
                'kitchen-dining' => [
                    ['name' => 'Cookware', 'slug' => 'cookware'],
                    ['name' => 'Kitchen Tools', 'slug' => 'kitchen-tools'],
                    ['name' => 'Tableware', 'slug' => 'tableware'],
                ],
                'home-decor' => [
                    ['name' => 'Wall Decor', 'slug' => 'wall-decor'],
                    ['name' => 'Decorative Accessories', 'slug' => 'decorative-accessories'],
                    ['name' => 'Rugs & Mats', 'slug' => 'rugs-mats'],
                ],
                'bedding-bath' => [
                    ['name' => 'Bedding Sets', 'slug' => 'bedding-sets'],
                    ['name' => 'Pillows', 'slug' => 'pillows'],
                    ['name' => 'Towels', 'slug' => 'towels'],
                ],
                'storage-organization' => [
                    ['name' => 'Storage Boxes', 'slug' => 'storage-boxes'],
                    ['name' => 'Closet Organizers', 'slug' => 'closet-organizers'],
                    ['name' => 'Shelving', 'slug' => 'shelving'],
                ],
            ],
            'beauty-personal-care' => [
                'skincare' => [
                    ['name' => 'Cleansers', 'slug' => 'cleansers'],
                    ['name' => 'Moisturizers', 'slug' => 'moisturizers'],
                    ['name' => 'Sunscreen', 'slug' => 'sunscreen'],
                ],
                'makeup' => [
                    ['name' => 'Face Makeup', 'slug' => 'face-makeup'],
                    ['name' => 'Eye Makeup', 'slug' => 'eye-makeup'],
                    ['name' => 'Lip Makeup', 'slug' => 'lip-makeup'],
                ],
                'hair-care' => [
                    ['name' => 'Shampoo & Conditioner', 'slug' => 'shampoo-conditioner'],
                    ['name' => 'Hair Styling', 'slug' => 'hair-styling'],
                    ['name' => 'Hair Treatments', 'slug' => 'hair-treatments'],
                ],
                'fragrance' => [
                    ['name' => 'Women Fragrance', 'slug' => 'women-fragrance'],
                    ['name' => 'Men Fragrance', 'slug' => 'men-fragrance'],
                    ['name' => 'Unisex Fragrance', 'slug' => 'unisex-fragrance'],
                ],
                'personal-care' => [
                    ['name' => 'Oral Care', 'slug' => 'oral-care'],
                    ['name' => 'Bath & Body', 'slug' => 'bath-body'],
                    ['name' => 'Shaving & Grooming', 'slug' => 'shaving-grooming'],
                ],
            ],
            'sports-outdoors' => [
                'exercise-fitness' => [
                    ['name' => 'Fitness Equipment', 'slug' => 'fitness-equipment'],
                    ['name' => 'Yoga & Pilates', 'slug' => 'yoga-pilates'],
                    ['name' => 'Training Accessories', 'slug' => 'training-accessories'],
                ],
                'outdoor-recreation' => [
                    ['name' => 'Camping & Hiking', 'slug' => 'camping-hiking'],
                    ['name' => 'Fishing', 'slug' => 'fishing'],
                    ['name' => 'Water Sports', 'slug' => 'water-sports'],
                ],
                'team-sports' => [
                    ['name' => 'Football', 'slug' => 'football'],
                    ['name' => 'Cricket', 'slug' => 'cricket'],
                    ['name' => 'Basketball', 'slug' => 'basketball'],
                ],
                'sportswear' => [
                    ['name' => 'Tops & Shirts', 'slug' => 'sports-tops-shirts'],
                    ['name' => 'Sports Bottoms', 'slug' => 'sports-bottoms'],
                    ['name' => 'Sports Shoes', 'slug' => 'sports-shoes'],
                ],
                'cycling' => [
                    ['name' => 'Bicycles', 'slug' => 'bicycles'],
                    ['name' => 'Cycling Apparel', 'slug' => 'cycling-apparel'],
                    ['name' => 'Cycling Accessories', 'slug' => 'cycling-accessories'],
                ],
            ],
            'books' => [
                'fiction' => [
                    ['name' => 'Mystery & Thriller', 'slug' => 'mystery-thriller'],
                    ['name' => 'Romance', 'slug' => 'romance'],
                    ['name' => 'Science Fiction & Fantasy', 'slug' => 'science-fiction-fantasy'],
                ],
                'nonfiction' => [
                    ['name' => 'Biography & Memoir', 'slug' => 'biography-memoir'],
                    ['name' => 'History', 'slug' => 'history'],
                    ['name' => 'Business & Self-Help', 'slug' => 'business-self-help'],
                ],
                'childrens-books' => [
                    ['name' => 'Picture Books', 'slug' => 'picture-books'],
                    ['name' => 'Early Readers', 'slug' => 'early-readers'],
                    ['name' => 'Young Adult', 'slug' => 'young-adult'],
                ],
                'education-reference' => [
                    ['name' => 'Textbooks', 'slug' => 'textbooks'],
                    ['name' => 'Language Learning', 'slug' => 'language-learning'],
                    ['name' => 'Test Preparation', 'slug' => 'test-preparation'],
                ],
                'comics-graphic-novels' => [
                    ['name' => 'Manga', 'slug' => 'manga'],
                    ['name' => 'Superhero Comics', 'slug' => 'superhero-comics'],
                    ['name' => 'Graphic Novels', 'slug' => 'graphic-novels'],
                ],
            ],
        ];

        foreach ($subSubCategories as $parentSlug => $subCategories) {
            $parent = DB::table('categories')
                ->where('slug', $parentSlug)
                ->where('position', 0)
                ->first();

            if ($parent === null) {
                throw new RuntimeException("Parent category '{$parentSlug}' was not found.");
            }

            foreach ($subCategories as $subCategorySlug => $items) {
                $subCategory = DB::table('categories')
                    ->where('parent_id', $parent->id)
                    ->where('slug', $subCategorySlug)
                    ->where('position', 1)
                    ->first();

                if ($subCategory === null) {
                    throw new RuntimeException("Subcategory '{$subCategorySlug}' was not found under '{$parentSlug}'. Run SubCategorySeeder first.");
                }

                foreach ($items as $index => $item) {
                    DB::table('categories')->updateOrInsert(
                        ['parent_id' => $subCategory->id, 'slug' => $item['slug']],
                        [
                            'name' => $item['name'],
                            'icon' => 'demo-category.webp',
                            'position' => 2,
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
}
