<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Premium Silk Hijab',
                'category' => 'hijab',
                'description' => 'Luxury silk hijab with elegant design and comfortable fit.',
                'price' => 49.99,
                'stock' => 50,
                'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
            ],
            [
                'name' => 'Embroidered Abaya',
                'category' => 'abaya',
                'description' => 'Black abaya with beautiful gold embroidery, perfect for special occasions.',
                'price' => 89.99,
                'stock' => 30,
                'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
            ],
            [
                'name' => 'Casual Kaftan',
                'category' => 'kaftaan',
                'description' => 'Comfortable daily wear kaftan in breathable fabric.',
                'price' => 39.99,
                'stock' => 40,
                'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
            ],
            [
                'name' => 'Designer Jilbab',
                'category' => 'jilbab',
                'description' => 'Modern jilbab with contemporary design elements.',
                'price' => 59.99,
                'stock' => 25,
                'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}