<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Iced Tea',
                'slug' => 'iced-tea',
                'description' => 'Refreshing iced tea beverages',
                'color' => '#3B82F6',
                'icon' => 'fas fa-glass-water',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Hot Tea',
                'slug' => 'hot-tea',
                'description' => 'Warm and comforting hot tea varieties',
                'color' => '#EF4444',
                'icon' => 'fas fa-mug-hot',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Milk Tea',
                'slug' => 'milk-tea',
                'description' => 'Creamy milk tea with various flavors',
                'color' => '#8B5CF6',
                'icon' => 'fas fa-wine-glass',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Fruit Tea',
                'slug' => 'fruit-tea',
                'description' => 'Fresh fruit-infused tea drinks',
                'color' => '#F59E0B',
                'icon' => 'fas fa-apple-alt',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Coffee',
                'slug' => 'coffee',
                'description' => 'Hot and iced coffee beverages',
                'color' => '#92400E',
                'icon' => 'fas fa-coffee',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'name' => 'Smoothies',
                'slug' => 'smoothies',
                'description' => 'Blended fruit smoothies and shakes',
                'color' => '#10B981',
                'icon' => 'fas fa-blender',
                'is_active' => true,
                'sort_order' => 6
            ],
            [
                'name' => 'Snacks',
                'slug' => 'snacks',
                'description' => 'Light snacks and pastries',
                'color' => '#F97316',
                'icon' => 'fas fa-cookie-bite',
                'is_active' => true,
                'sort_order' => 7
            ],
            [
                'name' => 'Add-ons',
                'slug' => 'add-ons',
                'description' => 'Toppings and additional ingredients',
                'color' => '#6B7280',
                'icon' => 'fas fa-plus-circle',
                'is_active' => true,
                'sort_order' => 8
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
