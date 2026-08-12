<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Noise-Canceling Headphones',
                'category' => 'Audio',
                'description' => 'Premium spatial audio with ultra-soft earcups and 40 hours of active battery life.',
                'price' => 199.99,
                'stock' => 25,
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&auto=format&fit=crop&q=80',
                'badge' => 'Best Seller',
            ],
            [
                'name' => 'Smart Fitness Watch Series X',
                'category' => 'Wearables',
                'description' => 'Track your heart rate, sleep metrics, and workout routines with vibrant AMOLED display.',
                'price' => 149.50,
                'stock' => 18,
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500&auto=format&fit=crop&q=80',
                'badge' => 'New',
            ],
            [
                'name' => 'Ergonomic RGB Gaming Mouse',
                'category' => 'Accessories',
                'description' => 'Ultra-fast 26K DPI optical sensor with programmable macro buttons and dynamic lighting.',
                'price' => 59.99,
                'stock' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=500&auto=format&fit=crop&q=80',
                'badge' => 'Hot',
            ],
            [
                'name' => 'Mechanical Wireless Keyboard',
                'category' => 'Accessories',
                'description' => 'Hot-swappable tactile switches, aluminum chassis, and dual Bluetooth / 2.4G connectivity.',
                'price' => 119.00,
                'stock' => 12,
                'image_url' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500&auto=format&fit=crop&q=80',
                'badge' => 'Popular',
            ],
            [
                'name' => 'Ultra-Slim 4K Monitor 27"',
                'category' => 'Displays',
                'description' => 'Crystal clear IPS panel with 99% sRGB color gamut and USB-C 65W power delivery.',
                'price' => 349.99,
                'stock' => 8,
                'image_url' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=500&auto=format&fit=crop&q=80',
                'badge' => 'Top Rated',
            ],
            [
                'name' => 'Portable Waterproof Bluetooth Speaker',
                'category' => 'Audio',
                'description' => '360-degree punchy bass, IP67 dust/water resistance, and built-in powerbank.',
                'price' => 79.95,
                'stock' => 40,
                'image_url' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500&auto=format&fit=crop&q=80',
                'badge' => null,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
