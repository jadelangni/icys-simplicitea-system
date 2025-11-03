<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');
        
        $products = [
            // Iced Tea
            [
                'name' => 'Classic Iced Tea',
                'sku' => 'ICE-001',
                'description' => 'Traditional black tea served cold with ice',
                'category_id' => $categories['iced-tea']->id,
                'cost_price' => 25.00,
                'selling_price' => 45.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false, // Beverage ingredients tracked separately
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'sweetness' => ['0%', '25%', '50%', '75%', '100%'],
                    'ice' => ['Regular Ice', 'Less Ice', 'No Ice']
                ])
            ],
            [
                'name' => 'Lemon Iced Tea',
                'sku' => 'ICE-002',
                'description' => 'Refreshing iced tea with fresh lemon juice',
                'category_id' => $categories['iced-tea']->id,
                'cost_price' => 30.00,
                'selling_price' => 55.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'sweetness' => ['0%', '25%', '50%', '75%', '100%'],
                    'ice' => ['Regular Ice', 'Less Ice', 'No Ice']
                ])
            ],
            
            // Milk Tea
            [
                'name' => 'Classic Milk Tea',
                'sku' => 'MLK-001',
                'description' => 'Creamy black tea with fresh milk',
                'category_id' => $categories['milk-tea']->id,
                'cost_price' => 35.00,
                'selling_price' => 65.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'sweetness' => ['0%', '25%', '50%', '75%', '100%'],
                    'toppings' => ['Pearls', 'Pudding', 'Jelly', 'Popping Boba']
                ])
            ],
            [
                'name' => 'Taro Milk Tea',
                'sku' => 'MLK-002',
                'description' => 'Creamy taro-flavored milk tea',
                'category_id' => $categories['milk-tea']->id,
                'cost_price' => 40.00,
                'selling_price' => 75.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'sweetness' => ['0%', '25%', '50%', '75%', '100%'],
                    'toppings' => ['Pearls', 'Pudding', 'Jelly', 'Popping Boba']
                ])
            ],
            [
                'name' => 'Wintermelon Milk Tea',
                'sku' => 'MLK-003',
                'description' => 'Sweet wintermelon flavored milk tea',
                'category_id' => $categories['milk-tea']->id,
                'cost_price' => 38.00,
                'selling_price' => 70.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'sweetness' => ['0%', '25%', '50%', '75%', '100%'],
                    'toppings' => ['Pearls', 'Pudding', 'Jelly', 'Popping Boba']
                ])
            ],
            
            // Fruit Tea
            [
                'name' => 'Passion Fruit Tea',
                'sku' => 'FRT-001',
                'description' => 'Tropical passion fruit tea with real fruit bits',
                'category_id' => $categories['fruit-tea']->id,
                'cost_price' => 45.00,
                'selling_price' => 80.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'sweetness' => ['0%', '25%', '50%', '75%', '100%'],
                    'toppings' => ['Lychee Jelly', 'Popping Boba', 'Fresh Fruit']
                ])
            ],
            [
                'name' => 'Mango Green Tea',
                'sku' => 'FRT-002',
                'description' => 'Fresh mango with premium green tea',
                'category_id' => $categories['fruit-tea']->id,
                'cost_price' => 50.00,
                'selling_price' => 85.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'sweetness' => ['0%', '25%', '50%', '75%', '100%'],
                    'toppings' => ['Mango Bits', 'Popping Boba', 'Coconut Jelly']
                ])
            ],
            
            // Hot Tea
            [
                'name' => 'Earl Grey Tea',
                'sku' => 'HOT-001',
                'description' => 'Classic Earl Grey black tea',
                'category_id' => $categories['hot-tea']->id,
                'cost_price' => 25.00,
                'selling_price' => 50.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Small (8oz)', 'Regular (12oz)'],
                    'additions' => ['Honey', 'Sugar', 'Milk', 'Lemon']
                ])
            ],
            [
                'name' => 'Chamomile Tea',
                'sku' => 'HOT-002',
                'description' => 'Soothing chamomile herbal tea',
                'category_id' => $categories['hot-tea']->id,
                'cost_price' => 30.00,
                'selling_price' => 55.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Small (8oz)', 'Regular (12oz)'],
                    'additions' => ['Honey', 'Sugar', 'Lemon']
                ])
            ],
            
            // Coffee
            [
                'name' => 'Americano',
                'sku' => 'COF-001',
                'description' => 'Classic espresso with hot water',
                'category_id' => $categories['coffee']->id,
                'cost_price' => 30.00,
                'selling_price' => 60.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Small (8oz)', 'Regular (12oz)', 'Large (16oz)'],
                    'temperature' => ['Hot', 'Iced'],
                    'additions' => ['Sugar', 'Cream', 'Syrup']
                ])
            ],
            [
                'name' => 'Cappuccino',
                'sku' => 'COF-002',
                'description' => 'Espresso with steamed milk and foam',
                'category_id' => $categories['coffee']->id,
                'cost_price' => 40.00,
                'selling_price' => 75.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Small (8oz)', 'Regular (12oz)', 'Large (16oz)'],
                    'additions' => ['Extra Shot', 'Vanilla', 'Caramel', 'Hazelnut']
                ])
            ],
            
            // Smoothies
            [
                'name' => 'Mango Smoothie',
                'sku' => 'SMO-001',
                'description' => 'Fresh mango blended smoothie',
                'category_id' => $categories['smoothies']->id,
                'cost_price' => 60.00,
                'selling_price' => 95.00,
                'stock_quantity' => 100,
                'reorder_point' => 20,
                'unit' => 'cup',
                'is_active' => true,
                'track_stock' => false,
                'variations' => json_encode([
                    'sizes' => ['Regular (16oz)', 'Large (22oz)'],
                    'additions' => ['Yogurt', 'Protein Powder', 'Chia Seeds']
                ])
            ],
            
            // Snacks
            [
                'name' => 'Blueberry Muffin',
                'sku' => 'SNK-001',
                'description' => 'Fresh baked blueberry muffin',
                'category_id' => $categories['snacks']->id,
                'cost_price' => 25.00,
                'selling_price' => 45.00,
                'stock_quantity' => 50,
                'reorder_point' => 10,
                'unit' => 'piece',
                'is_active' => true,
                'track_stock' => true,
                'variations' => json_encode([])
            ],
            [
                'name' => 'Chocolate Chip Cookie',
                'sku' => 'SNK-002',
                'description' => 'Homemade chocolate chip cookie',
                'category_id' => $categories['snacks']->id,
                'cost_price' => 15.00,
                'selling_price' => 30.00,
                'stock_quantity' => 75,
                'reorder_point' => 15,
                'unit' => 'piece',
                'is_active' => true,
                'track_stock' => true,
                'variations' => json_encode([])
            ],
            
            // Add-ons
            [
                'name' => 'Tapioca Pearls',
                'sku' => 'ADD-001',
                'description' => 'Chewy tapioca pearls topping',
                'category_id' => $categories['add-ons']->id,
                'cost_price' => 5.00,
                'selling_price' => 15.00,
                'stock_quantity' => 200,
                'reorder_point' => 50,
                'unit' => 'serving',
                'is_active' => true,
                'track_stock' => true,
                'variations' => json_encode([])
            ],
            [
                'name' => 'Pudding',
                'sku' => 'ADD-002',
                'description' => 'Creamy pudding topping',
                'category_id' => $categories['add-ons']->id,
                'cost_price' => 8.00,
                'selling_price' => 20.00,
                'stock_quantity' => 150,
                'reorder_point' => 30,
                'unit' => 'serving',
                'is_active' => true,
                'track_stock' => true,
                'variations' => json_encode([])
            ],
            [
                'name' => 'Popping Boba',
                'sku' => 'ADD-003',
                'description' => 'Fruit-flavored popping boba',
                'category_id' => $categories['add-ons']->id,
                'cost_price' => 10.00,
                'selling_price' => 25.00,
                'stock_quantity' => 120,
                'reorder_point' => 25,
                'unit' => 'serving',
                'is_active' => true,
                'track_stock' => true,
                'variations' => json_encode([
                    'flavors' => ['Strawberry', 'Mango', 'Lychee', 'Green Apple']
                ])
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
