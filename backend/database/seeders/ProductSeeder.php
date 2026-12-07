<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::create([
            'name' => 'Wireless Headphones',
            'description' => 'High-quality wireless headphones.',
            'price' => 1499,
            'image' => 'headphones.jpg',
            'category' => 'Electronics',
            'stock' => 25,
        ]);

        Product::create([
            'name' => 'Smart Watch',
            'description' => 'Smart watch with fitness tracking.',
            'price' => 2499,
            'image' => 'watch.jpg',
            'category' => 'Accessories',
            'stock' => 20,
        ]);

        Product::create([
            'name' => 'Running Shoes',
            'description' => 'Comfortable running shoes.',
            'price' => 1999,
            'image' => 'shoes.jpg',
            'category' => 'Fashion',
            'stock' => 30,
        ]);

        Product::create([
            'name' => 'Travel Backpack',
            'description' => 'Spacious travel backpack.',
            'price' => 999,
            'image' => 'backpack.jpg',
            'category' => 'Fashion',
            'stock' => 15,
        ]);
    }
}