<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'MacBook Pro 14"', 'price' => 249900, 'stock_quantity' => 8],
            ['name' => 'iPhone 15 Pro', 'price' => 139900, 'stock_quantity' => 12],
            ['name' => 'AirPods Pro', 'price' => 29900, 'stock_quantity' => 20],
            ['name' => 'Dell XPS 13', 'price' => 189900, 'stock_quantity' => 6],
            ['name' => 'Logitech MX Master 3S', 'price' => 12900, 'stock_quantity' => 15],
            ['name' => 'Keychron K Pro', 'price' => 16900, 'stock_quantity' => 10],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
